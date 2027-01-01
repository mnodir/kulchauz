<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SiteBackup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use ZipArchive;

class SiteBackupTest extends TestCase
{
    use RefreshDatabase;

    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storage = sys_get_temp_dir().'/kulcha-backup-'.uniqid();
        File::ensureDirectoryExists($this->storage.'/app');
        File::ensureDirectoryExists($this->storage.'/framework/views');
        $this->app->useStoragePath($this->storage);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storage);

        parent::tearDown();
    }

    public function test_guest_is_redirected_to_login_when_creating_a_backup(): void
    {
        $this->post(route('admin.backups.store'))
            ->assertRedirect(route('login'));

        $this->assertSame([], app(SiteBackup::class)->all());
    }

    public function test_customer_cannot_create_or_download_a_backup(): void
    {
        $customer = User::factory()->create();
        $name = app(SiteBackup::class)->create();

        $this->actingAs($customer)->post(route('admin.backups.store'))
            ->assertRedirect(route('home'));
        $this->actingAs($customer)->get(route('admin.backups.download', $name))
            ->assertRedirect(route('home'));

        $this->assertCount(1, app(SiteBackup::class)->all());
    }

    public function test_courier_cannot_create_a_backup(): void
    {
        $courier = User::factory()->create(['is_courier' => true]);

        $this->actingAs($courier)->post(route('admin.backups.store'))
            ->assertRedirect(route('courier.dashboard'));

        $this->assertSame([], app(SiteBackup::class)->all());
    }

    public function test_admin_can_create_and_download_a_backup_with_the_database(): void
    {
        $this->travelTo('2027-01-01 08:15:00');
        $admin = User::factory()->create(['is_admin' => true]);
        File::put(storage_path('app/site_settings.json'), '{"site_name":"Kulcha"}');

        $this->actingAs($admin)->post(route('admin.backups.store'))
            ->assertRedirect(route('dashboard').'#settings')
            ->assertSessionHas('settings_success');

        $name = 'kulcha-backup-2027-01-01-081500.zip';
        $path = storage_path('app/backups/'.$name);
        $this->assertFileExists($path);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path));
        $this->assertNotFalse($zip->locateName('database.sqlite'));
        $this->assertNotFalse($zip->locateName('settings/site_settings.json'));
        $zip->close();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Zaxira nusxa')
            ->assertSee($name);

        $this->actingAs($admin)->get(route('admin.backups.download', $name))
            ->assertOk()
            ->assertDownload($name);
    }

    public function test_unknown_backup_name_is_not_found(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.backups.download', 'database.sqlite'))
            ->assertNotFound();
    }

    public function test_stale_backup_is_skipped_when_todays_copy_already_exists(): void
    {
        $this->travelTo('2027-01-01 08:15:00');
        $backup = app(SiteBackup::class);
        $first = $backup->createIfStale();

        $this->travelTo('2027-01-01 21:40:00');
        $second = $backup->createIfStale();

        $this->assertSame('kulcha-backup-2027-01-01-081500.zip', $first);
        $this->assertNull($second);
        $this->assertCount(1, $backup->all());
    }

    public function test_only_the_five_newest_backups_are_kept(): void
    {
        $backup = app(SiteBackup::class);
        $this->travelTo('2027-01-01 08:00:00');

        for ($minute = 0; $minute < 6; $minute++) {
            $this->travelTo('2027-01-01 08:0'.$minute.':00');
            $backup->create();
        }

        $names = array_column($backup->all(), 'name');
        $this->assertCount(5, $names);
        $this->assertNotContains('kulcha-backup-2027-01-01-080000.zip', $names);
        $this->assertContains('kulcha-backup-2027-01-01-080500.zip', $names);
    }
}
