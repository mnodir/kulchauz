<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_keeps_hero_videos_unloaded_until_the_slide_is_shown(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-src="'.asset('assets/video/car.mp4').'?v=web2"', false);
        $response->assertSee(asset('assets/pexels-mateusz-feliksik-1896604-13428021.jpg').'?v=img2', false);
        $response->assertSee('preload="none"', false);
        $response->assertDontSee('preload="metadata"', false);
        $response->assertDontSee('autoplay', false);
    }

    public function test_catalog_page_links_back_to_the_homepage(): void
    {
        $response = $this->get('/mahsulotlar');

        $response->assertOk();
        $response->assertSee('href="/"', false);
        $response->assertSee('rel="prefetch" href="/"', false);
    }
}
