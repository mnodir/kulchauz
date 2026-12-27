<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSet;
use App\Services\AdminInsights;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function index(Request $request, AdminInsights $insights): View
    {
        $branch = $insights->selectedBranch($request);

        return view('admin.kitchen', [
            'branches' => OrderController::branches(),
            'activeBranch' => $branch,
            'board' => $this->board($insights, $branch),
        ]);
    }

    public function poll(Request $request, AdminInsights $insights): JsonResponse
    {
        return response()->json($this->board($insights, $insights->selectedBranch($request)));
    }

    /**
     * @param  array{key: string, name: string}|null  $branch
     * @return array{orders: list<array<string, mixed>>, totals: list<array{name: string, quantity: int}>}
     */
    private function board(AdminInsights $insights, ?array $branch): array
    {
        $orders = $insights->scopeToBranch(Order::query(), $branch)
            ->with('items')
            ->whereIn('status', ['new', 'processing'])
            ->oldest('id')
            ->get();

        $setIds = $orders->flatMap->items->pluck('product_set_id')->filter()->unique();
        $sets = ProductSet::query()->with('items.product')->whereIn('id', $setIds)->get()->keyBy('id');

        $totals = [];
        $cards = $orders->map(function (Order $order) use ($sets, &$totals): array {
            $items = $order->items->map(function (OrderItem $item) use ($sets, &$totals): array {
                $parts = $this->setParts($sets, $item);
                $quantity = (int) $item->quantity;

                if ($parts === []) {
                    $totals[$item->product_name] = ($totals[$item->product_name] ?? 0) + $quantity;
                }
                foreach ($parts as $part) {
                    $totals[$part['name']] = ($totals[$part['name']] ?? 0) + $part['quantity'] * $quantity;
                }

                return [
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
                'branch' => (string) $order->branch_name,
                'note' => (string) $order->note,
                'time' => $order->created_at->format('H:i'),
                'created_at' => $order->created_at->toIso8601String(),
                'status_url' => route('admin.orders.status', $order),
                'items' => $items,
            ];
        })->values()->all();

        arsort($totals);

        return [
            'orders' => $cards,
            'totals' => collect($totals)
                ->map(fn (int $quantity, string|int $name): array => ['name' => (string) $name, 'quantity' => $quantity])
                ->values()
                ->all(),
        ];
    }

    /**
     * @param  Collection<int, ProductSet>  $sets
     * @return list<array{name: string, quantity: int}>
     */
    private function setParts(Collection $sets, OrderItem $item): array
    {
        $set = $item->product_set_id ? $sets->get($item->product_set_id) : null;
        if (! $set) {
            return [];
        }

        return $set->items
            ->filter(fn ($part): bool => $part->product !== null)
            ->map(fn ($part): array => ['name' => (string) $part->product->name, 'quantity' => (int) $part->quantity])
            ->values()
            ->all();
    }
}
