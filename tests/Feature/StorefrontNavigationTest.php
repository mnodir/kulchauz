<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_keeps_hero_videos_unloaded_until_the_slide_is_shown(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-src="'.asset('assets/video/car.mp4').'?v=web3"', false);
        $response->assertSee(asset('assets/pexels-mateusz-feliksik-1896604-13428021.jpg').'?v=img2', false);
        $response->assertSee('preload="none"', false);
        $response->assertDontSee('preload="metadata"', false);
        $response->assertDontSee('autoplay', false);
    }

    public function test_catalog_page_links_back_to_the_homepage(): void
    {
        $response = $this->get('/mahsulotlar');

        $response->assertOk();
        $response->assertSee('href="#home"', false);
        $response->assertSee('id="catalog"', false);
        $response->assertSee('href="#promo"', false);
    }

    public function test_discount_cards_request_their_images_immediately(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('alt="${product.name}" loading="eager"', false);
        $response->assertSee('img.loading = "eager"', false);
    }

    public function test_discount_tab_stays_on_the_storefront_page(): void
    {
        $home = $this->get('/');

        $home->assertOk();
        $home->assertSee('href="#promo"', false);
        $home->assertSee('href="#catalog"', false);
        $home->assertSee('class="studio-menu" href="#catalog"', false);
        $home->assertDontSee('href="/#promo"', false);
        $home->assertDontSee('href="'.route('maxsulotlar').'"', false);
    }

    public function test_discounts_route_opens_the_promo_section_directly(): void
    {
        $response = $this->get('/chegirmalar');

        $response->assertRedirect('/#promo');
    }

    public function test_catalog_page_includes_quantity_decrease_control(): void
    {
        $response = $this->get('/mahsulotlar');

        $response->assertOk();
        $response->assertSee('data-step="-1"', false);
        $response->assertSee('Kamaytirish', false);
        $response->assertSee('window.cartControls = cartControls', false);
    }

    public function test_product_page_keeps_checkout_on_the_same_page(): void
    {
        $product = Product::query()->create([
            'name' => 'Banan tort',
            'price' => 130000,
            'is_active' => true,
        ]);

        $response = $this->get('/mahsulotlar/'.$product->id);

        $response->assertOk();
        $response->assertSee('id="checkoutBtn"', false);
        $response->assertSee('Buyurtmani rasmiylashtirish', false);
        $response->assertSee('id="orderModal"', false);
        $response->assertSee('assets/kulcha-product-checkout.js', false);
        $response->assertDontSee('class="checkout" href=', false);
        $response->assertSee('background:#4D2117', false);
    }
}
