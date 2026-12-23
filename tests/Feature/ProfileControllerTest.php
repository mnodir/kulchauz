<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_title_is_kulchauz(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<title>kulchauz</title>', false);
    }

    public function test_customer_profile_offers_photo_upload(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee('id="profilePhotoInput"', false);
        $response->assertSee('name="profile_photo"', false);
        $response->assertSee('Rasm qo‘yish', false);
    }

    public function test_guest_cannot_update_profile(): void
    {
        $response = $this->patch('/profile', [
            'name' => 'Mehmon',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_customer_can_save_a_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Navruz',
            'is_admin' => false,
            'profile_photo' => null,
        ]);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/profile', [
                '_method' => 'PATCH',
                'name' => 'Navruz',
                'phone' => '+998 90 111 22 33',
                'profile_photo' => UploadedFile::fake()->image('avatar.jpg'),
            ]);

        $user->refresh();

        $response->assertOk();
        $response->assertJsonPath('user.name', 'Navruz');
        $response->assertJsonPath('user.profile_photo_url', Storage::disk('public')->url($user->profile_photo));
        $this->assertNotNull($user->profile_photo);
        Storage::disk('public')->assertExists($user->profile_photo);
    }

    public function test_replacing_a_profile_photo_removes_the_previous_file(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Navruz',
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/profile', [
                '_method' => 'PATCH',
                'name' => 'Navruz',
                'profile_photo' => UploadedFile::fake()->image('first.jpg'),
            ])
            ->assertOk();

        $previousPhoto = $user->refresh()->profile_photo;

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/profile', [
                '_method' => 'PATCH',
                'name' => 'Navruz',
                'profile_photo' => UploadedFile::fake()->image('second.jpg'),
            ]);

        $user->refresh();

        $response->assertOk();
        $this->assertNotSame($previousPhoto, $user->profile_photo);
        Storage::disk('public')->assertMissing($previousPhoto);
        Storage::disk('public')->assertExists($user->profile_photo);
    }

    public function test_profile_photo_must_be_an_image(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Navruz',
            'is_admin' => false,
            'profile_photo' => null,
        ]);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/profile', [
                '_method' => 'PATCH',
                'name' => 'Navruz',
                'profile_photo' => UploadedFile::fake()->create('notes.txt', 20, 'text/plain'),
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['profile_photo']);
        $response->assertJsonPath('errors.profile_photo.0', 'Profil rasmi rasm fayli bo‘lishi kerak.');
        $this->assertNull($user->refresh()->profile_photo);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
