<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoriesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_categories_page(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_open_the_categories_page(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->get(route('admin.categories.index'))
            ->assertRedirect(route('home'));
    }

    public function test_admin_can_open_the_categories_page_and_follow_the_catalog_link(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::query()->create([
            'name' => 'Tortlar',
            'name_ru' => 'Торты',
            'name_en' => 'Cakes',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Kategoriyalar')
            ->assertSee($category->name)
            ->assertSee('href="'.route('maxsulotlar').'"', false);

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee(route('admin.categories.index'), false);
    }
}
