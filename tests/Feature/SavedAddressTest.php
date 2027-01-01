<?php

namespace Tests\Feature;

use App\Models\SavedAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavedAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_save_an_address(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('addresses.store'), $this->payload())
            ->assertCreated()
            ->assertJsonPath('address.label', 'Uy')
            ->assertJsonPath('address.latitude', 40.14);

        $this->assertSame(1, $user->savedAddresses()->count());
    }

    public function test_saving_with_the_same_label_updates_the_address(): void
    {
        $user = User::factory()->create();
        $address = SavedAddress::factory()->for($user)->create(['label' => 'Uy']);

        $this->actingAs($user)->postJson(route('addresses.store'), $this->payload())
            ->assertOk()
            ->assertJsonPath('address.id', $address->id);

        $this->assertSame('Jizzax, 12-uy', $address->fresh()->address);
    }

    public function test_customer_cannot_save_more_than_the_limit(): void
    {
        $user = User::factory()->create();
        SavedAddress::factory()->for($user)->count(SavedAddress::LIMIT)->create(['label' => 'Boshqa']);

        $this->actingAs($user)->postJson(route('addresses.store'), $this->payload())->assertUnprocessable();

        $this->assertSame(SavedAddress::LIMIT, $user->savedAddresses()->count());
    }

    public function test_invalid_address_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->postJson(route('addresses.store'), [])
            ->assertJsonValidationErrors(['label', 'address', 'latitude', 'longitude']);
    }

    public function test_customer_can_delete_only_their_own_address(): void
    {
        $user = User::factory()->create();
        $own = SavedAddress::factory()->for($user)->create();
        $other = SavedAddress::factory()->create();

        $this->actingAs($user)->deleteJson(route('addresses.destroy', $other))->assertNotFound();
        $this->deleteJson(route('addresses.destroy', $own))->assertOk();

        $this->assertModelExists($other);
        $this->assertModelMissing($own);
    }

    public function test_guests_cannot_save_addresses(): void
    {
        $this->postJson(route('addresses.store'), $this->payload())->assertUnauthorized();
    }

    public function test_checkout_lists_saved_addresses(): void
    {
        $user = User::factory()->create();
        SavedAddress::factory()->for($user)->create(['label' => 'Ofisim']);

        $this->actingAs($user)->get('/mahsulotlar')->assertOk()->assertSee('Ofisim');
    }

    public function test_profile_map_and_catalog_receive_only_the_customers_saved_points(): void
    {
        $user = User::factory()->create();
        SavedAddress::factory()->for($user)->create([
            'label' => 'Uyim',
            'latitude' => 40.1374649,
            'longitude' => 67.8270149,
        ]);
        SavedAddress::factory()->create(['label' => 'Boshqa mijoz']);

        $profile = $this->actingAs($user)->get('/');
        $catalog = $this->get('/mahsulotlar');

        $profile->assertSeeInOrder(['id="addresses"', 'id="addrPickMap"', 'aria-controls="kmapModal"', 'id="kmapModal"'], false);
        foreach ([$profile, $catalog] as $page) {
            $page->assertOk()
                ->assertSee('Uyim')
                ->assertSee('40.1374649')
                ->assertSee('67.8270149')
                ->assertDontSee('Boshqa mijoz');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(): array
    {
        return ['label' => 'Uy', 'address' => 'Jizzax, 12-uy', 'latitude' => 40.14, 'longitude' => 67.83];
    }
}
