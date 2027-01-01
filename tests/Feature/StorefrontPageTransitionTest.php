<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontPageTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_and_homepage_share_a_smooth_page_transition(): void
    {
        $home = $this->get('/');
        $catalog = $this->get('/mahsulotlar');

        $home->assertOk();
        $catalog->assertOk();
        $home->assertSee('kulcha-page-leave', false);
        $home->assertDontSee('navigation: auto', false);
        $catalog->assertSee('kulcha-page-leave', false);
        $catalog->assertDontSee('navigation: auto', false);
        $catalog->assertSee('href="#home"', false);
    }

    public function test_product_page_uses_the_same_page_transition(): void
    {
        $product = Product::query()->create([
            'name' => 'Kulcha',
            'price' => 5000,
            'is_active' => true,
        ]);

        $response = $this->get('/mahsulotlar/'.$product->id);

        $response->assertOk();
        $response->assertSee('kulcha-page-leave', false);
        $response->assertDontSee('navigation: auto', false);
        $response->assertSee('href="/"', false);
    }
}
