<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileBottomNavTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_in_customer_sees_the_scoop_navigation_on_storefront_pages(): void
    {
        $user = User::factory()->create();
        $product = Product::query()->create([
            'name' => 'Kulcha',
            'price' => 5000,
            'is_active' => true,
        ]);

        $home = $this->actingAs($user)->get('/');
        $catalog = $this->actingAs($user)->get('/mahsulotlar');
        $productPage = $this->actingAs($user)->get('/mahsulotlar/'.$product->id);

        $home->assertOk();
        $catalog->assertOk();
        $productPage->assertOk();

        foreach ([$home, $catalog, $productPage] as $response) {
            $response->assertSee('kulcha-scoop-nav', false);
            $response->assertSee('mob-nav-frost', false);
            $response->assertSee('data-t="Asosiy"', false);
            $response->assertSee('Asosiy', false);
            $response->assertSee('Katalog', false);
            $response->assertSee('Savat', false);
            $response->assertSee('Chegirmalar', false);
            $response->assertSee('Profil', false);
            $response->assertSee('id="mobCartCount"', false);
            $response->assertSee('assets/kulcha-mob-nav.js', false);
        }

        $home->assertSee('href="#home"', false);
        $home->assertSee('href="#catalog"', false);
        $home->assertSee('href="#promo"', false);
        $home->assertSee('href="#profile"', false);
        $home->assertSee('id="catalog"', false);
        $catalog->assertSee('href="#catalog"', false);
        $catalog->assertSee('href="#promo"', false);
        $catalog->assertSee('href="#profile"', false);
        $productPage->assertSee('href="/mahsulotlar#profile"', false);

        foreach ([$home, $catalog, $productPage] as $response) {
            $html = $response->getContent();
            $cartAt = strpos($html, 'id="cartPanel"');
            $navAt = strpos($html, 'kulcha-scoop-nav');

            $this->assertNotFalse($cartAt);
            $this->assertNotFalse($navAt);
            $this->assertGreaterThan($cartAt, $navAt);
            $response->assertSee('assets/kulcha-mob-nav.css', false);
        }
    }

    public function test_guest_does_not_see_the_mobile_bottom_navigation(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('kulcha-scoop-nav', false);
    }
}
