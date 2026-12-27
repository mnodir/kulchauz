<?php

namespace App\Services;

use App\Http\Controllers\OrderController;
use App\Models\Order;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class AdminInsights
{
    private const BRANCH_SESSION_KEY = 'admin_branch';

    /**
     * @return array{key: string, name: string, lat: float, lng: float}|null
     */
    public function selectedBranch(Request $request): ?array
    {
        if ($request->query->has('branch')) {
            $request->session()->put(self::BRANCH_SESSION_KEY, (string) $request->query('branch'));
        }

        $key = (string) $request->session()->get(self::BRANCH_SESSION_KEY, '');

        return collect(OrderController::branches())->firstWhere('key', $key);
    }

    /**
     * @param  Builder<Order>  $query
     * @param  array{key: string, name: string}|null  $branch
     * @return Builder<Order>
     */
    public function scopeToBranch(Builder $query, ?array $branch): Builder
    {
        if ($branch === null) {
            return $query;
        }

        return $query->where(function (Builder $inner) use ($branch): void {
            $inner->where('branch_name', $branch['name'])
                ->orWhere('pickup_branch', $branch['key']);
        });
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return array<string, array<string, mixed>>
     */
    public function finance(Collection $orders): array
    {
        $now = now();
        $periods = [
            'today' => ['Bugun', $now->copy()->startOfDay()],
            'week' => ['7 kun', $now->copy()->subDays(6)->startOfDay()],
            'month' => ['Shu oy', $now->copy()->startOfMonth()],
            'year' => ['Shu yil', $now->copy()->startOfYear()],
        ];

        $report = [];
        foreach ($periods as $key => [$label, $start]) {
            $inPeriod = $orders->filter(fn (Order $order): bool => $order->created_at->gte($start));
            $completed = $inPeriod->where('status', 'completed');
            $revenue = (float) $completed->sum('total');

            $report[$key] = [
                'label' => $label,
                'revenue' => $revenue,
                'completed' => $completed->count(),
                'average' => $completed->count() > 0 ? round($revenue / $completed->count()) : 0,
                'pending' => (float) $inPeriod->whereNotIn('status', ['completed', 'cancelled'])->sum('total'),
                'cancelled' => $inPeriod->where('status', 'cancelled')->count(),
                'delivery' => (float) $completed->sum('delivery_fee'),
                'payments' => $this->paymentBreakdown($completed, $revenue),
                'chart' => $this->revenueChart($completed, $key, $start),
                'products' => $this->topProducts($completed, 5),
            ];
        }

        return $report;
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @param  Collection<int, User>  $users
     * @return array<int, array<string, mixed>>
     */
    public function customers(Collection $orders, Collection $users): array
    {
        $cards = [];
        foreach ($users as $user) {
            $tail = $this->phoneTail($user->phone);
            $own = $orders->filter(fn (Order $order): bool => (int) $order->user_id === $user->id
                || ($tail !== '' && $this->phoneTail($order->customer_phone) === $tail))->values();
            $active = $own->where('status', '!=', 'cancelled');
            $ratings = $own->map(fn (Order $order): ?int => $order->review?->rating)->filter();

            $cards[$user->id] = [
                'name' => $user->name,
                'phone' => $user->phone ?: ($own->first()?->customer_phone ?? ''),
                'email' => $user->email,
                'joined' => $user->created_at?->format('d.m.Y') ?? '—',
                'orders' => $own->count(),
                'spent' => (float) $active->sum('total'),
                'rating' => $ratings->isNotEmpty() ? round($ratings->avg(), 1) : null,
                'favorites' => $this->topProducts($active, 3),
                'history' => $own->take(20)->map(fn (Order $order): array => [
                    'number' => $order->order_number,
                    'date' => $order->created_at->format('d.m.Y H:i'),
                    'total' => (float) $order->total,
                    'status' => $order->status,
                    'items' => $order->items->map(fn ($item): string => $item->product_name.' × '.$item->quantity)->implode(', '),
                ])->all(),
            ];
        }

        return $cards;
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return list<array{id: string, order_id: int, type: string, title: string, text: string, date: string, at: int}>
     */
    public function notifications(Collection $orders): array
    {
        $items = [];
        foreach ($orders as $order) {
            $summary = $order->customer_name.' · '.number_format((float) $order->total, 0, '.', ' ').' so‘m';

            if ($order->status === 'new') {
                $items[] = $this->notification($order->id, 'new-'.$order->id, 'new', 'Yangi buyurtma #'.$order->order_number, $summary, $order->created_at);
            }
            if ($order->status === 'cancelled') {
                $items[] = $this->notification($order->id, 'cancelled-'.$order->id, 'cancelled', 'Buyurtma #'.$order->order_number.' bekor qilindi', $summary, $order->updated_at);
            }
            $review = $order->review;
            if ($review && $review->rating <= 3) {
                $text = $order->customer_name.' · '.$review->rating.'/5'.($review->comment ? ' — '.$review->comment : '');
                $items[] = $this->notification($order->id, 'review-'.$review->id, 'review', 'Past baho · #'.$order->order_number, $text, $review->created_at);
            }
        }

        usort($items, fn (array $a, array $b): int => $b['at'] <=> $a['at']);

        return array_slice($items, 0, 50);
    }

    /**
     * @return array{id: string, order_id: int, type: string, title: string, text: string, date: string, at: int}
     */
    private function notification(int $orderId, string $id, string $type, string $title, string $text, CarbonInterface $at): array
    {
        return [
            'id' => $id,
            'order_id' => $orderId,
            'type' => $type,
            'title' => $title,
            'text' => $text,
            'date' => $at->format('d.m.Y H:i'),
            'at' => $at->getTimestamp(),
        ];
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return list<array{label: string, total: float, count: int, share: int}>
     */
    private function paymentBreakdown(Collection $orders, float $revenue): array
    {
        $labels = ['cash' => 'Naqd pul', 'card' => 'Karta', 'click' => 'Click (QR)', 'payme' => 'Payme (QR)'];

        return $orders
            ->groupBy(fn (Order $order): string => $labels[$order->payment_method] ?? (string) $order->payment_method)
            ->map(fn (Collection $group, string $label): array => [
                'label' => $label,
                'total' => (float) $group->sum('total'),
                'count' => $group->count(),
                'share' => $revenue > 0 ? (int) round($group->sum('total') / $revenue * 100) : 0,
            ])
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return list<array{label: string, total: float}>
     */
    private function revenueChart(Collection $orders, string $period, CarbonInterface $start): array
    {
        $months = ['Yan', 'Fev', 'Mar', 'Apr', 'May', 'Iyn', 'Iyl', 'Avg', 'Sen', 'Okt', 'Noy', 'Dek'];
        $buckets = [];

        if ($period === 'today') {
            for ($hour = 0; $hour < 24; $hour += 3) {
                $buckets[(string) $hour] = ['label' => sprintf('%02d:00', $hour), 'total' => 0.0];
            }
            $keyOf = fn (CarbonInterface $at): string => (string) (intdiv($at->hour, 3) * 3);
        } elseif ($period === 'year') {
            for ($month = 1; $month <= now()->month; $month++) {
                $buckets[(string) $month] = ['label' => $months[$month - 1], 'total' => 0.0];
            }
            $keyOf = fn (CarbonInterface $at): string => (string) $at->month;
        } elseif ($period === 'month') {
            $weeks = (int) ceil(now()->day / 7);
            for ($week = 0; $week < $weeks; $week++) {
                $from = $week * 7 + 1;
                $buckets[(string) $week] = ['label' => $from.'–'.min($from + 6, now()->daysInMonth), 'total' => 0.0];
            }
            $keyOf = fn (CarbonInterface $at): string => (string) intdiv($at->day - 1, 7);
        } else {
            for ($day = 0; $day < 7; $day++) {
                $date = $start->copy()->addDays($day);
                $buckets[$date->toDateString()] = ['label' => $date->format('d.m'), 'total' => 0.0];
            }
            $keyOf = fn (CarbonInterface $at): string => $at->toDateString();
        }

        foreach ($orders as $order) {
            $key = $keyOf($order->created_at);
            if (isset($buckets[$key])) {
                $buckets[$key]['total'] += (float) $order->total;
            }
        }

        return array_values($buckets);
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return list<array{name: string, quantity: int, total: float}>
     */
    private function topProducts(Collection $orders, int $limit): array
    {
        return $orders->flatMap(fn (Order $order) => $order->items)
            ->groupBy('product_name')
            ->map(fn (Collection $items, $name): array => [
                'name' => (string) $name,
                'quantity' => (int) $items->sum('quantity'),
                'total' => (float) $items->sum('total'),
            ])
            ->sortByDesc('quantity')
            ->take($limit)
            ->values()
            ->all();
    }

    private function phoneTail(?string $phone): string
    {
        $digits = (string) preg_replace('/\D+/', '', (string) $phone);

        return strlen($digits) >= 9 ? substr($digits, -9) : '';
    }
}
