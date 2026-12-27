<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderDiscounts;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function checkPromo(Request $request, OrderDiscounts $discounts): JsonResponse
    {
        $data = $request->validate([
            'promo_code' => ['required', 'string', 'max:32'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $promo = $discounts->findUsablePromo($data['promo_code'], $request->user(), (float) $data['subtotal']);

        return response()->json([
            'code' => $promo->code,
            'type' => $promo->type,
            'value' => $promo->value,
            'min_order' => $promo->min_order,
        ]);
    }

    public function index(): JsonResponse
    {
        $orders = Order::query()
            ->with(['items', 'review'])
            ->latest()
            ->limit(80)
            ->get()
            ->filter(fn (Order $order): bool => $this->owns($order))
            ->take(40)
            ->map(fn (Order $order): array => $this->present($order))
            ->values();

        return response()->json(['orders' => $orders]);
    }

    public function cancel(Order $order): JsonResponse
    {
        if (! $this->owns($order)) {
            return response()->json(['message' => 'Buyurtma topilmadi.'], 404);
        }

        if ($order->status !== 'new') {
            return response()->json([
                'message' => 'Faqat hali qabul qilinmagan yangi buyurtmani bekor qilish mumkin.',
            ], 422);
        }

        $order->update(['status' => 'cancelled']);
        OrderController::notifyCustomerTelegramStatus($order->fresh());

        return response()->json([
            'success' => true,
            'message' => 'Buyurtma bekor qilindi.',
            'order' => $this->present($order->fresh(['items', 'review'])),
        ]);
    }

    public function review(Request $request, Order $order): JsonResponse
    {
        if (! $this->owns($order)) {
            return response()->json(['message' => 'Buyurtma topilmadi.'], 404);
        }

        if ($order->status !== 'completed') {
            return response()->json([
                'message' => 'Baholash faqat yetkazilgan buyurtma uchun mumkin.',
            ], 422);
        }

        if ($order->review) {
            return response()->json([
                'message' => 'Bu buyurtma allaqachon baholangan.',
            ], 422);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Bahoni tanlang.',
            'rating.min' => 'Baho 1 dan 5 gacha bo‘lishi kerak.',
            'rating.max' => 'Baho 1 dan 5 gacha bo‘lishi kerak.',
            'comment.max' => 'Izoh 500 belgidan oshmasligi kerak.',
        ]);

        $order->review()->create([
            'user_id' => $request->user()->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rahmat, bahoyingiz saqlandi.',
            'order' => $this->present($order->fresh(['items', 'review'])),
        ]);
    }

    private function owns(Order $order): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        if ($order->user_id && (int) $order->user_id === (int) $user->id) {
            return true;
        }

        $tail = $this->phoneTail($user->phone);

        return $tail !== '' && $this->phoneTail($order->customer_phone) === $tail;
    }

    /**
     * @return array<string, mixed>
     */
    private function present(Order $order): array
    {
        return [
            'id' => $order->id,
            'code' => $order->order_number,
            'status' => $order->status,
            'date' => optional($order->created_at)->toIso8601String(),
            'total' => (float) $order->total,
            'delivery_type' => $order->delivery_type,
            'branch_name' => $order->branch_name,
            'can_cancel' => $order->status === 'new',
            'can_review' => $order->status === 'completed' && ! $order->review,
            'review' => $order->review ? [
                'rating' => (int) $order->review->rating,
                'comment' => $order->review->comment,
            ] : null,
            'track_url' => route('orders.track', ['code' => $order->order_number]),
            'items' => $order->items->map(fn ($item): array => [
                'name' => $item->product_name,
                'qty' => (int) $item->quantity,
                'product_id' => $item->product_id ? (int) $item->product_id : null,
                'set_id' => $item->product_set_id ? (int) $item->product_set_id : null,
            ])->values(),
        ];
    }

    private function phoneTail(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        return strlen((string) $digits) >= 9 ? substr((string) $digits, -9) : (string) $digits;
    }
}
