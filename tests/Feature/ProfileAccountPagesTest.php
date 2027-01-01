<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileAccountPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_address_and_info_pages_and_is_sent_to_login_for_personal_details(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="addresses"', false);
        $response->assertSee('id="info"', false);
        $response->assertSee('id="profile-info"', false);
        $response->assertSee('href="#addresses"', false);
        $response->assertSee('href="#info"', false);
        $response->assertSee('href="'.route('login').'"', false);
        $response->assertDontSee('id="profileModal"', false);
        $response->assertDontSee('id="addressesModal"', false);
        $response->assertDontSee('id="infoModal"', false);
        $response->assertDontSee('id="profilePhotoInput"', false);
        $response->assertSee('id="bonus"', false);
    }

    public function test_customer_opens_profile_sections_as_separate_pages(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
            'name' => 'Navruz',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee('href="#profile-info"', false);
        $response->assertSee('href="#addresses"', false);
        $response->assertSee('href="#bonus"', false);
        $response->assertSee('href="#info"', false);
        $response->assertSee('id="profile-info"', false);
        $response->assertSee('id="addresses"', false);
        $response->assertSee('id="bonus"', false);
        $response->assertSee('id="info"', false);
        $response->assertSee('id="profileForm"', false);
        $response->assertSee('id="profilePhotoInput"', false);
        $response->assertSee('id="savedAddressesList"', false);
        $response->assertSee('id="addAddressForm"', false);
        $response->assertSee('1 bonus = 1 so‘m', false);
        $response->assertDontSee('id="profileModal"', false);
        $response->assertDontSee('id="addressesModal"', false);
        $response->assertDontSee('id="infoModal"', false);
        $response->assertDontSee('data-profile-open', false);
        $response->assertDontSee('data-addresses-open', false);
        $response->assertDontSee('data-info-open', false);
    }

    public function test_profile_page_shows_cart_quantity_controls(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="profileCart"', false);
        $response->assertSee('id="profileCartItems"', false);
        $response->assertSee('data-step="-1"', false);
        $response->assertSee('Kamaytirish', false);
    }

    public function test_customer_bonus_page_shows_the_available_balance(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        Order::query()->create([
            'user_id' => $user->id,
            'order_number' => '10421',
            'customer_name' => 'Navruz',
            'customer_phone' => '+998 90 111 22 33',
            'subtotal' => 100000,
            'delivery_fee' => 0,
            'total' => 100000,
            'delivery_type' => 'delivery',
            'payment_method' => 'cash',
            'status' => 'completed',
            'bonus_earned' => 3500,
            'bonus_used' => 0,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee('id="profBonusValue">3 500 so\'m', false);
        $response->assertSee('3 500 so\'m', false);
    }

    public function test_admin_personal_details_still_open_the_dashboard(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertOk();
        $response->assertSee('href="'.route('dashboard').'"', false);
        $response->assertSee('Admin panelni ochish', false);
        $response->assertDontSee('id="profileForm"', false);
        $response->assertSee('<a class="prof-row" href="'.route('dashboard').'">', false);
    }
}
