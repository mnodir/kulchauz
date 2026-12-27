<?php

namespace Tests\Feature;

use App\Models\CourierSettlement;
use App\Models\Order;
use App\Models\User;
use App\Services\CourierAccounts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierSettlementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_account_subtracts_courier_pay_from_collected_cash(): void
    {
        $courier = User::factory()->create(['is_courier' => true]);
        $this->makeOrder($courier, 'cash');
        $this->makeOrder($courier, 'card');
        $this->makeOrder($courier, 'cash', 'on_the_way');

        $this->assertSame(
            ['orders' => 2, 'cash' => 60000, 'pay' => 16000, 'balance' => 44000],
            app(CourierAccounts::class)->pendingFor($courier)
        );
    }

    public function test_admin_settles_a_courier_once(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $courier = User::factory()->create(['is_courier' => true]);
        $order = $this->makeOrder($courier, 'cash');

        $this->actingAs($admin)->post(route('admin.couriers.settle', $courier))
            ->assertRedirect(route('dashboard').'#couriers')
            ->assertSessionHas('courier_success');

        $settlement = CourierSettlement::query()->sole();
        $this->assertSame(52000, $settlement->balance);
        $this->assertTrue($order->fresh()->courier_settled);
        $this->assertSame($settlement->id, $order->fresh()->courier_settlement_id);

        $this->post(route('admin.couriers.settle', $courier))->assertSessionHas('courier_error');
        $this->assertDatabaseCount('courier_settlements', 1);
    }

    public function test_settling_a_non_courier_returns_404(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.couriers.settle', User::factory()->create()))->assertNotFound();
    }

    public function test_couriers_cannot_settle_their_own_account(): void
    {
        $courier = User::factory()->create(['is_courier' => true]);
        $this->makeOrder($courier, 'cash');

        $this->actingAs($courier)->post(route('admin.couriers.settle', $courier));

        $this->assertDatabaseCount('courier_settlements', 0);
    }

    public function test_admin_and_courier_panels_show_the_settlement(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $courier = User::factory()->create(['is_courier' => true]);
        $this->makeOrder($courier, 'cash');
        CourierSettlement::factory()->for($courier, 'courier')->create();

        $this->actingAs($admin)->get(route('dashboard'))->assertOk()->assertSee('52 000 so‘m')->assertSee('Oxirgi hisob-kitoblar');
        $this->actingAs($courier)->get(route('courier.dashboard'))->assertOk()->assertSee('Kassaga topshirasiz');
    }

    private function makeOrder(User $courier, string $paymentMethod, string $status = 'completed'): Order
    {
        return Order::query()->create([
            'order_number' => (string) random_int(10000, 99999),
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'courier_id' => $courier->id,
            'courier_pay' => 8000,
            'subtotal' => 50000,
            'delivery_fee' => 10000,
            'total' => 60000,
            'delivery_type' => 'delivery',
            'payment_method' => $paymentMethod,
            'status' => $status,
        ]);
    }
}
