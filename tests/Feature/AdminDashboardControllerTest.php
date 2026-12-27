<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_the_live_weather_panel(): void
    {
        Http::preventStrayRequests();
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $content = $response->getContent();
        $this->assertTrue(str_contains($content, 'id="adminWeather"'));
        $this->assertTrue(str_contains($content, 'id="todayDate"'));
        $this->assertTrue(str_contains($content, 'assets/weather/quyosh_video.mp4'));
        $this->assertTrue(str_contains($content, 'assets/weather/kecha_video.mp4'));
        $this->assertTrue(str_contains($content, 'https://api.open-meteo.com/v1/forecast'));
    }

    public function test_admin_dashboard_renders_insight_sections_without_leaking_receipt_markup(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $content = $response->getContent();
        foreach (['finance', 'notifications', 'appearance', 'customerModal', 'sideClock', 'branchSwitch'] as $id) {
            $this->assertTrue(str_contains($content, 'id="'.$id.'"'), $id);
        }
        $this->assertSame(1, substr_count($content, '</body>'));
    }

    public function test_selected_branch_scopes_dashboard_and_polling_until_cleared(): void
    {
        config(['app.url' => 'https://kulcha.test']);
        $admin = User::factory()->create(['is_admin' => true]);
        $orom = $this->order(['branch_name' => 'Orom bozor filiali']);
        $this->order(['branch_name' => 'O‘ratepalik filiali']);

        $this->actingAs($admin)->get('/dashboard?branch=orom_bozor')->assertOk();
        $dashboard = $this->get('/dashboard');
        $poll = $this->getJson(route('admin.orders.poll'));
        $cleared = $this->get('/dashboard?branch=');

        $dashboard->assertViewHas('ordersCount', 1);
        $poll->assertOk()->assertJson(['count' => 1, 'latest_id' => $orom->id, 'new_count' => 1]);
        $cleared->assertViewHas('ordersCount', 2);
    }

    public function test_finance_report_counts_only_completed_orders_by_payment_method(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->order(['status' => 'completed', 'payment_method' => 'cash', 'total' => 30000]);
        $this->order(['status' => 'completed', 'payment_method' => 'click', 'total' => 10000]);
        $this->order(['status' => 'processing', 'total' => 5000]);
        $this->order(['status' => 'cancelled', 'total' => 7000]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $today = $response->viewData('finance')['today'];
        $this->assertSame(40000.0, $today['revenue']);
        $this->assertSame(20000.0, $today['average']);
        $this->assertSame(5000.0, $today['pending']);
        $this->assertSame(1, $today['cancelled']);
        $this->assertSame(['Naqd pul', 'Click (QR)'], array_column($today['payments'], 'label'));
        $this->assertSame(75, $today['payments'][0]['share']);
        $this->assertSame(40000.0, array_sum(array_column($today['chart'], 'total')));
    }

    public function test_customer_card_combines_account_and_phone_orders(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['phone' => '+998901112233']);
        $first = $this->order(['user_id' => $customer->id, 'status' => 'completed', 'total' => 40000]);
        $second = $this->order(['customer_phone' => '90 111 22 33', 'status' => 'new', 'total' => 20000]);
        $this->order(['customer_phone' => '+998 93 000 00 00']);
        $first->items()->create(['product_name' => 'Somsa', 'price' => 20000, 'quantity' => 2, 'total' => 40000]);
        $second->items()->create(['product_name' => 'Somsa', 'price' => 20000, 'quantity' => 1, 'total' => 20000]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $card = $response->viewData('customerCards')[$customer->id];
        $this->assertSame(2, $card['orders']);
        $this->assertSame(60000.0, $card['spent']);
        $this->assertSame([['name' => 'Somsa', 'quantity' => 3, 'total' => 60000.0]], $card['favorites']);
        $this->assertCount(2, $card['history']);
    }

    public function test_notifications_list_new_cancelled_and_low_rated_orders(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $this->order(['status' => 'new']);
        $this->order(['status' => 'cancelled']);
        $low = $this->order(['status' => 'completed']);
        $high = $this->order(['status' => 'completed']);
        OrderReview::query()->create(['order_id' => $low->id, 'user_id' => $customer->id, 'rating' => 2, 'comment' => 'Sovuq']);
        OrderReview::query()->create(['order_id' => $high->id, 'user_id' => $customer->id, 'rating' => 5]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $types = array_column($response->viewData('notifications'), 'type');
        sort($types);
        $this->assertSame(['cancelled', 'new', 'review'], $types);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function order(array $overrides = []): Order
    {
        return Order::query()->create(array_merge([
            'order_number' => (string) random_int(10000, 99999),
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'address' => 'Jizzax',
            'subtotal' => 40000,
            'delivery_fee' => 0,
            'total' => 40000,
            'delivery_type' => 'delivery',
            'payment_method' => 'cash',
            'status' => 'new',
        ], $overrides));
    }
}
