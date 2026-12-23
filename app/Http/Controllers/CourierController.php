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
                            ->where('status', 'ready');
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
                    (new OrderController)->processPendingTelegramUpdates();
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
                            ->where('status', 'ready');
                    });
            })
            ->orderByDesc('id')
            ->get(['id', 'status', 'courier_id', 'updated_at']);

        $sig = $orders->map(fn ($o) => $o->id.':'.$o->status.':'.($o->courier_id ?? 0))->implode('|');

        return response()->json([
            'signature' => md5($sig),
            'available_count' => $orders->whereNull('courier_id')->count(),
            'ready_count' => $orders->where('status', 'ready')->count(),
            'pending_count' => $orders->where('status', 'ready')->count(),
            'active_count' => $orders->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ]);
    }

    public function updateLocation(Request $request)
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $request->user()->forceFill([
            'courier_lat' => $data['latitude'],
            'courier_lng' => $data['longitude'],
            'courier_located_at' => now(),
        ])->save();

        return response()->json(['ok' => true]);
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

        $wantsJson = $request->expectsJson() || $request->ajax();
        $statusLabels = [
            'new' => 'Yangi buyurtma',
            'pending' => 'Yangi buyurtma',
            'accepted' => 'Qabul qilingan',
            'processing' => 'Tayyorlanmoqda',
            'ready' => '✓ Tayyor — kassadan oling',
            'on_the_way' => 'Yetkazilmoqda',
            'completed' => 'Yetkazildi',
            'cancelled' => 'Bekor qilingan',
        ];

        $fail = function (string $msg) use ($wantsJson) {
            if ($wantsJson) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        };

        if (in_array($order->status, ['completed', 'cancelled'], true)) {
            return $fail('Bu buyurtma allaqachon yakunlangan yoki bekor qilingan.');
        }

        // 1) Faqat admin "Tayyor" (ready) qilgan bo'sh buyurtmani birinchi bo'lib qabul qilish
        if ($data['status'] === 'claim') {
            $nextStatus = 'ready';
            $claimed = Order::query()
                ->whereKey($order->id)
                ->whereNull('courier_id')
                ->where('delivery_type', 'delivery')
                ->where('status', 'ready')
                ->update([
                    'courier_id' => auth()->id(),
                    'status' => $nextStatus,
                    'updated_at' => now(),
                ]);

            if (! $claimed) {
                return $fail('Bu buyurtma hali tayyor emas yoki boshqa kuryer allaqachon qabul qilib oldi.');
            }

            $fresh = $order->fresh();
            if ($fresh) {
                OrderController::notifyCustomerTelegramStatus($fresh);
            }

            if ($wantsJson) {
                return response()->json([
                    'ok' => true,
                    'order_id' => $order->id,
                    'status' => $nextStatus,
                    'status_label' => $statusLabels[$nextStatus] ?? $nextStatus,
                    'courier_id' => auth()->id(),
                    'message' => 'Buyurtma sizga qabul qilindi!',
                ]);
            }

            return back()
                ->with('success', 'Buyurtma sizga qabul qilindi!');
        }

        // 2) Yetkazilmoqda / Yetkazildi — faqat buyurtmani qabul qilgan kuryer bajara oladi
        if ((int) $order->courier_id !== (int) auth()->id()) {
            return $fail('Bu buyurtmani avval qabul qiling yoki u boshqa kuryerga biriktirilgan.');
        }

        if (
            $data['status'] === 'completed'
            && $order->status !== 'on_the_way'
        ) {
            return $fail('Avval buyurtmani yetkazilmoqda deb belgilang.');
        }

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'completed' && ! empty($data['payment_method'])) {
            $updates['payment_method'] = $data['payment_method'];
        }
        $order->update($updates);

        OrderController::notifyCustomerTelegramStatus($order);

        $payMsg = match ($order->payment_method) {
            'click' => ' (QR-kod orqali to‘landi)',
            'payme' => ' (Payme orqali to‘landi)',
            'card' => ' (Karta orqali to‘landi)',
            default => ' (Naqd pul olindi)',
        };

        $successMsg = $data['status'] === 'completed'
            ? 'Buyurtma yetkazildi'.$payMsg.'.'
            : 'Buyurtma yetkazilmoqda deb belgilandi.';

        if ($wantsJson) {
            return response()->json([
                'ok' => true,
                'order_id' => $order->id,
                'status' => $order->status,
                'status_label' => $statusLabels[$order->status] ?? $order->status,
                'payment_method' => $order->payment_method ?? 'cash',
                'message' => $successMsg,
            ]);
        }

        $resp = back()->with('success', $successMsg);

        if ($data['status'] === 'completed') {
            $resp->with('completed_order_id', $order->id);
        }

        return $resp;
    }
}
