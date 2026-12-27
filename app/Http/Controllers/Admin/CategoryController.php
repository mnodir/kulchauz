<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageOptimizer;
use App\Services\Translator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->latest()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_ru' => 'nullable|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = app(ImageOptimizer::class)->store($request->file('image'), 'categories', 800);
        }
        $validated['name_ru'] = trim((string) ($validated['name_ru'] ?? '')) ?: Translator::translate($validated['name'], 'ru');
        $validated['name_en'] = trim((string) ($validated['name_en'] ?? '')) ?: Translator::translate($validated['name'], 'en');

        Category::create($validated);
        Cache::forget('kulcha_home_catalog_v2');
        Cache::forget('kulcha_products_catalog_v2');
        Cache::forget('kulcha_all_products_lite_v2');

        return back()->with('success', 'Kategoriya qo‘shildi!');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_ru' => 'nullable|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $nameChanged = $category->name !== $validated['name'];
        $validated['name_ru'] = trim((string) ($validated['name_ru'] ?? ''))
            ?: (($nameChanged || ! $category->name_ru) ? Translator::translate($validated['name'], 'ru') : $category->name_ru);
        $validated['name_en'] = trim((string) ($validated['name_en'] ?? ''))
            ?: (($nameChanged || ! $category->name_en) ? Translator::translate($validated['name'], 'en') : $category->name_en);

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $validated['image'] = app(ImageOptimizer::class)->store($request->file('image'), 'categories', 800);
        }

        $category->update($validated);
        Cache::forget('kulcha_home_catalog_v2');
        Cache::forget('kulcha_products_catalog_v2');
        Cache::forget('kulcha_all_products_lite_v2');

        return back()->with('success', 'Kategoriya yangilandi!');
    }

    public function destroy(Category $category)
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        // Mahsulotlar o'chmaydi, faqat kategoriyasiz qoladi.
        $category->delete();
        Cache::forget('kulcha_home_catalog_v2');
        Cache::forget('kulcha_products_catalog_v2');
        Cache::forget('kulcha_all_products_lite_v2');

        return back()->with('success', 'Kategoriya o‘chirildi!');
    }
}
