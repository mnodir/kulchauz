<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    /**
     * Kuryerga tegishli buyurtmalar + barcha bo'sh yetkazib berish buyurtmalari (Yandex uslubi).
     */
    public function index()
    {
        $orders = Order::with('items')
            ->where(function ($q) {
                $q->where('courier_id', auth()->id())
                    ->orWhere(function ($q2) {
                        $q2->whereNull('courier_id')
                            ->where('delivery_type', 'delivery')
                            ->whereIn('status', ['new', 'processing', 'ready']);
                    });
            })
            ->latest()
            ->get();

        return view('courier.dashboard', compact('orders'));
    }

    /**
     * Kuryer panelini real vaqtda tekshirish (yangi bo'sh zakazlar va holat o'zgarishlari).
     */
    public function poll()
    {
        if (! str_starts_with((string) config('app.url'), 'https://')) {
            $stampPath = storage_path('app/telegram_last_poll.txt');
            $last = is_file($stampPath) ? (int) @file_get_contents($stampPath) : 0;
            if (time() - $last >= 4) {
                @file_put_contents($stampPath, (string) time());
                try {
                    (new OrderController())->processPendingTelegramUpdates();
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        $orders = Order::query()
            ->where(function ($q) {
                $q->where('courier_id', auth()->id())
                    ->orWhere(function ($q2) {
                        $q2->whereNull('courier_id')
                            ->where('delivery_type', 'delivery')
                            ->whereIn('status', ['new', 'processing', 'ready']);
                    });
            })
            ->orderByDesc('id')
            ->get(['id', 'status', 'courier_id', 'updated_at']);

        $sig = $orders->map(fn ($o) => $o->id . ':' . $o->status . ':' . ($o->courier_id ?? 0))->implode('|');

        return response()->json([
            'signature' => md5($sig),
            'available_count' => $orders->whereNull('courier_id')->count(),
            'ready_count' => $orders->where('status', 'ready')->count(),
            'pending_count' => $orders->whereIn('status', ['new', 'processing', 'ready'])->count(),
            'active_count' => $orders->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ]);
    }

    /**
     * Kuryer bo'sh buyurtmani qabul qiladi (avtomatik chek ochiladi) yoki yetkazilganida to'lov turini belgilaydi.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:claim,on_the_way,completed'],
            'payment_method' => ['nullable', 'in:cash,card,payme,click'],
        ]);

        if (in_array($order->status, ['completed', 'cancelled'], true)) {
            return back()->with(
                'error',
                'Bu buyurtma allaqachon yakunlangan yoki bekor qilingan.'
            );
        }

        // 1) Bo'sh buyurtmani birinchi bo'lib qabul qilish (atomar tekshiruv — 2 kuryer bir vaqtda ololmaydi)
        if ($data['status'] === 'claim') {
            $nextStatus = $order->status === 'new' ? 'processing' : $order->status;
            $claimed = Order::query()
                ->whereKey($order->id)
                ->whereNull('courier_id')
                ->where('delivery_type', 'delivery')
                ->whereIn('status', ['new', 'processing', 'ready'])
                ->update([
                    'courier_id' => auth()->id(),
                    'status' => $nextStatus,
                    'updated_at' => now(),
                ]);

            if (! $claimed) {
                return back()->with(
                    'error',
                    'Bu buyurtmani boshqa kuryer allaqachon qabul qilib oldi.'
                );
            }

            $fresh = $order->fresh();
            if ($fresh) {
                OrderController::notifyCustomerTelegramStatus($fresh);
            }

            return back()
                ->with('success', 'Buyurtma sizga qabul qilindi!');
        }

        // 2) Yetkazilmoqda / Yetkazildi — faqat buyurtmani qabul qilgan kuryer bajara oladi
        if ((int) $order->courier_id !== (int) auth()->id()) {
            return back()->with(
                'error',
                'Bu buyurtmani avval qabul qiling yoki u boshqa kuryerga biriktirilgan.'
            );
        }

        if (
            $data['status'] === 'completed'
            && $order->status !== 'on_the_way'
        ) {
            return back()->with(
                'error',
                'Avval buyurtmani yetkazilmoqda deb belgilang.'
            );
        }

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'completed' && ! empty($data['payment_method'])) {
            $updates['payment_method'] = $data['payment_method'];
        }
        $order->update($updates);

        OrderController::notifyCustomerTelegramStatus($order);

        $payMsg = match ($order->payment_method) {
            'click' => ' (Click / QR-kod orqali to‘landi)',
            'payme' => ' (Payme / QR-kod orqali to‘landi)',
            'card' => ' (Karta / QR-kod orqali to‘landi)',
            default => ' (Naqd pul olindi)',
        };

        $resp = back()->with(
            'success',
            $data['status'] === 'completed'
                ? 'Buyurtma yetkazildi' . $payMsg . '.'
                : 'Buyurtma yetkazilmoqda deb belgilandi.'
        );

        if ($data['status'] === 'completed') {
            $resp->with('completed_order_id', $order->id);
        }

        return $resp;
    }
}
