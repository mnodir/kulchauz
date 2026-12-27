<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'phone' => '+998901234567',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'phone' => '+998 90 123 45 67']);
    }

    public function test_registered_customer_can_log_in_again_with_the_same_password(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'phone' => '+998 90 123 45 67',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
        ]);
        $this->post('/logout');

        $response = $this->post('/login', ['email' => '+998 90 123 45 67', 'password' => 'secret-pass']);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_existing_phone_is_sent_to_login_instead_of_creating_another_account(): void
    {
        User::factory()->create(['phone' => '+998901234567']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'phone' => '+998 90 123 45 67',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('login'))->assertSessionHas('status');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_incomplete_phone_is_rejected(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'phone' => '+998 90 12',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('users', 0);
    }
}
