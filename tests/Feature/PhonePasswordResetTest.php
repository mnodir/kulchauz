<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\PhonePasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PhonePasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storage = sys_get_temp_dir().'/kulcha-reset-'.uniqid();
        File::ensureDirectoryExists($this->storage.'/app');
        $this->app->useStoragePath($this->storage);
        Http::fake(['https://api.telegram.org/*' => Http::response(['ok' => true])]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storage);

        parent::tearDown();
    }

    public function test_customer_can_reset_password_with_a_code_from_the_telegram_bot(): void
    {
        $this->configureBot('secret');
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);

        $this->get(route('password.request'))->assertOk()->assertSee('?start=reset', false);

        $this->sendUpdate(['text' => '/start reset']);
        $this->sendUpdate(['contact' => ['phone_number' => '998901112233', 'user_id' => 555]]);

        $code = $this->sentCode();
        $this->post(route('password.phone'), $this->resetPayload($code))->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-password-1', $user->fresh()->password));
        $this->assertDatabaseCount('password_reset_codes', 0);
    }

    public function test_bot_does_not_issue_a_code_for_someone_elses_contact(): void
    {
        $this->configureBot('secret');
        User::factory()->create(['phone' => '+998 90 111 22 33']);

        $this->sendUpdate(['text' => '/start reset']);
        $this->sendUpdate(['contact' => ['phone_number' => '998901112233', 'user_id' => 777]]);

        $this->assertDatabaseCount('password_reset_codes', 0);
    }

    public function test_unsecured_webhook_cannot_issue_a_code(): void
    {
        $this->configureBot('');
        User::factory()->create(['phone' => '+998 90 111 22 33']);

        $this->sendUpdate(['text' => '/start reset'], '');
        $this->sendUpdate(['contact' => ['phone_number' => '998901112233', 'user_id' => 555]], '');

        $this->assertDatabaseCount('password_reset_codes', 0);
    }

    public function test_code_is_locked_after_too_many_wrong_attempts(): void
    {
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $resets = app(PhonePasswordReset::class);
        $code = $resets->issueCode($user);
        $wrong = $code === '100000' ? '100001' : '100000';

        foreach (range(1, 5) as $attempt) {
            $this->assertFalse($resets->reset($user->phone, $wrong, 'new-password-1'));
        }

        $this->post(route('password.phone'), $this->resetPayload($code))->assertSessionHasErrorsIn('phoneReset', 'code');
        $this->assertFalse(Hash::check('new-password-1', $user->fresh()->password));
    }

    public function test_expired_code_is_rejected(): void
    {
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);
        $code = app(PhonePasswordReset::class)->issueCode($user);

        $this->travel(11)->minutes();

        $this->post(route('password.phone'), $this->resetPayload($code))->assertSessionHasErrorsIn('phoneReset', 'code');
    }

    public function test_admin_can_give_a_customer_a_new_password(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['phone' => '+998 90 111 22 33']);

        $response = $this->actingAs($admin)->post(route('users.reset-password'), ['phone' => '901112233']);

        $response->assertRedirect(route('dashboard').'#users');
        $password = session('user_reset.password');
        $this->assertTrue(Hash::check($password, $user->fresh()->password));
    }

    public function test_admin_reset_does_not_touch_staff_accounts(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $courier = User::factory()->create(['is_courier' => true, 'phone' => '+998 90 111 22 33']);

        $this->actingAs($admin)->post(route('users.reset-password'), ['user_id' => $courier->id])
            ->assertSessionHas('user_reset_error');

        $this->assertSame($courier->password, $courier->fresh()->password);
    }

    public function test_customer_cannot_use_the_admin_reset(): void
    {
        $victim = User::factory()->create(['phone' => '+998 90 111 22 33']);

        $this->actingAs(User::factory()->create())->post(route('users.reset-password'), ['user_id' => $victim->id]);

        $this->assertSame($victim->password, $victim->fresh()->password);
    }

    private function configureBot(string $secret): void
    {
        config(['services.telegram.webhook_secret' => '']);
        DB::table('app_settings')->insert([
            'key' => 'telegram',
            'value' => json_encode(['enabled' => true, 'bot_token' => '1:test', 'chat_id' => '1', 'webhook_secret' => $secret]),
        ]);
    }

    /**
     * @param  array<string, mixed>  $message
     */
    private function sendUpdate(array $message, string $secret = 'secret'): void
    {
        $this->postJson(route('telegram.webhook'), [
            'message' => $message + ['chat' => ['id' => 555, 'type' => 'private'], 'from' => ['id' => 555]],
        ], ['X-Telegram-Bot-Api-Secret-Token' => $secret])->assertOk();
    }

    private function sentCode(): string
    {
        $code = null;
        Http::assertSent(function (Request $request) use (&$code): bool {
            if (preg_match('/<code>(\d{6})<\/code>/', (string) ($request['text'] ?? ''), $match)) {
                $code = $match[1];

                return true;
            }

            return false;
        });

        return (string) $code;
    }

    /**
     * @return array<string, string>
     */
    private function resetPayload(string $code): array
    {
        return [
            'phone' => '+998 90 111 22 33',
            'code' => $code,
            'password' => 'new-password-1',
            'password_confirmation' => 'new-password-1',
        ];
    }
}
