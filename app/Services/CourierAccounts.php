<?php

namespace App\Services;

use App\Http\Controllers\OrderController;
use App\Models\CourierSettlement;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CourierAccounts
{
    /**
     * @param  array<string, mixed>|null  $settings
     */
    public function payFor(Order $order, ?array $settings = null): int
    {
        if ((float) $order->courier_pay > 0) {
            return (int) round((float) $order->courier_pay);
        }

        $settings ??= OrderController::siteSettings();
        if ((float) $order->distance_km > 0) {
            $byDistance = round(((float) $order->distance_km * (int) ($settings['courier_km_rate'] ?? 2500)) / 100) * 100;

            return (int) max((int) ($settings['courier_min_fee'] ?? 0), $byDistance);
        }

        return (float) $order->delivery_fee > 0
            ? (int) round((float) $order->delivery_fee)
            : (int) ($settings['courier_fee'] ?? 10000);
    }

    /**
     * The amount the courier panel asks the courier to collect from the customer.
     */
    public function collectedFor(Order $order): float
    {
        $delivery = (float) $order->delivery_fee > 0 ? (float) $order->delivery_fee : (float) ($order->courier_pay ?? 0);

        return (float) $order->subtotal - $order->discountTotal() + $delivery;
    }

    /**
     * @return array<int, array{orders: int, cash: int, pay: int, balance: int}>
     */
    public function pending(): array
    {
        $settings = OrderController::siteSettings();

        return $this->unsettled()
            ->get()
            ->groupBy('courier_id')
            ->map(fn (Collection $orders): array => $this->summarize($orders, $settings))
            ->all();
    }

    /**
     * @return array{orders: int, cash: int, pay: int, balance: int}
     */
    public function pendingFor(User $courier): array
    {
        return $this->summarize($this->unsettled()->where('courier_id', $courier->id)->get(), OrderController::siteSettings());
    }

    public function settle(User $courier): ?CourierSettlement
    {
        $settings = OrderController::siteSettings();

        return DB::transaction(function () use ($courier, $settings): ?CourierSettlement {
            $orders = $this->unsettled()->where('courier_id', $courier->id)->lockForUpdate()->get();
            if ($orders->isEmpty()) {
                return null;
            }

            $summary = $this->summarize($orders, $settings);
            $settlement = CourierSettlement::query()->create([
                'courier_id' => $courier->id,
                'courier_name' => $courier->name,
                'orders_count' => $summary['orders'],
                'cash_collected' => $summary['cash'],
                'courier_pay' => $summary['pay'],
                'balance' => $summary['balance'],
            ]);

            Order::query()->whereKey($orders->modelKeys())->toBase()->update([
                'courier_settlement_id' => $settlement->id,
                'courier_settled' => true,
            ]);

            return $settlement;
        });
    }

    /**
     * @return Builder<Order>
     */
    private function unsettled(): Builder
    {
        return Order::query()
            ->whereNotNull('courier_id')
            ->where('status', 'completed')
            ->where('courier_settled', false);
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @param  array<string, mixed>  $settings
     * @return array{orders: int, cash: int, pay: int, balance: int}
     */
    private function summarize(Collection $orders, array $settings): array
    {
        $cash = (int) round((float) $orders
            ->filter(fn (Order $order): bool => ($order->payment_method ?? 'cash') === 'cash')
            ->sum(fn (Order $order): float => $this->collectedFor($order)));
        $pay = (int) $orders->sum(fn (Order $order): int => $this->payFor($order, $settings));

        return [
            'orders' => $orders->count(),
            'cash' => $cash,
            'pay' => $pay,
            'balance' => $cash - $pay,
        ];
    }
}
