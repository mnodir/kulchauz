<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutReturnTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_login_returns_to_the_same_catalog_section(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'checkout' => '1',
            'return_to' => '/#catalog',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/?open_checkout=1#catalog');
    }

    public function test_checkout_login_returns_to_the_product_page(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'checkout' => '1',
            'return_to' => '/mahsulotlar/28',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/mahsulotlar/28?open_checkout=1');
    }

    public function test_checkout_login_rejects_an_external_return_path(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'checkout' => '1',
            'return_to' => 'https://evil.example/phish',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/?open_checkout=1');
    }

    public function test_checkout_registration_keeps_the_catalog_hash(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'phone' => '+998 90 123 45 67',
            'email' => 'checkout@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'checkout' => '1',
            'return_to' => '/mahsulotlar#catalog',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/mahsulotlar?open_checkout=1#catalog');
    }
}
