<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileBottomNavSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_pages_do_not_start_a_cross_document_view_transition(): void
    {
        $user = User::factory()->create();
        $product = Product::query()->create([
            'name' => 'Banan tort',
            'price' => 130000,
            'is_active' => true,
        ]);

        foreach (['/', '/mahsulotlar', '/mahsulotlar/'.$product->id] as $path) {
            $response = $this->actingAs($user)->get($path);

            $response->assertOk();
            $response->assertDontSee('navigation: auto', false);
            $response->assertSee('kulcha-page-leave', false);
        }
    }

    public function test_bottom_nav_marks_the_current_tab_before_the_deferred_script_runs(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/mahsulotlar');

        $response->assertOk();
        $response->assertSee('a[data-nav-catalog]', false);
        $response->assertSee('/^\\d+$/.test(hash)', false);
    }

    public function test_catalog_path_keeps_home_sections_on_the_home_tab(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/mahsulotlar');

        $response->assertOk();
        $response->assertSee('page==="home"||page==="gallery"||page==="about"||page==="contact"', false);
        $response->assertSee('if (page === "contact" || page === "gallery" || page === "about") return "home";', false);
        $response->assertSee('hash === "home" || hash === "gallery" || hash === "about" || hash === "contact"', false);

        $script = file_get_contents(public_path('assets/kulcha-mob-nav.js'));

        $this->assertIsString($script);
        $this->assertStringContainsString('hash === "home" || hash === "gallery" || hash === "about" || hash === "contact"', $script);
    }

    public function test_page_switches_resync_the_scoop_with_the_active_tab(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee('window.kulchaSyncMobNav', false);
        $response->assertSee('syncMobNav()', false);

        $script = file_get_contents(public_path('assets/kulcha-mob-nav.js'));

        $this->assertIsString($script);
        $this->assertStringContainsString('window.kulchaSyncMobNav', $script);
        $this->assertStringContainsString('function reconcile(', $script);
        $this->assertStringContainsString('} finally {', $script);
    }

    public function test_cart_panel_keeps_the_bottom_navigation_available(): void
    {
        $css = file_get_contents(public_path('assets/kulcha-mob-nav.css'));

        $this->assertIsString($css);
        $this->assertStringNotContainsString('body:has(#cartPanel.open) .kulcha-scoop-nav', $css);
        $this->assertStringContainsString('body:has(#orderModal.open) .kulcha-scoop-nav', $css);
        $this->assertStringContainsString('z-index: 1900', $css);
    }
}
