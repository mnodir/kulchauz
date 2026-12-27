<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSet;
use App\Services\AdminInsights;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KitchenController extends Controller
{
    public function index(Request $request, AdminInsights $insights): RedirectResponse
    {
        $insights->selectedBranch($request);

        return redirect()->to(route('dashboard').'#kitchen');
    }

    public function poll(Request $request, AdminInsights $insights): JsonResponse
    {
        return response()->json($this->board($insights, $insights->selectedBranch($request)));
    }

    /**
     * @param  array{key: string, name: string}|null  $branch
     * @return array{orders: list<array<string, mixed>>, ready: list<array<string, mixed>>, totals: list<array{name: string, quantity: int, image: string|null}>}
     */
    public function board(AdminInsights $insights, ?array $branch): array
    {
        $orders = $insights->scopeToBranch(Order::query(), $branch)
            ->with('items.product:id,image')
            ->whereIn('status', ['new', 'processing'])
            ->oldest('id')
            ->get()
            ->sortBy(fn (Order $order): int => ($order->scheduled_at ?? $order->created_at)->getTimestamp())
            ->values();

        $setIds = $orders->flatMap->items->pluck('product_set_id')->filter()->unique();
        $sets = ProductSet::query()->with('items.product')->whereIn('id', $setIds)->get()->keyBy('id');

        $totals = [];
        $images = [];
        $branchNames = collect(OrderController::branches())->pluck('name', 'key');
        $cards = $orders->map(function (Order $order) use ($sets, $branchNames, &$totals, &$images): array {
            $items = $order->items->map(function (OrderItem $item) use ($sets, &$totals, &$images): array {
                $parts = $this->setParts($sets, $item);
                $quantity = (int) $item->quantity;
                $set = $item->product_set_id ? $sets->get($item->product_set_id) : null;
                $image = $this->imageUrl($set ? $set->image : $item->product?->image);

                if ($parts === []) {
                    $totals[$item->product_name] = ($totals[$item->product_name] ?? 0) + $quantity;
                    $images[$item->product_name] ??= $image;
                }
                foreach ($parts as $part) {
                    $totals[$part['name']] = ($totals[$part['name']] ?? 0) + $part['quantity'] * $quantity;
                    $images[$part['name']] ??= $part['image'];
                }

                return [
                    'id' => $item->id,
                    'image' => $image,
                    'name' => (string) $item->product_name,
                    'quantity' => $quantity,
                    'parts' => $parts,
                ];
            })->values()->all();

            return [
                'id' => $order->id,
                'number' => (string) $order->order_number,
                'status' => $order->status,
                'customer' => (string) $order->customer_name,
                'delivery_type' => $order->delivery_type,
                'branch' => (string) ($order->branch_name ?: $branchNames->get($order->pickup_branch)),
                'payment_method' => (string) $order->payment_method,
                'note' => (string) $order->note,
                'time' => $order->created_at->format('H:i'),
                'created_at' => $order->created_at->toIso8601String(),
                'scheduled_at' => $order->scheduled_at?->toIso8601String(),
                'scheduled_label' => $order->scheduled_at?->format('d.m H:i'),
                'status_url' => route('admin.orders.status', $order),
                'items' => $items,
            ];
        })->values()->all();

        arsort($totals);

        $ready = $insights->scopeToBranch(Order::query(), $branch)
            ->where('status', 'ready')
            ->latest('updated_at')
            ->limit(8)
            ->get(['id', 'order_number', 'customer_name', 'delivery_type', 'updated_at'])
            ->map(fn (Order $order): array => [
                'id' => $order->id,
                'number' => (string) $order->order_number,
                'customer' => (string) $order->customer_name,
                'delivery_type' => $order->delivery_type,
                'time' => $order->updated_at->format('H:i'),
            ])
            ->values()
            ->all();

        return [
            'orders' => $cards,
            'ready' => $ready,
            'totals' => collect($totals)
                ->map(fn (int $quantity, string|int $name): array => ['name' => (string) $name, 'quantity' => $quantity, 'image' => $images[$name] ?? null])
                ->values()
                ->all(),
        ];
    }

    private function imageUrl(?string $path): ?string
    {
        return $path ? asset('storage/'.$path) : null;
    }

    /**
     * @param  Collection<int, ProductSet>  $sets
     * @return list<array{name: string, quantity: int, image: string|null}>
     */
    private function setParts(Collection $sets, OrderItem $item): array
    {
        $set = $item->product_set_id ? $sets->get($item->product_set_id) : null;
        if (! $set) {
            return [];
        }

        return $set->items
            ->filter(fn ($part): bool => $part->product !== null)
            ->map(fn ($part): array => ['name' => (string) $part->product->name, 'quantity' => (int) $part->quantity, 'image' => $this->imageUrl($part->product->image)])
            ->values()
            ->all();
    }
}
