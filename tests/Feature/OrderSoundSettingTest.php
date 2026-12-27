<?php

namespace Tests\Feature;

use App\Http\Controllers\OrderController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class OrderSoundSettingTest extends TestCase
{
    use RefreshDatabase;

    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storage = sys_get_temp_dir().'/kulcha-sound-'.uniqid();
        File::ensureDirectoryExists($this->storage.'/app');
        File::ensureDirectoryExists($this->storage.'/framework/views');
        $this->app->useStoragePath($this->storage);
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storage);

        parent::tearDown();
    }

    public function test_previously_saved_sounds_are_ignored_and_the_admin_panel_stays_silent(): void
    {
        File::put(storage_path('app/site_settings.json'), json_encode([
            'order_sound_type' => 'voice',
            'order_sound_text' => 'Yangi buyurtma!',
            'order_sound_file' => 'sounds/old.mp3',
        ]));
        View::share('siteSettings', OrderController::siteSettings());
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $content = $response->getContent();
        $this->assertSame('', OrderController::siteSettings()['order_sound_file']);
        $this->assertFalse(str_contains($content, 'id="soundToggleBtn"'));
        $this->assertFalse(str_contains($content, 'speechSynthesis'));
        $this->assertFalse(str_contains($content, 'AudioContext'));
    }

    public function test_courier_panel_stays_silent_without_an_uploaded_sound(): void
    {
        View::share('siteSettings', OrderController::siteSettings());
        $courier = User::factory()->create(['is_courier' => true]);

        $response = $this->actingAs($courier)->get(route('courier.dashboard'));

        $response->assertOk();
        $content = $response->getContent();
        $this->assertFalse(str_contains($content, 'id="courierSoundToggleBtn"'));
        $this->assertFalse(str_contains($content, 'speechSynthesis'));
        $this->assertFalse(str_contains($content, 'AudioContext'));
    }

    public function test_uploaded_sound_is_saved_and_can_be_removed(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.settings.site'), $this->settings([
            'order_sound_file' => UploadedFile::fake()->create('bell.mp3', 10, 'audio/mpeg'),
        ]))->assertRedirect();
        $saved = OrderController::siteSettings()['order_sound_file'];
        $this->post(route('admin.settings.site'), $this->settings(['order_sound_remove' => 1]))->assertRedirect();

        $this->assertStringStartsWith('sounds/', $saved);
        $this->assertSame('', OrderController::siteSettings()['order_sound_file']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function settings(array $overrides = []): array
    {
        return array_merge([
            'min_order_amount' => 30000,
            'delivery_fee' => 0,
            'free_delivery_from' => 200000,
            'courier_fee' => 10000,
            'courier_km_rate' => 2500,
            'work_open' => '08:00',
            'work_close' => '00:00',
            'phone_primary' => '+998 55 152 10 10',
        ], $overrides);
    }
}
