<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminKitchenTest extends TestCase
{
    use RefreshDatabase;

    public function test_kitchen_shows_only_orders_that_still_need_preparing(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $new = $this->makeOrder('new', 2);
        $processing = $this->makeOrder('processing', 3);
        $ready = $this->makeOrder('ready', 4);
        $this->makeOrder('cancelled', 5);

        $this->actingAs($admin)->get(route('admin.kitchen'))->assertRedirect(route('dashboard').'#kitchen');

        $this->get(route('dashboard'))->assertOk()->assertSee('id="kitchen"', false);

        $this->getJson(route('admin.kitchen.poll'))
            ->assertOk()
            ->assertJsonCount(2, 'orders')
            ->assertJsonPath('orders.0.id', $new->id)
            ->assertJsonPath('orders.1.id', $processing->id)
            ->assertJsonCount(1, 'ready')
            ->assertJsonPath('ready.0.id', $ready->id)
            ->assertJsonPath('totals.0', ['name' => 'Kulcha', 'quantity' => 5, 'image' => null]);
    }

    public function test_kitchen_expands_sets_into_products(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = Product::query()->create(['name' => 'Kulcha', 'price' => 5000, 'is_active' => true]);
        $set = ProductSet::query()->create(['name' => 'Set', 'price' => 15000, 'is_active' => true]);
        $set->items()->create(['product_id' => $product->id, 'quantity' => 3]);
        $order = $this->makeOrder('new', 1);
        $order->items()->create(['product_set_id' => $set->id, 'product_name' => 'Set', 'price' => 15000, 'quantity' => 2, 'total' => 30000]);

        $this->actingAs($admin)->getJson(route('admin.kitchen.poll'))
            ->assertOk()
            ->assertJsonPath('orders.0.items.1.parts.0.name', 'Kulcha')
            ->assertJsonPath('totals.0.quantity', 7);
    }

    public function test_kitchen_respects_the_selected_branch(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->makeOrder('new', 1, 'oratepalik');
        $other = $this->makeOrder('new', 1, 'orom_bozor');

        $this->actingAs($admin)->get(route('admin.kitchen', ['branch' => 'orom_bozor']))->assertRedirect();

        $this->getJson(route('admin.kitchen.poll'))
            ->assertJsonCount(1, 'orders')
            ->assertJsonPath('orders.0.id', $other->id)
            ->assertJsonPath('orders.0.branch', 'Orom bozor filiali');
    }

    public function test_customers_cannot_open_the_kitchen(): void
    {
        $response = $this->actingAs(User::factory()->create())->getJson(route('admin.kitchen.poll'));

        $this->assertNotSame(200, $response->status());
    }

    private function makeOrder(string $status, int $quantity, ?string $branch = null): Order
    {
        $order = Order::query()->create([
            'order_number' => (string) random_int(10000, 99999),
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'subtotal' => 5000 * $quantity,
            'delivery_fee' => 0,
            'total' => 5000 * $quantity,
            'delivery_type' => 'pickup',
            'pickup_branch' => $branch,
            'payment_method' => 'cash',
            'status' => $status,
        ]);
        $order->items()->create(['product_name' => 'Kulcha', 'price' => 5000, 'quantity' => $quantity, 'total' => 5000 * $quantity]);

        return $order;
    }
}
