<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reordering_changes_the_catalog_order(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $first = $this->makeProduct('Birinchi');
        $second = $this->makeProduct('Ikkinchi');
        $this->get('/mahsulotlar')->assertOk();

        $this->actingAs($admin)->postJson(route('admin.products.reorder'), ['ids' => [$first->id, $second->id]])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->get('/mahsulotlar')->assertViewHas('dbProducts', fn ($products): bool => collect($products)->pluck('id')->all() === [$first->id, $second->id]);
    }

    public function test_reordering_rejects_unknown_products(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->postJson(route('admin.products.reorder'), ['ids' => [999]])
            ->assertJsonValidationErrors('ids.0');
    }

    public function test_customers_cannot_reorder_products(): void
    {
        $product = $this->makeProduct('Birinchi');

        $this->actingAs(User::factory()->create())->postJson(route('admin.products.reorder'), ['ids' => [$product->id]]);

        $this->assertSame(0, (int) $product->fresh()->sort_order);
    }

    private function makeProduct(string $name): Product
    {
        return Product::query()->create(['name' => $name, 'price' => 5000, 'is_active' => true]);
    }
}
