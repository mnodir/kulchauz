<?php

namespace App;

use App\Models\Product;
use App\Models\ProductSet;
use Illuminate\Support\Facades\Schema;

class ProductSetCatalog
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function published(): array
    {
        if (! Schema::hasTable('product_sets')) {
            return [];
        }

        self::ensureDefaults();

        return ProductSet::query()
            ->with(['items.product'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function (ProductSet $set): array {
                $contents = $set->items
                    ->map(function ($item): string {
                        $name = $item->product?->name ?: 'Mahsulot';

                        return $name.' × '.(int) $item->quantity;
                    })
                    ->filter()
                    ->values()
                    ->all();

                $image = $set->image
                    ? asset('storage/'.$set->image)
                    : '';

                return [
                    'id' => (int) $set->id,
                    'cart_id' => -1 * (int) $set->id,
                    'name' => $set->name,
                    'name_ru' => $set->name_ru ?: $set->name,
                    'name_en' => $set->name_en ?: $set->name,
                    'description' => $set->description ?: implode(', ', $contents),
                    'description_ru' => $set->description ?: implode(', ', $contents),
                    'description_en' => $set->description ?: implode(', ', $contents),
                    'price' => (float) $set->price,
                    'image' => $image,
                    'contents' => $contents,
                ];
            })
            ->values()
            ->all();
    }

    public static function ensureDefaults(): void
    {
        if (! Schema::hasTable('product_sets') || ProductSet::query()->exists()) {
            return;
        }

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->sortBy(function (Product $product): array {
                $category = mb_strtolower((string) ($product->category?->name ?? ''));
                $isDrink = str_contains($category, 'ichim') || str_contains($category, 'drink');

                return [$isDrink ? 1 : 0, (int) $product->id];
            })
            ->take(6)
            ->values();

        if ($products->count() < 2) {
            return;
        }

        self::createSet(
            'Kulcha to‘plami',
            'Набор кульчи',
            'Kulcha set',
            $products->slice(0, 2)->values()->all()
        );

        if ($products->count() >= 4) {
            self::createSet(
                'Mehmon to‘plami',
                'Гостевой набор',
                'Guest set',
                $products->slice(2, 2)->values()->all()
            );
        }
    }

    /**
     * @param  list<Product>  $products
     */
    private static function createSet(string $name, string $nameRu, string $nameEn, array $products): void
    {
        $price = 0;
        foreach ($products as $product) {
            $price += (float) $product->price;
        }

        $set = ProductSet::query()->create([
            'name' => $name,
            'name_ru' => $nameRu,
            'name_en' => $nameEn,
            'description' => collect($products)->map(fn (Product $product): string => $product->name.' × 1')->implode(', '),
            'price' => $price,
            'image' => $products[0]->image,
            'is_active' => true,
        ]);

        foreach ($products as $product) {
            $set->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }
    }
}
