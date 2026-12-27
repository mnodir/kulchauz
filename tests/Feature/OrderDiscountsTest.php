<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PromoCode;
use App\Models\User;
use App\Services\OrderDiscounts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderDiscountsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake(['https://api.telegram.org/*' => Http::response(['ok' => true])]);
    }

    public function test_admin_can_create_toggle_and_delete_a_promo_code(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.promo-codes.store'), [
            'code' => 'kulcha10',
            'type' => 'percent',
            'value' => 10,
            'once_per_user' => 1,
        ])->assertRedirect(route('dashboard').'#rewards');

        $promo = PromoCode::query()->sole();
        $this->assertSame('KULCHA10', $promo->code);
        $this->assertTrue($promo->once_per_user);

        $this->patch(route('admin.promo-codes.toggle', $promo))->assertRedirect();
        $this->assertFalse($promo->fresh()->is_active);

        $this->delete(route('admin.promo-codes.destroy', $promo))->assertRedirect();
        $this->assertModelMissing($promo);
    }

    public function test_percent_promo_code_cannot_exceed_one_hundred(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.promo-codes.store'), [
            'code' => 'BIG',
            'type' => 'percent',
            'value' => 150,
        ])->assertSessionHasErrorsIn('promoCode', 'value');

        $this->assertDatabaseCount('promo_codes', 0);
    }

    public function test_customer_cannot_manage_promo_codes(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.promo-codes.store'), ['code' => 'FREE', 'type' => 'percent', 'value' => 90]);

        $this->assertDatabaseCount('promo_codes', 0);
    }

    public function test_promo_code_reduces_the_order_total(): void
    {
        $user = User::factory()->create();
        PromoCode::factory()->create(['code' => 'SALE', 'value' => 10]);

        $this->actingAs($user)->postJson(route('orders.promo'), ['promo_code' => 'sale', 'subtotal' => 100000])
            ->assertOk()
            ->assertJsonPath('code', 'SALE');

        $response = $this->postJson('/orders', $this->orderPayload(['promo_code' => 'sale']))->assertOk();

        $order = Order::query()->sole();
        $this->assertSame(10000, $order->promo_discount);
        $this->assertEquals(90000 + (float) $order->delivery_fee, (float) $order->total);
        $response->assertJsonPath('discount', 10000);
    }

    public function test_expired_promo_code_is_rejected(): void
    {
        PromoCode::factory()->expired()->create(['code' => 'OLD']);

        $this->actingAs(User::factory()->create())
            ->postJson('/orders', $this->orderPayload(['promo_code' => 'OLD']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('promo_code');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_one_time_promo_code_cannot_be_reused_unless_the_order_was_cancelled(): void
    {
        $user = User::factory()->create();
        $promo = PromoCode::factory()->create(['code' => 'ONCE']);
        $previous = $this->makeOrder($user, ['promo_code_id' => $promo->id]);

        $this->actingAs($user)->postJson(route('orders.promo'), ['promo_code' => 'ONCE', 'subtotal' => 100000])
            ->assertUnprocessable();

        $previous->update(['status' => 'cancelled']);

        $this->postJson(route('orders.promo'), ['promo_code' => 'ONCE', 'subtotal' => 100000])->assertOk();
    }

    public function test_promo_code_usage_limit_is_enforced(): void
    {
        $promo = PromoCode::factory()->create(['code' => 'LIMIT', 'usage_limit' => 1]);
        $this->makeOrder(User::factory()->create(), ['promo_code_id' => $promo->id]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('orders.promo'), ['promo_code' => 'LIMIT', 'subtotal' => 100000])
            ->assertUnprocessable();
    }

    public function test_bonus_is_available_only_after_the_order_is_completed(): void
    {
        $user = User::factory()->create();
        $discounts = app(OrderDiscounts::class);

        $this->actingAs($user)->postJson('/orders', $this->orderPayload())->assertOk();
        $order = Order::query()->sole();

        $this->assertSame(3000, $order->bonus_earned);
        $this->assertSame(0, $discounts->bonusBalance($user));

        $order->update(['status' => 'completed']);
        $this->assertSame(3000, $discounts->bonusBalance($user));
    }

    public function test_spending_bonus_is_capped_and_refunded_on_cancellation(): void
    {
        $user = User::factory()->create();
        $this->makeOrder($user, ['status' => 'completed', 'bonus_earned' => 50000]);

        $response = $this->actingAs($user)->postJson('/orders', $this->orderPayload(['use_bonus' => true]))->assertOk();

        $order = Order::query()->latest('id')->first();
        $this->assertSame(20000, $order->bonus_used);
        $this->assertSame(2400, $order->bonus_earned);
        $response->assertJsonPath('bonus_balance', 30000);

        $order->update(['status' => 'cancelled']);
        $this->assertSame(50000, app(OrderDiscounts::class)->bonusBalance($user));
    }

    public function test_changing_the_delivery_fee_keeps_the_discount(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = $this->makeOrder(User::factory()->create(), ['promo_discount' => 10000, 'bonus_used' => 5000]);

        $this->actingAs($admin)->patchJson(route('admin.orders.delivery-fee', $order), ['delivery_fee' => 12000])
            ->assertOk()
            ->assertJsonPath('total', 97000);
    }

    public function test_courier_collects_the_discounted_total(): void
    {
        $courier = User::factory()->create(['is_courier' => true]);
        $this->makeOrder(User::factory()->create(), [
            'courier_id' => $courier->id,
            'status' => 'ready',
            'promo_discount' => 15000,
            'total' => 85000,
        ]);

        $content = $this->actingAs($courier)->get(route('courier.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('data-total="85 000 so‘m"', $content);
    }

    public function test_admin_can_change_loyalty_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.loyalty.save'), ['earn_percent' => 5, 'max_spend_percent' => 30])
            ->assertRedirect();

        $this->assertSame(['earn_percent' => 5, 'max_spend_percent' => 30], app(OrderDiscounts::class)->loyaltySettings());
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
            'items' => [['name' => 'Kulcha', 'price' => 50000, 'quantity' => 2]],
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeOrder(User $user, array $overrides = []): Order
    {
        return Order::query()->create(array_merge([
            'user_id' => $user->id,
            'order_number' => (string) random_int(10000, 99999),
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 999 88 77',
            'subtotal' => 100000,
            'delivery_fee' => 0,
            'total' => 100000,
            'delivery_type' => 'delivery',
            'payment_method' => 'cash',
            'status' => 'new',
        ], $overrides));
    }
}
