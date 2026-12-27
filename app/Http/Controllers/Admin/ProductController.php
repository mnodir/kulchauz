<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageOptimizer;
use App\Services\Translator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_ru' => 'nullable|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');
        $this->normalizeProductImage(Storage::disk('public')->path($imagePath));
        $imagePath = app(ImageOptimizer::class)->optimize($imagePath, 800);
        $desc = (string) ($validated['description'] ?? '');

        $product = new Product;

        $product->name = $validated['name'];
        $product->name_ru = trim((string) ($validated['name_ru'] ?? '')) ?: Translator::translate($validated['name'], 'ru');
        $product->name_en = trim((string) ($validated['name_en'] ?? '')) ?: Translator::translate($validated['name'], 'en');
        $product->category_id = $validated['category_id'];
        $product->description = $desc;
        $product->description_ru = trim((string) ($validated['description_ru'] ?? '')) ?: Translator::translate($desc, 'ru');
        $product->description_en = trim((string) ($validated['description_en'] ?? '')) ?: Translator::translate($desc, 'en');
        $product->price = $validated['price'];
        $product->image = $imagePath;

        $product->save();
        self::clearCatalogCache();

        return redirect()
            ->to(route('dashboard').'#add-product')
            ->with('success', 'Mahsulot muvaffaqiyatli qo‘shildi!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validateWithBag('productEdit', [
            'name' => 'required|string|max:255',
            'name_ru' => 'nullable|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'description_ru' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $desc = (string) ($validated['description'] ?? '');
        $nameChanged = $product->name !== $validated['name'];
        $descChanged = (string) $product->description !== $desc;

        $product->name = $validated['name'];
        $product->name_ru = trim((string) ($validated['name_ru'] ?? ''))
            ?: (($nameChanged || ! $product->name_ru) ? Translator::translate($validated['name'], 'ru') : $product->name_ru);
        $product->name_en = trim((string) ($validated['name_en'] ?? ''))
            ?: (($nameChanged || ! $product->name_en) ? Translator::translate($validated['name'], 'en') : $product->name_en);

        $product->category_id = $validated['category_id'];
        $product->description = $desc;
        $product->description_ru = trim((string) ($validated['description_ru'] ?? ''))
            ?: (($descChanged || ! $product->description_ru) ? Translator::translate($desc, 'ru') : $product->description_ru);
        $product->description_en = trim((string) ($validated['description_en'] ?? ''))
            ?: (($descChanged || ! $product->description_en) ? Translator::translate($desc, 'en') : $product->description_en);

        $product->price = $validated['price'];

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $newImagePath = $request->file('image')->store('products', 'public');
            $this->normalizeProductImage(Storage::disk('public')->path($newImagePath));
            $product->image = app(ImageOptimizer::class)->optimize($newImagePath, 800);
        }

        if ($product->is_promo && (float) $product->promo_price >= (float) $product->price) {
            $product->is_promo = false;
            $product->promo_price = null;
        }

        $product->save();
        self::clearCatalogCache();

        return redirect()
            ->to(route('dashboard').'#products')
            ->with('product_success', 'Mahsulot yangilandi.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:1000'],
            'ids.*' => ['integer', 'distinct', 'exists:products,id'],
        ]);

        DB::transaction(function () use ($data): void {
            foreach (array_values($data['ids']) as $index => $id) {
                Product::query()->whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });
        self::clearCatalogCache();

        return response()->json(['ok' => true]);
    }

    public function toggleActive(Product $product, Request $request)
    {
        $product->is_active = ! (bool) ($product->is_active ?? true);
        $product->save();
        self::clearCatalogCache();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'is_active' => (bool) $product->is_active,
                'message' => $product->is_active ? 'Mahsulot menyuga qaytarildi.' : 'Mahsulot vaqtincha yashirildi (Stop-list).',
            ]);
        }

        return redirect()
            ->to(route('dashboard').'#products')
            ->with('product_success', $product->is_active ? 'Mahsulot menyuga qaytarildi.' : 'Mahsulot vaqtincha yashirildi.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        self::clearCatalogCache();

        return redirect()
            ->to(route('dashboard').'#products')
            ->with('product_success', 'Mahsulot o‘chirildi.');
    }

    public function restoreAllActive(Request $request)
    {
        Product::where('is_active', false)->update(['is_active' => true]);
        self::clearCatalogCache();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->to(route('dashboard').'#products')
            ->with('product_success', 'Barcha yashirilgan mahsulotlar menyuga qaytarildi!');
    }

    /** Har kuni ertalab 07:00 dan keyin stop-listdagi mahsulotlarni avtomatik qayta yoqish. */
    public static function autoResetDailyStopList(): void
    {
        try {
            $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Tashkent'));
            if ((int) $now->format('G') < 7) {
                return;
            }
            $today = $now->format('Y-m-d');
            $marker = storage_path('app/stoplist_reset_date.txt');
            if (is_file($marker) && trim((string) @file_get_contents($marker)) === $today) {
                return;
            }
            $updated = Product::where('is_active', false)->update(['is_active' => true]);
            @file_put_contents($marker, $today);
            if ($updated > 0) {
                self::clearCatalogCache();
            }
        } catch (\Throwable $e) {
            // xavfsiz e'tiborsiz qoldirish
        }
    }

    public static function clearCatalogCache(): void
    {
        Cache::forget('kulcha_home_catalog_v2');
        Cache::forget('kulcha_products_catalog_v2');
        Cache::forget('kulcha_all_products_lite_v2');
    }

    private function normalizeProductImage(string $fullPath): void
    {
        if (! is_file($fullPath) || ! function_exists('imagecreatefromstring')) {
            return;
        }

        $raw = @file_get_contents($fullPath);
        if ($raw === false) {
            return;
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w <= 0 || $h <= 0) {
            imagedestroy($src);

            return;
        }

        // Check whether all 4 outer corners are white or transparent (product cutouts)
        $isCutout = true;
        $corners = [[2, 2], [max(0, $w - 3), 2], [2, max(0, $h - 3)], [max(0, $w - 3), max(0, $h - 3)]];
        foreach ($corners as [$cx, $cy]) {
            $rgba = imagecolorat($src, $cx, $cy);
            $a = ($rgba >> 24) & 0x7F;
            $r = ($rgba >> 16) & 0xFF;
            $g = ($rgba >> 8) & 0xFF;
            $b = $rgba & 0xFF;
            if ($a < 115 && ($r < 244 || $g < 244 || $b < 244)) {
                $isCutout = false;
                break;
            }
        }

        // Full-bleed photos (e.g. cakes, bakery shots): center-crop automatically to 800x800
        if (! $isCutout) {
            $side = min($w, $h);
            $srcX = (int) floor(($w - $side) / 2);
            $srcY = (int) floor(($h - $side) / 2);
            $size = 800;
            $dst = imagecreatetruecolor($size, $size);
            imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $side, $side);

            $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            if ($ext === 'png') {
                imagepng($dst, $fullPath, 6);
            } elseif ($ext === 'webp' && function_exists('imagewebp')) {
                imagewebp($dst, $fullPath, 90);
            } else {
                imagejpeg($dst, $fullPath, 90);
            }

            imagedestroy($src);
            imagedestroy($dst);

            return;
        }

        $minX = $w;
        $minY = $h;
        $maxX = -1;
        $maxY = -1;
        $stepX = max(1, (int) floor($w / 400));
        $stepY = max(1, (int) floor($h / 400));

        for ($y = 0; $y < $h; $y += $stepY) {
            for ($x = 0; $x < $w; $x += $stepX) {
                $rgba = imagecolorat($src, $x, $y);
                $a = ($rgba >> 24) & 0x7F;
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;
                if ($a < 115 && ($r < 244 || $g < 244 || $b < 244)) {
                    if ($x < $minX) {
                        $minX = $x;
                    }
                    if ($x > $maxX) {
                        $maxX = $x;
                    }
                    if ($y < $minY) {
                        $minY = $y;
                    }
                    if ($y > $maxY) {
                        $maxY = $y;
                    }
                }
            }
        }

        if ($maxX < $minX || $maxY < $minY) {
            $minX = 0;
            $minY = 0;
            $maxX = $w - 1;
            $maxY = $h - 1;
        } else {
            $minX = max(0, $minX - $stepX);
            $minY = max(0, $minY - $stepY);
            $maxX = min($w - 1, $maxX + $stepX);
            $maxY = min($h - 1, $maxY + $stepY);
        }

        $cropW = $maxX - $minX + 1;
        $cropH = $maxY - $minY + 1;

        // If the trimmed content itself is a rectangular photo (3+ inner corners non-white),
        // center-crop it cleanly to 800x800 without adding white sidebars.
        $inset = max(4, (int) floor(min($cropW, $cropH) * 0.03));
        $innerCorners = [
            [min($w - 1, $minX + $inset), min($h - 1, $minY + $inset)],
            [max(0, $maxX - $inset), min($h - 1, $minY + $inset)],
            [min($w - 1, $minX + $inset), max(0, $maxY - $inset)],
            [max(0, $maxX - $inset), max(0, $maxY - $inset)],
        ];
        $innerNonWhite = 0;
        foreach ($innerCorners as [$cx, $cy]) {
            $rgba = imagecolorat($src, $cx, $cy);
            $a = ($rgba >> 24) & 0x7F;
            $r = ($rgba >> 16) & 0xFF;
            $g = ($rgba >> 8) & 0xFF;
            $b = $rgba & 0xFF;
            if ($a < 115 && ($r < 240 || $g < 240 || $b < 240)) {
                $innerNonWhite++;
            }
        }

        $size = 800;
        $dst = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        if ($innerNonWhite >= 3) {
            $side = min($cropW, $cropH);
            $srcX = $minX + (int) floor(($cropW - $side) / 2);
            $srcY = $minY + (int) floor(($cropH - $side) / 2);
            imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $side, $side);
        } else {
            $pad = 64;
            $maxBox = $size - $pad * 2;
            $scale = min($maxBox / $cropW, $maxBox / $cropH);
            $drawW = max(1, (int) round($cropW * $scale));
            $drawH = max(1, (int) round($cropH * $scale));
            $drawX = (int) round(($size - $drawW) / 2);
            $drawY = (int) round(($size - $drawH) / 2);
            imagecopyresampled($dst, $src, $drawX, $drawY, $minX, $minY, $drawW, $drawH, $cropW, $cropH);
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            imagepng($dst, $fullPath, 6);
        } elseif ($ext === 'webp' && function_exists('imagewebp')) {
            imagewebp($dst, $fullPath, 90);
        } else {
            imagejpeg($dst, $fullPath, 90);
        }

        imagedestroy($src);
        imagedestroy($dst);
    }
}
