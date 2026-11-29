<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PromoController extends Controller
{
    // Dashboard: tanlangan mahsulotlar va ularning chegirma narxini saqlash
    public function update(Request $request)
    {
        $ids = collect($request->input('product_ids', []))
            ->map(fn ($i) => (int) $i)
            ->all();

        $prices = $request->input('promo_price', []);

        // Avval barcha mahsulotlarning eski chegirmasini bekor qilamiz
        Product::query()->update([
            'is_promo' => false,
            'promo_price' => null,
        ]);

        $saved = 0;

        foreach (Product::whereIn('id', $ids)->get() as $product) {
            $new = (int) ($prices[$product->id] ?? 0);
            if ($new <= 0 && (float) $product->price > 0) {
                $new = (int) round((float) $product->price * 0.8);
            }

            if ($new > 0 && $new < (float) $product->price) {
                $product->update([
                    'is_promo' => true,
                    'promo_price' => $new,
                ]);

                $saved++;
            }
        }

        Cache::forget('kulcha_home_catalog_v2');
        Cache::forget('kulcha_products_catalog_v2');
        Cache::forget('kulcha_all_products_lite_v2');

        return redirect()
            ->to(route('dashboard') . '#promos')
            ->with('promo_success', $saved . ' ta mahsulot chegirmaga saqlandi');
    }

    // Bitta mahsulotni chegirmadan chiqarish
    // Mahsulotning o'zi o'chirilmaydi!
    public function destroy(Product $product)
    {
        $product->update([
            'is_promo' => false,
            'promo_price' => null,
        ]);

        Cache::forget('kulcha_home_catalog_v2');
        Cache::forget('kulcha_products_catalog_v2');
        Cache::forget('kulcha_all_products_lite_v2');

        return redirect()
            ->to(route('dashboard') . '#promos')
            ->with('promo_success', 'Mahsulot chegirmadan chiqarildi. Mahsulot katalogda saqlanib qoldi.');
    }

    // Welcome sahifasi: chegirmali mahsulotlar
    public static function promoProducts()
    {
        return Product::with('category')
            ->where('is_active', true)->where('is_promo', true)
            ->whereNotNull('promo_price')
            ->get()
            ->map(fn ($p) => [
                'id'             => $p->id,
                'name'           => $p->name,
                'name_ru'        => $p->name_ru ?: $p->name,
                'name_en'        => $p->name_en ?: $p->name,
                'description'    => $p->description,
                'description_ru' => $p->description_ru ?: $p->description,
                'description_en' => $p->description_en ?: $p->description,
                'price'          => (float) $p->price,
                'promo_price'    => (int) $p->promo_price,
                'image'          => $p->image
                    ? asset('storage/' . $p->image)
                    : 'images/pizza1.jpg',
                'category'       => $p->category->name ?? null,
                'category_ru'    => $p->category->name_ru ?? ($p->category->name ?? null),
                'category_en'    => $p->category->name_en ?? ($p->category->name ?? null),
            ])
            ->values();
    }
}
