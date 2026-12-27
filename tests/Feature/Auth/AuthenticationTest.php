<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('name="email"', false)->assertSee('name="password"', false);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_customer_can_log_in_with_phone_in_any_format(): void
    {
        $user = User::factory()->create(['phone' => '+998901234567']);

        $response = $this->post('/login', [
            'email' => '+998 90 123 45 67',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_customer_sharing_a_phone_with_a_courier_logs_into_their_own_account(): void
    {
        User::factory()->create(['phone' => '901234567', 'password' => 'courier-pass', 'is_courier' => true]);
        $customer = User::factory()->create(['phone' => '+998 90 123 45 67']);

        $this->post('/login', [
            'email' => '901234567',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($customer);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
