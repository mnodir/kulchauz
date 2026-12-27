<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PreorderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake(['https://api.telegram.org/*' => Http::response(['ok' => true])]);
        $this->travelTo(now()->setTime(10, 0));
    }

    public function test_preorder_time_is_stored_separately_from_the_note(): void
    {
        $scheduledAt = now()->addDay()->setTime(18, 0);

        $this->actingAs(User::factory()->create())
            ->postJson('/orders', $this->orderPayload(['scheduled_at' => $scheduledAt->format('Y-m-d H:i'), 'note' => 'Sham kerak']))
            ->assertOk();

        $order = Order::query()->sole();
        $this->assertSame($scheduledAt->format('Y-m-d H:i'), $order->scheduled_at->format('Y-m-d H:i'));
        $this->assertSame('Sham kerak', $order->note);
    }

    public function test_regular_order_has_no_scheduled_time(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/orders', $this->orderPayload())->assertOk();

        $this->assertNull(Order::query()->sole()->scheduled_at);
    }

    public function test_preorder_in_the_past_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/orders', $this->orderPayload(['scheduled_at' => now()->subHour()->format('Y-m-d H:i')]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['scheduled_at' => 'Oldindan buyurtma uchun kelajakdagi vaqtni tanlang.']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_kitchen_orders_by_the_scheduled_time(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $later = $this->makeOrder(now()->addDays(2));
        $sooner = $this->makeOrder(now()->addDay());
        $now = $this->makeOrder();

        $this->actingAs($admin)->getJson(route('admin.kitchen.poll'))
            ->assertOk()
            ->assertJsonPath('orders.0.id', $now->id)
            ->assertJsonPath('orders.1.id', $sooner->id)
            ->assertJsonPath('orders.1.scheduled_label', $sooner->scheduled_at->format('d.m H:i'))
            ->assertJsonPath('orders.2.id', $later->id);
    }

    public function test_migration_moves_legacy_preorder_notes_into_the_new_field(): void
    {
        $migration = require database_path('migrations/2026_12_27_145028_add_scheduled_at_and_product_sort_order.php');
        $migration->down();
        $id = DB::table('orders')->insertGetId([
            'order_number' => '12345',
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'note' => '[Oldindan buyurtma: 30.12.2026 · 18:00] Sham kerak',
            'subtotal' => 5000,
            'total' => 5000,
            'delivery_type' => 'pickup',
            'payment_method' => 'cash',
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration->up();

        $order = Order::query()->findOrFail($id);
        $this->assertSame('2026-12-30 18:00', $order->scheduled_at->format('Y-m-d H:i'));
        $this->assertSame('Sham kerak', $order->note);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function orderPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'delivery_type' => 'pickup',
            'pickup_branch' => 'oratepalik',
            'payment_method' => 'cash',
            'items' => [['name' => 'Kulcha', 'price' => 50000, 'quantity' => 1]],
        ], $overrides);
    }

    private function makeOrder(?Carbon $scheduledAt = null): Order
    {
        return Order::query()->create([
            'order_number' => (string) random_int(10000, 99999),
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'scheduled_at' => $scheduledAt,
            'subtotal' => 5000,
            'delivery_fee' => 0,
            'total' => 5000,
            'delivery_type' => 'pickup',
            'payment_method' => 'cash',
            'status' => 'new',
        ]);
    }
}
