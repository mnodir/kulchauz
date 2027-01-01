<?php

namespace Tests\Feature;

use App\Http\Controllers\OrderController;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerOrderFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_list_or_cancel_orders(): void
    {
        $this->getJson('/api/my-orders')->assertUnauthorized();

        $order = $this->makeOrder();

        $this->postJson('/api/my-orders/'.$order->id.'/cancel')->assertUnauthorized();
        $this->assertSame('new', $order->fresh()->status);
    }

    public function test_customer_sees_own_order_and_can_reorder_items(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $product = $this->makeProduct('Kulcha', 20000);

        $this->actingAs($user)->postJson('/orders', $this->orderPayload($product, [
            'customer_phone' => $user->phone,
        ]))->assertOk();

        $response = $this->actingAs($user)->getJson('/api/my-orders');

        $response->assertOk();
        $response->assertJsonPath('orders.0.items.0.name', 'Kulcha');
        $response->assertJsonPath('orders.0.items.0.product_id', $product->id);
        $response->assertJsonPath('orders.0.can_cancel', true);
    }

    public function test_customer_can_cancel_a_new_order(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $order = $this->makeOrder([
            'user_id' => $user->id,
            'customer_phone' => $user->phone,
            'status' => 'new',
        ]);

        $response = $this->actingAs($user)->postJson('/api/my-orders/'.$order->id.'/cancel');

        $response->assertOk();
        $response->assertJsonPath('message', 'Buyurtma bekor qilindi.');
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_customer_cannot_cancel_an_order_that_is_already_processing(): void
    {
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $order = $this->makeOrder([
            'user_id' => $user->id,
            'customer_phone' => $user->phone,
            'status' => 'processing',
        ]);

        $response = $this->actingAs($user)->postJson('/api/my-orders/'.$order->id.'/cancel');

        $response->assertUnprocessable();
        $response->assertJsonPath('message', 'Faqat hali qabul qilinmagan yangi buyurtmani bekor qilish mumkin.');
        $this->assertSame('processing', $order->fresh()->status);
    }

    public function test_customer_cannot_cancel_someone_elses_order(): void
    {
        $owner = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $other = User::factory()->create(['phone' => '+998 90 444 55 66']);
        $order = $this->makeOrder([
            'user_id' => $owner->id,
            'customer_phone' => $owner->phone,
        ]);

        $this->actingAs($other)
            ->postJson('/api/my-orders/'.$order->id.'/cancel')
            ->assertNotFound();

        $this->assertSame('new', $order->fresh()->status);
    }

    public function test_pickup_requires_a_branch_and_stores_the_selected_branch(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $product = $this->makeProduct('Somsa', 18000);

        $this->actingAs($user)->postJson('/orders', $this->orderPayload($product, [
            'delivery_type' => 'pickup',
            'address' => null,
            'customer_phone' => $user->phone,
        ]))->assertUnprocessable()
            ->assertJsonPath('message', 'Olib ketish uchun filialni tanlang.');

        $response = $this->actingAs($user)->postJson('/orders', $this->orderPayload($product, [
            'delivery_type' => 'pickup',
            'pickup_branch' => 'orom_bozor',
            'address' => null,
            'customer_phone' => $user->phone,
        ]));

        $response->assertOk();
        $this->assertDatabaseHas('orders', [
            'order_number' => $response->json('order_number'),
            'delivery_type' => 'pickup',
            'pickup_branch' => 'orom_bozor',
            'branch_name' => 'Orom bozor filiali',
            'payment_method' => 'click',
        ]);
    }

    public function test_order_response_includes_a_tracking_link(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $product = $this->makeProduct('Non', 15000);

        $response = $this->actingAs($user)->postJson('/orders', $this->orderPayload($product, [
            'customer_phone' => $user->phone,
        ]));

        $response->assertOk();
        $response->assertJsonPath('track_url', route('orders.track', ['code' => $response->json('order_number')]));
    }

    public function test_set_is_ordered_at_the_server_price(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $first = $this->makeProduct('Kulcha', 12000);
        $second = $this->makeProduct('Somsa', 10000);
        $set = ProductSet::query()->create([
            'name' => 'Kulcha to‘plami',
            'price' => 22000,
            'is_active' => true,
        ]);
        $set->items()->create(['product_id' => $first->id, 'quantity' => 1]);
        $set->items()->create(['product_id' => $second->id, 'quantity' => 1]);

        $response = $this->actingAs($user)->postJson('/orders', [
            'customer_name' => 'Navruz',
            'customer_phone' => $user->phone,
            'address' => 'Jizzax',
            'latitude' => 40.12,
            'longitude' => 67.84,
            'delivery_type' => 'delivery',
            'payment_method' => 'cash',
            'items' => [[
                'name' => 'Arzon nom',
                'price' => 1000,
                'quantity' => 2,
                'set_id' => $set->id,
            ]],
        ]);

        $response->assertOk();
        $response->assertJsonPath('total', 44000);
        $this->assertDatabaseHas('order_items', [
            'product_set_id' => $set->id,
            'product_name' => 'Kulcha to‘plami',
            'price' => 22000,
            'quantity' => 2,
            'total' => 44000,
        ]);
    }

    public function test_customer_can_rate_a_completed_order_once(): void
    {
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $order = $this->makeOrder([
            'user_id' => $user->id,
            'customer_phone' => $user->phone,
            'status' => 'completed',
        ]);

        $this->actingAs($user)->postJson('/api/my-orders/'.$order->id.'/review', [
            'rating' => 5,
            'comment' => 'Issiq yetib keldi',
        ])->assertOk()->assertJsonPath('message', 'Rahmat, bahoyingiz saqlandi.');

        $this->assertDatabaseHas('order_reviews', [
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Issiq yetib keldi',
        ]);

        $this->actingAs($user)->postJson('/api/my-orders/'.$order->id.'/review', [
            'rating' => 4,
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Bu buyurtma allaqachon baholangan.');
    }

    public function test_review_requires_a_rating_between_one_and_five(): void
    {
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $order = $this->makeOrder([
            'user_id' => $user->id,
            'customer_phone' => $user->phone,
            'status' => 'completed',
        ]);

        $this->actingAs($user)->postJson('/api/my-orders/'.$order->id.'/review', [
            'rating' => 6,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['rating']);
    }

    public function test_tracking_page_shows_the_map_sheet_for_an_order(): void
    {
        $this->makeOrder([
            'order_number' => '48291',
            'status' => 'processing',
            'latitude' => 40.1250000,
            'longitude' => 67.8420000,
            'branch_name' => 'O‘ratepalik filiali',
        ]);

        $response = $this->get('/buyurtma-holati?code=48291');

        $response->assertOk();
        $response->assertSee('Buyurtmangiz tayyorlanmoqda', false);
        $response->assertSee('id="trackMap"', false);
        $response->assertSee('Batafsil', false);
        $response->assertSee('Taxminiy yetkazish vaqti:', false);
        $response->assertSee('https://telegram.org/js/telegram-web-app.js', false);
        $response->assertSee('kulchauz.up.railway.app', false);
    }

    public function test_tracking_mini_app_url_uses_the_railway_host_when_app_url_is_local(): void
    {
        config(['app.url' => 'http://localhost:8000']);

        $this->assertSame(
            'https://kulchauz.up.railway.app/buyurtma-holati?code=48291',
            OrderController::trackingMiniAppUrl('48291')
        );
    }

    public function test_tracking_mini_app_can_be_framed_by_telegram(): void
    {
        $response = $this->get('/buyurtma-holati');

        $response->assertOk();
        $response->assertHeaderMissing('X-Frame-Options');
        $response->assertHeader(
            'Content-Security-Policy',
            "frame-ancestors 'self' https://web.telegram.org https://webk.telegram.org https://webz.telegram.org"
        );
    }

    public function test_catalog_mini_app_can_be_framed_by_telegram(): void
    {
        $response = $this->get('/mahsulotlar');

        $response->assertOk();
        $response->assertHeaderMissing('X-Frame-Options');
        $response->assertHeader(
            'Content-Security-Policy',
            "frame-ancestors 'self' https://web.telegram.org https://webk.telegram.org https://webz.telegram.org"
        );
    }

    public function test_home_page_still_blocks_foreign_frames(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeaderMissing('Content-Security-Policy');
    }

    public function test_tracking_shows_courier_location_only_while_on_the_way(): void
    {
        $courier = User::factory()->create([
            'is_courier' => true,
            'courier_lat' => 40.1155000,
            'courier_lng' => 67.8422000,
            'courier_located_at' => now(),
        ]);
        $order = $this->makeOrder([
            'status' => 'on_the_way',
            'courier_id' => $courier->id,
            'order_number' => '48291',
        ]);

        $this->getJson('/api/orders/track?code=48291')
            ->assertOk()
            ->assertJsonPath('order.courier_location.lat', 40.1155)
            ->assertJsonPath('order.courier_location.lng', 67.8422);

        $order->update(['status' => 'completed']);

        $this->getJson('/api/orders/track?code=48291')
            ->assertOk()
            ->assertJsonPath('order.courier_location', null);
    }

    public function test_courier_can_share_location_and_customer_cannot(): void
    {
        $courier = User::factory()->create(['is_courier' => true]);
        $customer = User::factory()->create(['is_courier' => false]);

        $this->actingAs($courier)->postJson('/courier/location', [
            'latitude' => 40.12,
            'longitude' => 67.83,
        ])->assertOk();

        $courier->refresh();
        $this->assertEquals(40.12, (float) $courier->courier_lat);
        $this->assertEquals(67.83, (float) $courier->courier_lng);

        $this->actingAs($customer)->postJson('/courier/location', [
            'latitude' => 40.12,
            'longitude' => 67.83,
        ])->assertRedirect(route('home'));
    }

    public function test_storefront_omits_reorder_and_labels_order_cancel(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Yana buyurtma berish', false);
        $response->assertSee('Buyurtmani bekor qilish', false);
        $response->assertSee('Saytda kuzatish', false);
        $response->assertSee('done-track', false);
    }

    public function test_catalog_lists_sets_built_from_active_products(): void
    {
        $this->makeProduct('Kulcha', 12000);
        $this->makeProduct('Somsa', 10000);

        $response = $this->get('/mahsulotlar');

        $response->assertOk();
        $response->assertSee('kulchaCatalogSets', false);
        $response->assertSee('Kulcha to\\u2018plami', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function orderPayload(Product $product, array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'address' => 'Jizzax',
            'latitude' => 40.12,
            'longitude' => 67.84,
            'delivery_type' => 'delivery',
            'payment_method' => 'click',
            'items' => [[
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 2,
                'product_id' => $product->id,
            ]],
        ], $overrides);
    }

    private function makeProduct(string $name, int $price): Product
    {
        return Product::query()->create([
            'name' => $name,
            'price' => $price,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeOrder(array $overrides = []): Order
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
