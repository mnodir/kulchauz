<?php

use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourierSettlementController;
use App\Http\Controllers\Admin\KitchenController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoCodeController;
use App\Http\Controllers\AdminCourierController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CourierAuthController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\SavedAddressController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Product;
use App\ProductSetCatalog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

// ========================================
// BOSH SAHIFA
// ========================================

Route::get('/', function () {
    AdminProductController::autoResetDailyStopList();
    [$dbPromos, $dbProducts] = Cache::remember('kulcha_home_catalog_v2', 30, function () {
        $promos = collect(PromoController::promoProducts())->values()->all();
        $products = Product::with('category')
            ->where('is_active', true)
            ->inCatalogOrder()
            ->get()
            ->map(function ($product) {
                return [
                    'id' => (int) $product->id,
                    'cat' => (string) ($product->category_id ?? ''),
                    'name' => $product->name,
                    'name_ru' => $product->name_ru ?: $product->name,
                    'name_en' => $product->name_en ?: $product->name,
                    'description' => $product->description ?? '',
                    'description_ru' => $product->description_ru ?: ($product->description ?? ''),
                    'description_en' => $product->description_en ?: ($product->description ?? ''),
                    'price' => (float) $product->price,
                    'promo_price' => (int) ($product->promo_price ?? 0),
                    'is_promo' => (bool) $product->is_promo,
                    'image' => $product->image
                        ? asset('storage/'.$product->image)
                        : 'images/pizza1.jpg',
                    'category' => $product->category?->name ?? ($product->label ?: 'Mahsulot'),
                    'category_ru' => $product->category?->name_ru ?: ($product->category?->name ?? 'Товар'),
                    'category_en' => $product->category?->name_en ?: ($product->category?->name ?? 'Product'),
                ];
            })->values()->all();

        return [$promos, $products];
    });

    $dbSets = ProductSetCatalog::published();

    return view('welcome', compact('dbPromos', 'dbProducts', 'dbSets'));
})->name('home');

// Safari uchun HTTP 206 Partial Content (Range) bilan video uzatish
Route::get('/media/video/{filename}', function (string $filename) {
    $safeName = basename($filename);
    if (! preg_match('/^[a-zA-Z0-9._-]+\.(mp4|webm|mov)$/i', $safeName)) {
        abort(404);
    }

    $candidates = [
        public_path('assets/video/'.$safeName),
        storage_path('app/public/hero/'.$safeName),
        storage_path('app/public/'.$safeName),
    ];

    $path = null;
    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            $path = $candidate;
            break;
        }
    }

    if (! $path) {
        abort(404);
    }

    $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
        'webm' => 'video/webm',
        'mov' => 'video/quicktime',
        default => 'video/mp4',
    };

    return response()->file($path, [
        'Content-Type' => $mime,
        'Accept-Ranges' => 'bytes',
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->name('media.video');

// ========================================
// MAHSULOTLAR SAHIFASI
// ========================================

Route::get('/mahsulotlar', function () {
    AdminProductController::autoResetDailyStopList();
    [$products, $categories] = Cache::remember('kulcha_products_catalog_v2', 30, function () {
        $categoryRecords = Category::orderBy('name')->get();

        $cats = $categoryRecords->map(function ($category) {
            return [
                'id' => (string) $category->id,
                'name' => $category->name,
                'name_ru' => $category->name_ru ?: $category->name,
                'name_en' => $category->name_en ?: $category->name,
                'image' => $category->image
                    ? asset('storage/'.$category->image)
                    : '',
            ];
        })->values()->all();

        $defaultCategoryId = $categoryRecords->first()?->id;

        $prods = Product::with('category')
            ->where('is_active', true)
            ->inCatalogOrder()
            ->get()
            ->map(function ($product) use ($defaultCategoryId) {
                return [
                    'id' => (int) $product->id,
                    'cat' => (string) ($product->category_id ?? $defaultCategoryId ?? ''),
                    'name' => $product->name,
                    'name_ru' => $product->name_ru ?: $product->name,
                    'name_en' => $product->name_en ?: $product->name,
                    'description' => $product->description ?? '',
                    'description_ru' => $product->description_ru ?: ($product->description ?? ''),
                    'description_en' => $product->description_en ?: ($product->description ?? ''),
                    'price' => (float) $product->price,
                    'promo_price' => $product->promo_price,
                    'is_promo' => (bool) $product->is_promo,
                    'image' => $product->image
                        ? asset('storage/'.$product->image)
                        : '',
                    'label' => $product->label ?? '',
                ];
            })->values()->all();

        return [$prods, $cats];
    });

    $sets = ProductSetCatalog::published();

    return view('maxsulotlar', compact('products', 'categories', 'sets'));

})->name('maxsulotlar');

Route::get('/chegirmalar', function () {
    return redirect('/#promo');
})->name('chegirmalar');

Route::get('/mahsulotlar/{product}', function (Product $product) {
    $product->load('category');

    $productData = [
        'id' => (int) $product->id,
        'cat' => (string) ($product->category_id ?? ''),
        'cat_name' => $product->category?->name ?? 'Katalog',
        'cat_name_ru' => $product->category?->name_ru ?: ($product->category?->name ?? 'Каталог'),
        'cat_name_en' => $product->category?->name_en ?: ($product->category?->name ?? 'Catalog'),
        'name' => $product->name,
        'name_ru' => $product->name_ru ?: $product->name,
        'name_en' => $product->name_en ?: $product->name,
        'description' => $product->description ?? '',
        'description_ru' => $product->description_ru ?: ($product->description ?? ''),
        'description_en' => $product->description_en ?: ($product->description ?? ''),
        'price' => (float) $product->price,
        'promo_price' => $product->promo_price,
        'is_promo' => (bool) $product->is_promo,
        'image' => $product->image ? asset('storage/'.$product->image) : '',
        'label' => $product->label ?? '',
    ];

    $allProducts = Cache::remember('kulcha_all_products_lite_v2', 30, function () {
        return Product::where('is_active', true)->inCatalogOrder()->get()->map(function ($p) {
            return [
                'id' => (int) $p->id,
                'name' => $p->name,
                'name_ru' => $p->name_ru ?: $p->name,
                'name_en' => $p->name_en ?: $p->name,
                'price' => (float) $p->price,
                'promo_price' => (int) ($p->promo_price ?? 0),
                'is_promo' => (bool) $p->is_promo,
                'image' => $p->image ? asset('storage/'.$p->image) : '',
            ];
        })->values()->all();
    });

    return view('product-show', ['product' => $productData, 'allProducts' => $allProducts]);
})->name('product.show');

// ========================================
// BUYURTMALAR — MIJOZLAR
// ========================================

Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('orders.store');

Route::get('/buyurtma-holati', [OrderController::class, 'trackPage'])
    ->middleware('throttle:20,1')
    ->name('orders.track');

Route::get('/buyurtma-bot', [OrderController::class, 'redirectToTelegramBot'])
    ->middleware('throttle:20,1')
    ->name('orders.telegram');

Route::get('/api/orders/track', [OrderController::class, 'trackApi'])
    ->middleware('throttle:15,1')
    ->name('orders.track.api');

Route::post('/api/telegram/webhook', [OrderController::class, 'telegramWebhook'])
    ->middleware('throttle:60,1')
    ->name('telegram.webhook');

// ========================================
// ADMIN PANEL
// ========================================

Route::middleware(['auth', 'verified', 'admin'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // ========================================
    // FOYDALANUVCHILAR
    // ========================================

    Route::post('/users/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    // ========================================
    // ADMIN MARSHRUTLARI
    // ========================================

    Route::prefix('admin')->name('admin.')->group(function () {

        // MAHSULOTLAR
        Route::get('/products/create', [AdminProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [AdminProductController::class, 'store'])
            ->name('products.store');

        Route::put('/products/{product}', [AdminProductController::class, 'update'])
            ->name('products.update');

        Route::patch('/products/{product}/toggle-active', [AdminProductController::class, 'toggleActive'])
            ->name('products.toggle-active');
        Route::post('/products/restore-all', [AdminProductController::class, 'restoreAllActive'])
            ->name('products.restore-all');
        Route::post('/products/reorder', [AdminProductController::class, 'reorder'])
            ->name('products.reorder');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
            ->name('products.destroy');

        // CHEGIRMALAR
        Route::post('/promos', [PromoController::class, 'update'])
            ->name('promos.update');

        Route::delete('/promos/{product}', [PromoController::class, 'destroy'])
            ->name('promos.destroy');

        // PROMOKODLAR VA BONUS
        Route::post('/promo-codes', [PromoCodeController::class, 'store'])
            ->name('promo-codes.store');

        Route::patch('/promo-codes/{promoCode}/toggle', [PromoCodeController::class, 'toggle'])
            ->name('promo-codes.toggle');

        Route::delete('/promo-codes/{promoCode}', [PromoCodeController::class, 'destroy'])
            ->name('promo-codes.destroy');

        Route::post('/loyalty', [PromoCodeController::class, 'saveLoyalty'])
            ->name('loyalty.save');

        // OSHXONA
        Route::get('/kitchen', [KitchenController::class, 'index'])
            ->name('kitchen');

        Route::get('/kitchen/poll', [KitchenController::class, 'poll'])
            ->name('kitchen.poll');

        // BUYURTMALAR
        Route::get('/orders/poll', [OrderController::class, 'poll'])
            ->name('orders.poll');

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.status');

        Route::patch('/orders/{order}/delivery-fee', [OrderController::class, 'updateDeliveryFee'])
            ->name('orders.delivery-fee');

        Route::post('/orders/{order}/assign-courier', [OrderController::class, 'assignCourier'])
            ->name('orders.assign-courier');

        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
            ->name('orders.destroy');

        // SAYT VA TELEGRAM SOZLAMALARI
        Route::post('/settings/site', [OrderController::class, 'saveSiteSettings'])
            ->name('settings.site');

        Route::post('/media/save', [OrderController::class, 'saveMedia'])
            ->name('media.save');

        Route::post('/backups', [BackupController::class, 'store'])
            ->name('backups.store');
        Route::get('/backups/{backup}', [BackupController::class, 'download'])
            ->name('backups.download');

        Route::post('/settings/telegram', [OrderController::class, 'saveTelegramSettings'])
            ->name('settings.telegram');

        Route::post('/settings/telegram/test', [OrderController::class, 'testTelegramSettings'])
            ->name('settings.telegram.test');

        Route::post('/settings/telegram/detect', [OrderController::class, 'detectTelegramChatId'])
            ->name('settings.telegram.detect');

        Route::post('/settings/telegram/sync', [OrderController::class, 'syncTelegramUpdates'])
            ->name('settings.telegram.sync');

        Route::post('/settings/telegram/webhook', [OrderController::class, 'registerTelegramWebhook'])
            ->name('settings.telegram.webhook');

        // KURYERLAR
        Route::post('/couriers', [AdminCourierController::class, 'store'])
            ->name('couriers.store');

        Route::post('/couriers/{courier}/settle', [CourierSettlementController::class, 'store'])
            ->name('couriers.settle');

        Route::delete('/couriers/{courier}', [AdminCourierController::class, 'destroy'])
            ->name('couriers.destroy');

        // KATEGORIYALAR
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

    });

});

// ========================================
// KURYER LOGIN
// ========================================

Route::get('/courier/login', [CourierAuthController::class, 'create'])
    ->name('courier.login');

Route::post('/courier/login', [CourierAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('courier.login.submit');

// ========================================
// KURYER KABINETI
// ========================================

Route::middleware('courier')
    ->prefix('courier')
    ->name('courier.')
    ->group(function () {

        // Kuryer kabineti
        Route::get('/dashboard', [CourierController::class, 'index'])
            ->name('dashboard');

        // Kuryer real-vaqt tekshiruvi
        Route::get('/poll', [CourierController::class, 'poll'])
            ->name('poll');

        // Buyurtma holatini yangilash
        Route::post('/orders/{order}/status', [CourierController::class, 'updateStatus'])
            ->name('orders.status');

        Route::post('/location', [CourierController::class, 'updateLocation'])
            ->middleware('throttle:30,1')
            ->name('location');

        // Kuryer tizimdan chiqishi
        Route::post('/logout', [CourierAuthController::class, 'destroy'])
            ->name('logout');

    });

// ========================================
// PROFIL
// ========================================

Route::middleware('auth')->group(function () {

    Route::post('/api/promo-code', [CustomerOrderController::class, 'checkPromo'])
        ->middleware('throttle:10,1,promo-code')
        ->name('orders.promo');

    Route::post('/api/addresses', [SavedAddressController::class, 'store'])
        ->middleware('throttle:20,1,saved-address')
        ->name('addresses.store');

    Route::delete('/api/addresses/{savedAddress}', [SavedAddressController::class, 'destroy'])
        ->name('addresses.destroy');

    Route::get('/api/my-orders', [CustomerOrderController::class, 'index'])
        ->name('orders.mine');

    Route::post('/api/my-orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])
        ->name('orders.cancel');

    Route::post('/api/my-orders/{order}/review', [CustomerOrderController::class, 'review'])
        ->name('orders.review');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// ========================================
// AUTHENTICATION ROUTES
// ========================================

require __DIR__.'/auth.php';
