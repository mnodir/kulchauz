<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSet;
use App\Models\User;
use App\Services\AdminInsights;
use App\Services\HeroVideoOptimizer;
use App\Services\ImageOptimizer;
use App\Services\OrderDiscounts;
use App\Services\PhonePasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /** Mijozdan buyurtma qabul qilish. */
    public function store(Request $request, OrderDiscounts $discounts)
    {
        // Botlarga qarshi yashirin honeypot himoyasi
        if (trim((string) $request->input('website', '')) !== '') {
            return response()->json([
                'success' => false,
                'message' => 'So‘rov rad etildi.',
            ], 422);
        }
        if (! auth()->check()) {
            return response()->json([
                'success' => false,
                'auth_required' => true,
                'register_url' => route('register', ['checkout' => 1]),
                'message' => 'Buyurtma berish uchun avval ro‘yxatdan o‘ting yoki hisobingizga kiring.',
            ], 401);
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'note' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'delivery_type' => ['required', 'in:delivery,pickup'],
            'pickup_branch' => ['nullable', 'in:oratepalik,orom_bozor'],
            'payment_method' => ['required', 'in:cash,card,payme,click'],
            'promo_code' => ['nullable', 'string', 'max:32'],
            'use_bonus' => ['nullable', 'boolean'],
            'scheduled_at' => ['nullable', 'date_format:Y-m-d H:i', 'after:now', 'before:'.now()->addDays(60)->toDateString()],
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.product_id' => ['nullable', 'integer'],
            'items.*.set_id' => ['nullable', 'integer'],
        ], [
            'scheduled_at.after' => 'Oldindan buyurtma uchun kelajakdagi vaqtni tanlang.',
            'scheduled_at.before' => 'Oldindan buyurtmani 60 kun ichidagi sanaga berish mumkin.',
            'scheduled_at.date_format' => 'Oldindan buyurtma sanasi yoki vaqti noto‘g‘ri.',
        ]);

        if ($data['delivery_type'] === 'delivery' && empty($data['address'])) {
            return response()->json([
                'success' => false,
                'message' => 'Manzilni kiriting.',
            ], 422);
        }

        if ($data['delivery_type'] === 'pickup') {
            $data['latitude'] = null;
            $data['longitude'] = null;
            $branch = collect(self::branches())->firstWhere('key', $data['pickup_branch'] ?? '');
            if (! $branch) {
                return response()->json([
                    'success' => false,
                    'message' => 'Olib ketish uchun filialni tanlang.',
                ], 422);
            }
            $data['address'] = $branch['name'];
            $data['branch_name'] = $branch['name'];
        }

        $siteCfg = self::siteSettings();
        $preSubtotal = 0;
        foreach ($data['items'] as $item) {
            $price = (float) $item['price'];
            $setId = isset($item['set_id']) ? (int) $item['set_id'] : 0;
            if ($setId > 0) {
                $set = ProductSet::query()->where('is_active', true)->find($setId);
                if (! $set) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tanlangan to‘plam topilmadi.',
                    ], 422);
                }
                $price = (float) $set->price;
            }
            $preSubtotal += $price * ((int) $item['quantity']);
        }
        // 20 soniyalik dublikat buyurtma himoyasi (bir xil telefon va summadan qayta tushmasligi uchun)
        $recentDuplicate = Order::where('customer_phone', $data['customer_phone'])
            ->where('subtotal', $preSubtotal)
            ->where('created_at', '>=', now()->subSeconds(20))
            ->exists();
        if ($recentDuplicate) {
            return response()->json([
                'success' => false,
                'message' => 'Buyurtmangiz allaqachon qabul qilingan. Iltimos, biroz kuting.',
            ], 429);
        }

        if ($siteCfg['min_order_amount'] > 0 && $preSubtotal < $siteCfg['min_order_amount']) {
            return response()->json([
                'success' => false,
                'message' => 'Minimal buyurtma summasi '.number_format($siteCfg['min_order_amount'], 0, '.', ' ')." so'm.",
            ], 422);
        }

        $order = DB::transaction(function () use ($data, $siteCfg, $discounts) {
            $subtotal = 0;
            $items = [];

            foreach ($data['items'] as $item) {
                $quantity = (int) $item['quantity'];
                $setId = isset($item['set_id']) ? (int) $item['set_id'] : 0;
                $productId = isset($item['product_id']) ? (int) $item['product_id'] : null;
                $name = (string) $item['name'];
                $price = (float) $item['price'];

                if ($setId > 0) {
                    $set = ProductSet::query()->where('is_active', true)->find($setId);
                    if (! $set) {
                        throw ValidationException::withMessages([
                            'items' => 'Tanlangan to‘plam topilmadi.',
                        ]);
                    }
                    $name = $set->name;
                    $price = (float) $set->price;
                    $productId = null;
                } elseif ($productId) {
                    $product = Product::query()->find($productId);
                    if ($product) {
                        $name = $product->name;
                    } else {
                        $productId = null;
                    }
                }

                $lineTotal = $price * $quantity;
                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $productId ?: null,
                    'product_set_id' => $setId > 0 ? $setId : null,
                    'product_name' => $name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $lineTotal,
                ];
            }

            $deliveryFee = ($data['delivery_type'] === 'delivery' && $subtotal < $siteCfg['free_delivery_from'])
                ? $siteCfg['delivery_fee']
                : 0;

            do {
                $orderNumber = (string) random_int(10000, 99999);
            } while (Order::where('order_number', $orderNumber)->exists());

            $routeInfo = null;
            if (
                $data['delivery_type'] === 'delivery'
                && isset($data['latitude'], $data['longitude'])
                && is_numeric($data['latitude'])
                && is_numeric($data['longitude'])
            ) {
                $routeInfo = self::calculateDeliveryRoute(
                    (float) $data['latitude'],
                    (float) $data['longitude'],
                    $siteCfg
                );
            }

            $customer = User::query()->lockForUpdate()->findOrFail(auth()->id());
            $discount = $discounts->calculate(
                $customer,
                $subtotal,
                $data['promo_code'] ?? null,
                (bool) ($data['use_bonus'] ?? false)
            );

            $order = Order::create($discount + [
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'address' => $data['address'] ?? null,
                'note' => $data['note'] ?? null,
                'scheduled_at' => isset($data['scheduled_at']) ? Carbon::createFromFormat('Y-m-d H:i', $data['scheduled_at'])->startOfMinute() : null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'branch_name' => $data['branch_name'] ?? ($routeInfo['branch_name'] ?? null),
                'pickup_branch' => $data['pickup_branch'] ?? null,
                'distance_km' => $routeInfo['distance_km'] ?? null,
                'courier_pay' => $routeInfo['courier_pay'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal - $discount['promo_discount'] - $discount['bonus_used'] + $deliveryFee,
                'delivery_type' => $data['delivery_type'],
                'payment_method' => $data['payment_method'],
                'status' => 'new',
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        $order->load('items');
        $this->notifyTelegramNewOrder($order);
        $this->notifyCustomerOrderPlaced($order);

        return response()->json([
            'success' => true,
            'message' => 'Buyurtma qabul qilindi!',
            'order_number' => $order->order_number,
            'track_url' => route('orders.track', ['code' => $order->order_number]),
            'total' => (float) $order->total,
            'discount' => $order->discountTotal(),
            'bonus_balance' => $discounts->bonusBalance($request->user()),
        ]);
    }

    /** Admin buyurtmaga kuryer biriktiradi. */
    public function assignCourier(Request $request, Order $order)
    {
        $data = $request->validate([
            'courier_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $courier = User::query()
            ->whereKey($data['courier_id'])
            ->where('is_courier', true)
            ->first();

        if (! $courier) {
            return back()->withErrors([
                'courier_id' => 'Tanlangan foydalanuvchi kuryer emas.',
            ])->withInput();
        }

        if ($order->delivery_type !== 'delivery') {
            return back()->withErrors([
                'courier_id' => 'Olib ketish buyurtmasiga kuryer biriktirib bo‘lmaydi.',
            ])->withInput();
        }

        if ($order->status === 'completed' || $order->status === 'cancelled') {
            return back()->withErrors([
                'courier_id' => 'Yakunlangan yoki bekor qilingan buyurtmaga kuryer biriktirib bo‘lmaydi.',
            ]);
        }

        $order->update([
            'courier_id' => $courier->id,
            'status' => 'processing',
        ]);

        self::notifyCustomerTelegramStatus($order);
        self::notifyCourierTelegram($order, 'assigned');

        return back()->with('success', 'Kuryer buyurtmaga muvaffaqiyatli biriktirildi.');
    }

    /** Admin buyurtma holatini o‘zgartiradi. */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,processing,ready,on_the_way,completed,cancelled'],
        ]);

        $prevStatus = $order->status;
        if ($prevStatus !== 'new' && $data['status'] === 'new') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Qabul qilingan buyurtmani qayta "Yangi" holatiga qaytarib bo‘lmaydi.',
                ], 422);
            }

            return redirect()
                ->to(route('dashboard').'#orders')
                ->with('error', 'Qabul qilingan buyurtmani qayta "Yangi" holatiga qaytarib bo‘lmaydi.');
        }

        $order->update(['status' => $data['status']]);
        if ($data['status'] === 'ready') {
            if ($prevStatus !== 'ready') {
                self::notifyCourierTelegram($order, 'ready');
            }
        } else {
            self::notifyCustomerTelegramStatus($order);
        }
        if ($data['status'] === 'cancelled' && $prevStatus !== 'cancelled') {
            $this->notifyTelegramOrderAlert($order, 'cancelled');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => $order->status,
            ]);
        }

        return redirect()
            ->to(route('dashboard').'#orders')
            ->with('success', 'Buyurtma holati yangilandi.');
    }

    /** Admin alohida buyurtma uchun yetkazib berish narxini qo'lda o'zgartiradi. */
    public function updateDeliveryFee(Request $request, Order $order)
    {
        $data = $request->validate([
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:10000000'],
        ]);

        $fee = (float) $data['delivery_fee'];
        $order->update([
            'delivery_fee' => $fee,
            'total' => (float) $order->subtotal - $order->discountTotal() + $fee,
        ]);

        $telegramSent = self::notifyCustomerTelegramDeliveryFee($order);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'delivery_fee' => (float) $order->delivery_fee,
                'total' => (float) $order->total,
                'telegram_sent' => $telegramSent,
            ]);
        }

        return redirect()
            ->to(route('dashboard').'#orders')
            ->with('success', 'Yetkazib berish narxi yangilandi.');
    }

    /** Yangi buyurtmalarni fon rejimida tekshirish (lokalda Telegram botga ham avtomatik javob beradi). */
    public function poll(Request $request, AdminInsights $insights)
    {
        if (! str_starts_with((string) config('app.url'), 'https://')) {
            $stampPath = storage_path('app/telegram_last_poll.txt');
            $last = is_file($stampPath) ? (int) @file_get_contents($stampPath) : 0;
            if (time() - $last >= 4) {
                @file_put_contents($stampPath, (string) time());
                try {
                    $this->processPendingTelegramUpdates();
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        $todayStart = now()->startOfDay();
        $branch = $insights->selectedBranch($request);
        $stats = $insights->scopeToBranch(Order::query(), $branch)
            ->selectRaw('COUNT(*) as total_count, COALESCE(MAX(id), 0) as latest_id')
            ->selectRaw("SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_count")
            ->selectRaw('SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as today_count', [$todayStart])
            ->selectRaw("SUM(CASE WHEN created_at >= ? AND status != 'cancelled' THEN total ELSE 0 END) as today_revenue", [$todayStart])
            ->first();

        $recentOrders = $insights->scopeToBranch(Order::with('courier:id,name'), $branch)
            ->latest('id')
            ->limit(200)
            ->get(['id', 'status', 'courier_id']);

        return response()->json([
            'count' => (int) ($stats->total_count ?? 0),
            'latest_id' => (int) ($stats->latest_id ?? 0),
            'new_count' => (int) ($stats->new_count ?? 0),
            'today_count' => (int) ($stats->today_count ?? 0),
            'today_revenue' => (float) ($stats->today_revenue ?? 0),
            'statuses' => $recentOrders->pluck('status', 'id'),
            'couriers' => $recentOrders->mapWithKeys(fn ($o) => [$o->id => $o->courier?->name ?? '']),
        ]);
    }

    /** Admin buyurtmani faqat egasining PIN-kodi bilan o‘chiradi. */
    public function destroy(Request $request, Order $order)
    {
        $siteCfg = self::siteSettings();
        $requiredPin = $siteCfg['delete_pin'] ?? '1234';
        $givenPin = trim((string) $request->input('pin', ''));

        if ($requiredPin !== '' && ! hash_equals($requiredPin, $givenPin)) {
            return redirect()
                ->to(route('dashboard').'#orders')
                ->with('error', 'PIN-kod noto‘g‘ri! Buyurtmani faqat egasi o‘chira oladi.');
        }

        $order->load('items');
        $this->notifyTelegramOrderAlert($order, 'deleted');

        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->delete();
        });

        return redirect()
            ->to(route('dashboard').'#orders')
            ->with('success', 'Buyurtma muvaffaqiyatli o‘chirildi.');
    }

    public static function publicAppBase(): string
    {
        $configured = rtrim((string) config('app.url'), '/');
        if (str_starts_with($configured, 'https://') && ! str_contains($configured, 'localhost')) {
            return $configured;
        }

        return 'https://kulchauz.up.railway.app';
    }

    public static function trackingMiniAppUrl(?string $code = null): string
    {
        $url = self::publicAppBase().'/buyurtma-holati';
        $code = strtoupper(trim((string) $code));
        if ($code !== '') {
            $url .= '?code='.urlencode($code);
        }

        return $url;
    }

    /**
     * @return array{inline_keyboard: list<list<array<string, mixed>>>}
     */
    public static function trackingMiniAppButton(?string $code = null): array
    {
        return [
            'inline_keyboard' => [[
                [
                    'text' => '📍 Buyurtmani kuzatish',
                    'web_app' => ['url' => self::trackingMiniAppUrl($code)],
                ],
            ]],
        ];
    }

    /** Mijoz uchun zakaz holatini kuzatish sahifasi. */
    public function trackPage(Request $request)
    {
        $raw = strtoupper(trim((string) $request->query('code', '')));
        $code = ltrim(preg_replace('/\s+/', '', $raw), '#');
        $order = null;
        $notFound = false;

        if ($code !== '') {
            $order = Order::with(['items', 'courier', 'review'])
                ->whereRaw('UPPER(order_number) = ?', [$code])
                ->first();
            $notFound = ! $order;
        }

        return view('order-track', [
            'initialCode' => $code,
            'order' => $order,
            'notFound' => $notFound,
            'trackMap' => $this->trackingMap($order),
        ]);
    }

    /**
     * @return array{origin: array{lat: float, lng: float, label: string}, destination: array{lat: float, lng: float}|null, courier: array{lat: float, lng: float}|null}
     */
    private function trackingMap(?Order $order): array
    {
        $branches = self::branches();
        $origin = $branches[0];
        if ($order?->branch_name) {
            foreach ($branches as $branch) {
                if ($branch['name'] === $order->branch_name || str_contains((string) $order->branch_name, explode(' ', $branch['name'])[0])) {
                    $origin = $branch;
                    break;
                }
            }
        }

        $destination = null;
        if ($order && is_numeric($order->latitude) && is_numeric($order->longitude)) {
            $destination = [
                'lat' => (float) $order->latitude,
                'lng' => (float) $order->longitude,
            ];
        } elseif ($order && $order->delivery_type === 'pickup') {
            $destination = [
                'lat' => (float) $origin['lat'],
                'lng' => (float) $origin['lng'],
            ];
        }

        $courier = null;
        if (
            $order
            && $order->status === 'on_the_way'
            && $order->courier
            && is_numeric($order->courier->courier_lat)
            && is_numeric($order->courier->courier_lng)
        ) {
            $courier = [
                'lat' => (float) $order->courier->courier_lat,
                'lng' => (float) $order->courier->courier_lng,
            ];
        }

        return [
            'origin' => [
                'lat' => (float) $origin['lat'],
                'lng' => (float) $origin['lng'],
                'label' => $origin['name'],
            ],
            'destination' => $destination,
            'courier' => $courier,
        ];
    }

    /** Mijoz uchun zakaz holatini JSON ko'rinishida olish. */
    public function trackApi(Request $request)
    {
        $raw = strtoupper(trim((string) $request->query('code', '')));
        $code = ltrim(preg_replace('/\s+/', '', $raw), '#');
        if ($code === '') {
            return response()->json(['found' => false, 'message' => 'Buyurtma raqamini kiriting.'], 422);
        }

        $order = Order::with(['items', 'courier', 'review'])
            ->whereRaw('UPPER(order_number) = ?', [$code])
            ->first();

        if (! $order) {
            return response()->json(['found' => false, 'message' => 'Bunday raqamli buyurtma topilmadi.'], 404);
        }

        $courierLocation = null;
        if (
            $order->status === 'on_the_way'
            && $order->courier
            && is_numeric($order->courier->courier_lat)
            && is_numeric($order->courier->courier_lng)
        ) {
            $courierLocation = [
                'lat' => (float) $order->courier->courier_lat,
                'lng' => (float) $order->courier->courier_lng,
                'updated_at' => optional($order->courier->courier_located_at)->format('H:i'),
            ];
        }

        return response()->json([
            'found' => true,
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'customer_name' => $order->customer_name,
                'delivery_type' => $order->delivery_type,
                'branch_name' => $order->branch_name,
                'payment_method' => $order->payment_method,
                'courier' => $order->courier?->name,
                'courier_location' => $courierLocation,
                'latitude' => is_numeric($order->latitude) ? (float) $order->latitude : null,
                'longitude' => is_numeric($order->longitude) ? (float) $order->longitude : null,
                'review' => $order->review ? [
                    'rating' => (int) $order->review->rating,
                    'comment' => $order->review->comment,
                ] : null,
                'subtotal' => (float) $order->subtotal,
                'delivery_fee' => (float) $order->delivery_fee,
                'total' => (float) $order->total,
                'created_at' => $order->created_at->format('d.m.Y H:i'),
                'updated_at' => $order->updated_at->format('H:i'),
                'items' => $order->items->map(fn ($it) => [
                    'name' => $it->product_name,
                    'quantity' => (int) $it->quantity,
                    'total' => (float) $it->total,
                ])->values(),
            ],
        ]);
    }

    /** Ikkala filialning koordinatalari (Jizzax). */
    public static function branches(): array
    {
        return [
            ['key' => 'oratepalik', 'name' => 'O‘ratepalik filiali', 'lat' => 40.1400098, 'lng' => 67.8309290],
            ['key' => 'orom_bozor', 'name' => 'Orom bozor filiali', 'lat' => 40.1574918, 'lng' => 67.8304163],
        ];
    }

    private static function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(min(1.0, sqrt($a)));
    }

    /** Eng yaqin filialdan mijozgacha real yo'l masofasi (km) va kuryer haqqini hisoblash. */
    public static function calculateDeliveryRoute(float $custLat, float $custLng, ?array $siteCfg = null): array
    {
        $cfg = $siteCfg ?? self::siteSettings();
        $branches = self::branches();
        $nearest = $branches[0];
        $bestAirKm = self::haversineKm($nearest['lat'], $nearest['lng'], $custLat, $custLng);

        foreach ($branches as $b) {
            $d = self::haversineKm($b['lat'], $b['lng'], $custLat, $custLng);
            if ($d < $bestAirKm) {
                $bestAirKm = $d;
                $nearest = $b;
            }
        }

        $roadKm = null;
        try {
            $osrmHost = 'https://'.'router.project-osrm.org';
            $url = "{$osrmHost}/route/v1/driving/{$nearest['lng']},{$nearest['lat']};{$custLng},{$custLat}?overview=false";
            $res = Http::withoutVerifying()->timeout(3)->get($url);
            if ($res->successful()) {
                $meters = $res->json('routes.0.distance');
                if (is_numeric($meters) && (float) $meters > 0) {
                    $roadKm = round(((float) $meters) / 1000.0, 2);
                }
            }
        } catch (\Throwable $e) {
            // fallback to road-adjusted straight-line distance
        }

        if ($roadKm === null) {
            $roadKm = round(max(0.1, $bestAirKm * 1.32), 2);
        }

        $kmRate = max(0, (int) ($cfg['courier_km_rate'] ?? 2500));
        $minFee = max(0, (int) ($cfg['courier_min_fee'] ?? 0));
        $rawPay = (int) (round(($roadKm * $kmRate) / 100) * 100);
        $courierPay = max($minFee, $rawPay);

        return [
            'branch_name' => $nearest['name'],
            'branch_lat' => $nearest['lat'],
            'branch_lng' => $nearest['lng'],
            'distance_km' => $roadKm,
            'courier_pay' => $courierPay,
        ];
    }

    /** Sayt va yetkazib berish sozlamalarini o'qish. */
    public static function siteSettings(): array
    {
        $defaults = [
            'min_order_amount' => 30000,
            'delivery_fee' => 0,
            'free_delivery_from' => 200000,
            'courier_fee' => 10000,
            'courier_km_rate' => 2500,
            'courier_min_fee' => 0,
            'work_open' => '08:00',
            'work_close' => '00:00',
            'phone_primary' => '+998 55 152 10 10',
            'phone_secondary' => '',
            'payment_qr' => '',
            'delete_pin' => '1234',
            'order_sound_file' => '',
        ];
        $path = storage_path('app/site_settings.json');
        if (! is_file($path)) {
            return $defaults;
        }
        $json = json_decode((string) @file_get_contents($path), true);
        if (! is_array($json)) {
            return $defaults;
        }

        return [
            'min_order_amount' => max(0, (int) ($json['min_order_amount'] ?? $defaults['min_order_amount'])),
            'delivery_fee' => max(0, (int) ($json['delivery_fee'] ?? $defaults['delivery_fee'])),
            'free_delivery_from' => max(0, (int) ($json['free_delivery_from'] ?? $defaults['free_delivery_from'])),
            'courier_fee' => max(0, (int) ($json['courier_fee'] ?? $defaults['courier_fee'])),
            'courier_km_rate' => max(0, (int) ($json['courier_km_rate'] ?? $defaults['courier_km_rate'])),
            'courier_min_fee' => max(0, (int) ($json['courier_min_fee'] ?? $defaults['courier_min_fee'])),
            'work_open' => preg_match('/^\d{2}:\d{2}$/', (string) ($json['work_open'] ?? '')) ? (string) $json['work_open'] : $defaults['work_open'],
            'work_close' => preg_match('/^\d{2}:\d{2}$/', (string) ($json['work_close'] ?? '')) ? (string) $json['work_close'] : $defaults['work_close'],
            'phone_primary' => trim((string) ($json['phone_primary'] ?? '')) ?: $defaults['phone_primary'],
            'phone_secondary' => '',
            'payment_qr' => trim((string) ($json['payment_qr'] ?? '')),
            'delete_pin' => trim((string) ($json['delete_pin'] ?? '')) ?: $defaults['delete_pin'],
            'order_sound_file' => trim((string) ($json['order_sound_upload'] ?? '')),
        ];
    }

    /** Sayt va yetkazib berish sozlamalarini saqlash. */
    public function saveSiteSettings(Request $request)
    {
        $data = $request->validate([
            'min_order_amount' => ['required', 'integer', 'min:0', 'max:100000000'],
            'delivery_fee' => ['required', 'integer', 'min:0', 'max:10000000'],
            'free_delivery_from' => ['required', 'integer', 'min:0', 'max:100000000'],
            'courier_fee' => ['required', 'integer', 'min:0', 'max:10000000'],
            'courier_km_rate' => ['required', 'integer', 'min:0', 'max:1000000'],
            'courier_min_fee' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'work_open' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'work_close' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'phone_primary' => ['required', 'string', 'max:40'],
            'phone_secondary' => ['nullable', 'string', 'max:40'],
            'delete_pin' => ['nullable', 'string', 'min:4', 'max:12'],
            'payment_qr' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,pdf', 'max:10240'],
            'order_sound_remove' => ['nullable', 'boolean'],
            'order_sound_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac,webm', 'max:10240'],
        ]);

        $current = self::siteSettings();
        $qrPath = $current['payment_qr'] ?? '';
        if ($request->hasFile('payment_qr')) {
            $qrPath = $request->file('payment_qr')->store('payment-qr', 'public');
        }

        $soundPath = $current['order_sound_file'] ?? '';
        if ($request->boolean('order_sound_remove')) {
            $soundPath = '';
        }
        if ($request->hasFile('order_sound_file')) {
            $soundPath = $request->file('order_sound_file')->store('sounds', 'public');
        }

        $payload = [
            'min_order_amount' => (int) $data['min_order_amount'],
            'delivery_fee' => (int) $data['delivery_fee'],
            'free_delivery_from' => (int) $data['free_delivery_from'],
            'courier_fee' => (int) $data['courier_fee'],
            'courier_km_rate' => (int) $data['courier_km_rate'],
            'courier_min_fee' => max(0, (int) ($data['courier_min_fee'] ?? 0)),
            'work_open' => $data['work_open'],
            'work_close' => $data['work_close'],
            'phone_primary' => trim($data['phone_primary']),
            'phone_secondary' => '',
            'delete_pin' => trim((string) ($data['delete_pin'] ?? '')) ?: ($current['delete_pin'] ?? '1234'),
            'payment_qr' => $qrPath,
            'order_sound_upload' => $soundPath,
        ];

        file_put_contents(
            storage_path('app/site_settings.json'),
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect()
            ->to(route('dashboard').'#settings')
            ->with('settings_success', 'Sayt va yetkazib berish sozlamalari saqlandi.');
    }

    /** Katta PNG slaydni siqilgan JPEG bilan almashtirish. */
    private static function fastHeroAsset(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if ($normalized === 'assets/slide 2.png' || $normalized === 'assets/slide%202.png') {
            return 'assets/slide-2.jpg';
        }

        return $path;
    }

    /** Bosh sahifa slayderi (6 ta slayd) standart ma'lumotlari. */
    public static function defaultHeroSlides(): array
    {
        return [
            [
                'type' => 'image',
                'src' => 'assets/pexels-mateusz-feliksik-1896604-13428021.jpg',
                'thumb' => 'assets/pexels-mateusz-feliksik-1896604-13428021.jpg',
                'title' => 'Tandirdan yangi uzilgan kulcha',
                'subtitle' => "Har bir kulchada mehr, an'ana va unutilmas ta'm mujassam.",
                'cta' => 'Batafsil',
                'href' => '#promo',
            ],
            [
                'type' => 'video',
                'src' => 'assets/video/car.mp4',
                'thumb' => 'assets/slide3.jpg',
                'title' => '',
                'subtitle' => '',
                'cta' => '',
                'href' => '',
            ],
            [
                'type' => 'image',
                'src' => 'assets/slide-2.jpg',
                'thumb' => 'assets/slide-2.jpg',
                'title' => 'Dasturxoningizga fayz ulashing',
                'subtitle' => 'Sevimli non mahsulotlaringizni bir joydan tanlang.',
                'cta' => 'Mahsulotlar',
                'href' => '#promo',
            ],
            [
                'type' => 'video',
                'src' => 'assets/video/football.mp4',
                'thumb' => 'assets/pexels-mateusz-feliksik-1896604-13428021.jpg',
                'title' => '',
                'subtitle' => '',
                'cta' => '',
                'href' => '',
            ],
            [
                'type' => 'image',
                'src' => 'assets/slide3.jpg',
                'thumb' => 'assets/slide3.jpg',
                'title' => "Haqiqiy ta'mni biz bilan kashf eting",
                'subtitle' => 'Sevimli kulchangiz endi yanada yaqin!',
                'cta' => "Bog'lanish",
                'href' => '#contact',
            ],
            [
                'type' => 'video',
                'src' => 'assets/video/office.mp4',
                'thumb' => 'assets/slide-2.jpg',
                'title' => '',
                'subtitle' => '',
                'cta' => '',
                'href' => '',
            ],
        ];
    }

    /** Bosh sahifa slayderi ma'lumotlarini o'qish. */
    public static function heroSlides(): array
    {
        $defaults = self::defaultHeroSlides();
        $path = storage_path('app/hero_slides.json');
        if (! is_file($path)) {
            return $defaults;
        }
        $json = json_decode((string) @file_get_contents($path), true);
        if (! is_array($json) || empty($json)) {
            return $defaults;
        }
        $out = [];
        foreach (array_values($json) as $row) {
            if (! is_array($row) || empty($row['src'])) {
                continue;
            }
            $type = in_array(($row['type'] ?? ''), ['image', 'video'], true) ? $row['type'] : 'image';
            $src = self::fastHeroAsset(trim((string) $row['src']));
            $thumb = self::fastHeroAsset(trim((string) ($row['thumb'] ?? '')) ?: ($type === 'image' ? $src : 'assets/slide3.jpg'));
            $out[] = [
                'type' => $type,
                'src' => $src,
                'thumb' => $thumb,
                'title' => (string) ($row['title'] ?? ''),
                'subtitle' => (string) ($row['subtitle'] ?? ''),
                'cta' => (string) ($row['cta'] ?? ''),
                'href' => (string) ($row['href'] ?? ''),
            ];
        }

        return ! empty($out) ? $out : $defaults;
    }

    /** Galereya rasmlari standart ma'lumotlari. */
    public static function defaultGalleryImages(): array
    {
        return [
            ['src' => 'assets/images/galery1.jpg', 'alt' => 'Tandirda pishgan kulcha'],
            ['src' => 'assets/images/gallery2.jpg', 'alt' => 'Milliy non mahsulotlari'],
            ['src' => 'assets/images/gallery3.jpg', 'alt' => 'Kulcha mahsulotlari'],
            ['src' => 'assets/images/galery2.jpg', 'alt' => 'Yangi pishirilgan nonlar'],
            ['src' => 'assets/images/galery3.jpg', 'alt' => "Kulcha do'koni"],
            ['src' => 'assets/images/galery4.jpg', 'alt' => 'Kulcha brendi'],
        ];
    }

    /** Galereya rasmlarini o'qish. */
    public static function galleryImages(): array
    {
        $defaults = self::defaultGalleryImages();
        $path = storage_path('app/gallery_images.json');
        if (! is_file($path)) {
            return $defaults;
        }
        $json = json_decode((string) @file_get_contents($path), true);
        if (! is_array($json) || empty($json)) {
            return $defaults;
        }
        $out = [];
        foreach (array_values($json) as $row) {
            if (! is_array($row) || empty($row['src'])) {
                continue;
            }
            $out[] = [
                'src' => trim((string) $row['src']),
                'alt' => trim((string) ($row['alt'] ?? '')) ?: 'Kulcha',
            ];
        }

        return ! empty($out) ? $out : $defaults;
    }

    /** Admin paneldan bosh sahifa slayderi yoki galereya rasmini qo'shish/tahrirlash/o'chirish. */
    public function saveMedia(Request $request)
    {
        if ($request->input('action') === 'add_slide') {
            $request->validate([
                'type' => ['required', 'in:image,video'],
                'title' => ['nullable', 'string', 'max:180'],
                'subtitle' => ['nullable', 'string', 'max:300'],
                'media_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm,mov', 'max:81920'],
            ]);
            $file = $request->file('media_file');
            $ext = strtolower($file->getClientOriginalExtension());
            $isVid = in_array($ext, ['mp4', 'webm', 'mov'], true);
            $stored = 'storage/'.($isVid ? app(HeroVideoOptimizer::class)->store($file) : app(ImageOptimizer::class)->store($file, 'hero', 1920));
            $slides = self::heroSlides();
            $slides[] = [
                'type' => $isVid ? 'video' : 'image',
                'src' => $stored,
                'thumb' => $isVid ? 'assets/slide3.jpg' : $stored,
                'title' => trim((string) $request->input('title', '')),
                'subtitle' => trim((string) $request->input('subtitle', '')),
                'cta' => '',
                'href' => '',
            ];
            file_put_contents(
                storage_path('app/hero_slides.json'),
                json_encode(array_values($slides), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            return redirect()->to(route('dashboard').'#media')
                ->with('media_success', 'Yangi slayd muvaffaqiyatli qo‘shildi!');
        }

        if ($request->input('action') === 'add_gallery') {
            $request->validate([
                'alt' => ['nullable', 'string', 'max:160'],
                'gallery_file' => ['required', 'image', 'max:10240'],
            ]);
            $items = self::galleryImages();
            $items[] = [
                'src' => 'storage/'.app(ImageOptimizer::class)->store($request->file('gallery_file'), 'gallery', 1600),
                'alt' => trim((string) $request->input('alt', '')) ?: 'Kulcha',
            ];
            file_put_contents(
                storage_path('app/gallery_images.json'),
                json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            return redirect()->to(route('dashboard').'#media')
                ->with('media_success', 'Galereyaga yangi rasm qo‘shildi!');
        }

        if ($request->filled('slide_index')) {
            $idx = (int) $request->input('slide_index');
            $slides = self::heroSlides();
            if (! isset($slides[$idx])) {
                return redirect()->to(route('dashboard').'#media')->with('media_error', 'Slayd topilmadi.');
            }
            if ($request->boolean('delete')) {
                if (count($slides) <= 1) {
                    return redirect()->to(route('dashboard').'#media')->with('media_error', 'Kamida 1 ta slayd qolishi kerak.');
                }
                array_splice($slides, $idx, 1);
                file_put_contents(
                    storage_path('app/hero_slides.json'),
                    json_encode(array_values($slides), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                );

                return redirect()->to(route('dashboard').'#media')
                    ->with('media_success', ($idx + 1).'-slayd o‘chirildi.');
            }
            $request->validate([
                'type' => ['required', 'in:image,video'],
                'title' => ['nullable', 'string', 'max:180'],
                'subtitle' => ['nullable', 'string', 'max:300'],
                'media_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm,mov', 'max:81920'],
                'thumb_file' => ['nullable', 'image', 'max:10240'],
            ]);
            $slides[$idx]['title'] = trim((string) $request->input('title', ''));
            $slides[$idx]['subtitle'] = trim((string) $request->input('subtitle', ''));
            $existingExt = strtolower(pathinfo((string) ($slides[$idx]['src'] ?? ''), PATHINFO_EXTENSION));
            $slides[$idx]['type'] = in_array($existingExt, ['mp4', 'webm', 'mov'], true) ? 'video' : 'image';

            if ($request->hasFile('media_file')) {
                $file = $request->file('media_file');
                $ext = strtolower($file->getClientOriginalExtension());
                $isVid = in_array($ext, ['mp4', 'webm', 'mov'], true);
                $stored = 'storage/'.($isVid ? app(HeroVideoOptimizer::class)->store($file) : app(ImageOptimizer::class)->store($file, 'hero', 1920));
                $slides[$idx]['type'] = $isVid ? 'video' : 'image';
                $slides[$idx]['src'] = $stored;
                if (! $isVid) {
                    $slides[$idx]['thumb'] = $stored;
                }
            }
            if ($request->hasFile('thumb_file')) {
                $slides[$idx]['thumb'] = 'storage/'.app(ImageOptimizer::class)->store($request->file('thumb_file'), 'hero', 1280);
            }
            file_put_contents(
                storage_path('app/hero_slides.json'),
                json_encode(array_values($slides), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            return redirect()->to(route('dashboard').'#media')
                ->with('media_success', ($idx + 1).'-slayd muvaffaqiyatli yangilandi!');
        }

        if ($request->filled('gallery_index')) {
            $idx = (int) $request->input('gallery_index');
            $items = self::galleryImages();
            if (! isset($items[$idx])) {
                return redirect()->to(route('dashboard').'#media')->with('media_error', 'Galereya rasmi topilmadi.');
            }
            if ($request->boolean('delete')) {
                if (count($items) <= 1) {
                    return redirect()->to(route('dashboard').'#media')->with('media_error', 'Kamida 1 ta rasm qolishi kerak.');
                }
                array_splice($items, $idx, 1);
                file_put_contents(
                    storage_path('app/gallery_images.json'),
                    json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                );

                return redirect()->to(route('dashboard').'#media')
                    ->with('media_success', 'Galereya '.($idx + 1).'-rasm o‘chirildi.');
            }
            $request->validate([
                'alt' => ['nullable', 'string', 'max:160'],
                'gallery_file' => ['nullable', 'image', 'max:10240'],
            ]);
            if ($request->filled('alt')) {
                $items[$idx]['alt'] = trim((string) $request->input('alt'));
            }
            if ($request->hasFile('gallery_file')) {
                $items[$idx]['src'] = 'storage/'.app(ImageOptimizer::class)->store($request->file('gallery_file'), 'gallery', 1600);
            }
            file_put_contents(
                storage_path('app/gallery_images.json'),
                json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            return redirect()->to(route('dashboard').'#media')
                ->with('media_success', 'Galereya '.($idx + 1).'-rasm yangilandi!');
        }

        return redirect()->to(route('dashboard').'#media');
    }

    /** Telegram sozlamalarini o'qish. */
    public static function telegramSettings(): array
    {
        $envToken = trim((string) config('services.telegram.bot_token', ''));
        $envChat = trim((string) config('services.telegram.chat_id', '7197398807'));
        $envUser = ltrim(trim((string) config('services.telegram.bot_username', 'kulchauz_bot')), '@') ?: 'kulchauz_bot';
        $envSecret = trim((string) config('services.telegram.webhook_secret', ''));

        $json = self::readTelegramStore();
        $token = trim((string) ($json['bot_token'] ?? '')) ?: $envToken;
        $chat = trim((string) ($json['chat_id'] ?? '')) ?: $envChat ?: '7197398807';
        $secret = trim((string) ($json['webhook_secret'] ?? '')) ?: $envSecret;
        $enabled = array_key_exists('enabled', $json)
            ? (bool) $json['enabled']
            : ($token !== '' && $chat !== '');

        return [
            'enabled' => $enabled,
            'bot_token' => $token,
            'chat_id' => $chat,
            'bot_username' => ltrim(trim((string) ($json['bot_username'] ?? $envUser)), '@') ?: $envUser,
            'webhook_secret' => $secret,
        ];
    }

    /** Telegram sozlamalarini fayl va bazadan o'qish. */
    private static function readTelegramStore(): array
    {
        $fromDb = [];
        try {
            if (Schema::hasTable('app_settings')) {
                $raw = DB::table('app_settings')->where('key', 'telegram')->value('value');
                $decoded = json_decode((string) $raw, true);
                if (is_array($decoded)) {
                    $fromDb = $decoded;
                }
            }
        } catch (\Throwable $e) {
            $fromDb = [];
        }

        $path = storage_path('app/telegram_settings.json');
        $fromFile = [];
        if (is_file($path)) {
            $decoded = json_decode((string) @file_get_contents($path), true);
            if (is_array($decoded)) {
                $fromFile = $decoded;
            }
        }

        $store = $fromDb ?: $fromFile;
        if ($store && ! $fromDb) {
            self::persistTelegramStore($store);
        }

        return $store;
    }

    /** Telegram sozlamalarini fayl va bazaga yozish. */
    private static function persistTelegramStore(array $payload): void
    {
        $existing = [];
        $path = storage_path('app/telegram_settings.json');
        if (is_file($path)) {
            $decoded = json_decode((string) @file_get_contents($path), true);
            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }
        $merged = array_merge($existing, $payload);
        @file_put_contents($path, json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        try {
            if (Schema::hasTable('app_settings')) {
                DB::table('app_settings')->updateOrInsert(
                    ['key' => 'telegram'],
                    ['value' => json_encode($merged, JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
                );
            }
        } catch (\Throwable $e) {
            Log::warning('Telegram sozlamalari bazaga yozilmadi.', ['error' => $e->getMessage()]);
        }
    }

    /** Mijozni Telegram botga (buyurtma kodi bilan) yo'naltirish. */
    public function redirectToTelegramBot(Request $request)
    {
        $cfg = self::telegramSettings();
        $bot = $cfg['bot_username'];
        $raw = strtoupper(trim((string) $request->query('code', '')));
        $code = ltrim(preg_replace('/\s+/', '', $raw), '#');
        $url = 'https://telegram.me/'.$bot.($code !== '' ? '?start='.urlencode($code) : '');

        return redirect()->away($url);
    }

    /** Telegram sozlamalarini saqlash. */
    public function saveTelegramSettings(Request $request)
    {
        $data = $request->validate([
            'bot_token' => ['nullable', 'string', 'max:255'],
            'chat_id' => ['nullable', 'string', 'max:100'],
            'enabled' => ['nullable'],
        ]);

        $payload = [
            'enabled' => $request->boolean('enabled'),
            'bot_token' => trim((string) ($data['bot_token'] ?? '')),
            'chat_id' => trim((string) ($data['chat_id'] ?? '')) ?: '7197398807',
        ];

        self::persistTelegramStore($payload);

        return redirect()
            ->to(route('dashboard').'#settings')
            ->with('settings_success', 'Telegram sozlamalari saqlandi.');
    }

    /** Telegramga test xabar yuborish. */
    public function testTelegramSettings()
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token'] || ! $cfg['chat_id']) {
            return redirect()
                ->to(route('dashboard').'#settings')
                ->with('settings_error', 'Avval Bot Token va Chat ID ni kiriting va saqlang.');
        }

        $ok = $this->sendTelegramText(
            "✅ <b>Kulcha Admin</b>\nTelegram bildirishnomasi muvaffaqiyatli ulandi!",
            $cfg
        );

        return redirect()
            ->to(route('dashboard').'#settings')
            ->with(
                $ok ? 'settings_success' : 'settings_error',
                $ok ? 'Test xabar Telegramga yuborildi!' : 'Telegramga yuborib bo‘lmadi. Token va Chat ID ni tekshiring.'
            );
    }

    /** Telegram botga yozilgan oxirgi xabardan Chat ID ni avtomatik aniqlash. */
    public function detectTelegramChatId(Request $request)
    {
        $cfg = self::telegramSettings();
        $token = trim((string) ($request->input('bot_token') ?: $cfg['bot_token']));

        if ($token === '') {
            return redirect()
                ->to(route('dashboard').'#settings')
                ->with('settings_error', 'Avval Bot Token ni kiriting.');
        }

        try {
            $res = Http::withoutVerifying()->timeout(6)->get("https://api.telegram.org/bot{$token}/getUpdates");
            $updates = $res->successful() ? ($res->json('result') ?? []) : [];
        } catch (\Throwable $e) {
            return redirect()
                ->to(route('dashboard').'#settings')
                ->with('settings_error', 'Telegram serveriga ulanib bo‘lmadi. Internet aloqasini tekshiring.');
        }

        $chatId = '';
        $chatTitle = '';
        foreach (array_reverse($updates) as $upd) {
            $chat = $upd['message']['chat']
                ?? $upd['my_chat_member']['chat']
                ?? $upd['channel_post']['chat']
                ?? null;
            if (! empty($chat['id'])) {
                $chatId = (string) $chat['id'];
                $chatTitle = trim((string) ($chat['title'] ?? trim(($chat['first_name'] ?? '').' '.($chat['last_name'] ?? ''))));
                break;
            }
        }

        if ($chatId === '') {
            return redirect()
                ->to(route('dashboard').'#settings')
                ->with('settings_error', 'Chat ID topilmadi. Avval Telegramda botga kirib /start bosing (yoki guruhga qo‘shib xabar yozing), so‘ng yana bosing.');
        }

        $payload = [
            'enabled' => true,
            'bot_token' => $token,
            'chat_id' => $chatId,
        ];

        self::persistTelegramStore($payload);

        $this->sendTelegramText(
            "✅ <b>Kulcha Admin</b>\nTelegram bildirishnomasi muvaffaqiyatli ulandi! Endi yangi buyurtmalar shu yerga keladi.",
            $payload
        );

        $label = $chatTitle !== '' ? "{$chatTitle} ({$chatId})" : $chatId;

        return redirect()
            ->to(route('dashboard').'#settings')
            ->with('settings_success', "Telegram ulandi! Chat ID: {$label}");
    }

    /** Telegram bot webhook (hostingda mijozlarga avtomatik javob beradi). */
    public function telegramWebhook(Request $request)
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return response()->json(['ok' => true]);
        }
        // Telegram maxfiy tokenini tekshirish (soxta so'rovlarni bloklash)
        $expectedSecret = (string) ($cfg['webhook_secret'] ?? '');
        if ($expectedSecret !== '') {
            $givenSecret = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
            if (! hash_equals($expectedSecret, $givenSecret)) {
                return response()->json(['message' => 'Unauthorized webhook.'], 403);
            }
        }
        $this->handleTelegramUpdate($request->all(), $cfg, $expectedSecret !== '');

        if ($expectedSecret === '') {
            self::secureTelegramWebhook();
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Maxfiy tokensiz ulangan webhookni token bilan qayta ulaydi.
     */
    public static function secureTelegramWebhook(): void
    {
        $cfg = self::telegramSettings();
        if ($cfg['bot_token'] === '' || $cfg['webhook_secret'] !== '') {
            return;
        }
        if (! Cache::add('telegram-webhook-secure', true, now()->addMinutes(5))) {
            return;
        }

        try {
            $api = "https://api.telegram.org/bot{$cfg['bot_token']}";
            $url = (string) Http::withoutVerifying()->timeout(4)->get("{$api}/getWebhookInfo")->json('result.url', '');
            if ($url !== self::publicAppBase().'/api/telegram/webhook') {
                return;
            }
            $secret = Str::random(48);
            $res = Http::withoutVerifying()->timeout(4)->post("{$api}/setWebhook", [
                'url' => $url,
                'secret_token' => $secret,
            ]);
            if ($res->successful() && $res->json('ok')) {
                self::persistTelegramStore(['webhook_secret' => $secret]);
            }
        } catch (\Throwable $e) {
            Log::warning('Telegram webhook himoyasini yoqib bo‘lmadi.');
        }
    }

    /** Hosting uchun Telegram webhookni avtomatik ro'yxatdan o'tkazish. */
    public function registerTelegramWebhook(Request $request)
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return redirect()->to(route('dashboard').'#settings')
                ->with('settings_error', 'Avval Bot Token ni saqlang.');
        }
        $url = url('/api/telegram/webhook');
        if (! str_starts_with($url, 'https://')) {
            return redirect()->to(route('dashboard').'#settings')
                ->with('settings_error', 'Webhook faqat HTTPS domen (hosting) da ishlaydi. Lokalda tekshirish uchun «Bot xabarlarini tekshirish» tugmasidan foydalaning.');
        }
        try {
            $secret = (string) ($cfg['webhook_secret'] ?? '');
            if ($secret === '') {
                $secret = Str::random(48);
                self::persistTelegramStore(['webhook_secret' => $secret]);
            }
            $res = Http::withoutVerifying()->timeout(6)->post("https://api.telegram.org/bot{$cfg['bot_token']}/setWebhook", [
                'url' => $url,
                'secret_token' => $secret,
            ]);
            $ok = $res->successful() && (bool) $res->json('ok');
            if ($ok) {
                Http::withoutVerifying()->timeout(6)->post("https://api.telegram.org/bot{$cfg['bot_token']}/setChatMenuButton", [
                    'menu_button' => [
                        'type' => 'web_app',
                        'text' => '🛍 Buyurtma berish',
                        'web_app' => ['url' => self::publicAppBase().'/mahsulotlar'],
                    ],
                ]);
            }

            return redirect()->to(route('dashboard').'#settings')
                ->with($ok ? 'settings_success' : 'settings_error', $ok ? "Telegram webhook va «🛍 Buyurtma berish» Mini App ulandi: {$url}" : 'Webhook ulab bo‘lmadi.');
        } catch (\Throwable $e) {
            return redirect()->to(route('dashboard').'#settings')
                ->with('settings_error', 'Telegram serveriga ulanib bo‘lmadi.');
        }
    }

    /** Navbatdagi Telegram bot xabarlarini o'qib javob yuborish. */
    public function processPendingTelegramUpdates(): int
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return 0;
        }
        $descFlag = storage_path('app/telegram_desc_v1.txt');
        if (! is_file($descFlag)) {
            try {
                $site = self::siteSettings();
                $phones = $site['phone_primary'].($site['phone_secondary'] ? ' · '.$site['phone_secondary'] : '');
                $desc = "Assalomu alaykum! 🥐 Kulcha rasmiy botiga xush kelibsiz!\n\n"
                    ."Tandirdan yangi uzilgan milliy kulcha, non va shirinliklar — Jizzax shahri bo‘ylab yetkazib berish.\n\n"
                    ."🕐 Ish vaqti: Har kuni · {$site['work_open']} — {$site['work_close']}\n"
                    ."📞 Aloqa: {$phones}\n"
                    ."📍 Manzil: Jizzax shahri, Mustaqillik ko‘chasi\n\n"
                    .'Buyurtma holatini kuzatish uchun pastdagi «Начать» tugmasini bosing!';
                $dRes = Http::withoutVerifying()->timeout(5)->post("https://api.telegram.org/bot{$cfg['bot_token']}/setMyDescription", [
                    'description' => $desc,
                ]);
                if ($dRes->successful()) {
                    @file_put_contents($descFlag, date('c'));
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }
        $statePath = storage_path('app/telegram_poll_offset.txt');
        $offset = is_file($statePath) ? (int) trim((string) @file_get_contents($statePath)) : 0;
        $res = Http::withoutVerifying()->timeout(6)->get("https://api.telegram.org/bot{$cfg['bot_token']}/getUpdates", [
            'offset' => $offset,
            'limit' => 20,
        ]);
        if ($res->status() === 409) {
            Http::withoutVerifying()->timeout(5)->post("https://api.telegram.org/bot{$cfg['bot_token']}/deleteWebhook");
            $res = Http::withoutVerifying()->timeout(6)->get("https://api.telegram.org/bot{$cfg['bot_token']}/getUpdates", [
                'offset' => $offset,
                'limit' => 20,
            ]);
        }
        if (! $res->successful()) {
            @file_put_contents(storage_path('app/telegram_debug.log'), date('Y-m-d H:i:s').' HTTP '.$res->status().': '.$res->body()."\n", FILE_APPEND);

            return 0;
        }
        $updates = $res->json('result') ?? [];
        $count = 0;
        foreach ($updates as $upd) {
            $this->handleTelegramUpdate($upd, $cfg);
            $offset = max($offset, ((int) ($upd['update_id'] ?? 0)) + 1);
            $count++;
        }
        if ($count > 0) {
            @file_put_contents($statePath, (string) $offset);
        }

        return $count;
    }

    /** Lokalda botga kelgan mijoz xabarlarini (telefon / zakaz kodi) qayta ishlash. */
    public function syncTelegramUpdates()
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return redirect()->to(route('dashboard').'#settings')
                ->with('settings_error', 'Avval Bot Token ni kiriting.');
        }
        try {
            $count = $this->processPendingTelegramUpdates();
        } catch (\Throwable $e) {
            return redirect()->to(route('dashboard').'#settings')
                ->with('settings_error', 'Telegram bilan aloqa o‘rnatilmadi.');
        }

        return redirect()->to(route('dashboard').'#settings')
            ->with('settings_success', $count > 0 ? "{$count} ta bot xabariga javob yuborildi!" : 'Yangi mijoz xabari topilmadi.');
    }

    private static function phoneTail(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        return strlen($digits) >= 9 ? substr($digits, -9) : $digits;
    }

    private static function loadTelegramSubscribers(): array
    {
        $path = storage_path('app/telegram_subscribers.json');
        $defaults = ['orders' => [], 'phones' => [], 'chats' => [], 'couriers' => []];
        if (! is_file($path)) {
            return $defaults;
        }
        $data = json_decode((string) @file_get_contents($path), true);

        return is_array($data) ? array_merge($defaults, $data) : $defaults;
    }

    private static function saveTelegramSubscribers(array $data): void
    {
        file_put_contents(
            storage_path('app/telegram_subscribers.json'),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    private static function findCourierByPhoneTail(string $tail): ?User
    {
        if ($tail === '') {
            return null;
        }

        return User::query()
            ->where('is_courier', true)
            ->get()
            ->first(fn (User $u) => self::phoneTail($u->phone) === $tail);
    }

    private static function findCourierByChatId(string $chatId, array $subs): ?User
    {
        foreach ($subs['couriers'] ?? [] as $uid => $cid) {
            if ((string) $cid === $chatId) {
                $u = User::query()->whereKey((int) $uid)->where('is_courier', true)->first();
                if ($u) {
                    return $u;
                }
            }
        }
        $tail = (string) ($subs['chats'][$chatId] ?? '');

        return self::findCourierByPhoneTail($tail);
    }

    private static function formatCourierOrderText(Order $order, ?string $headline = null): string
    {
        $order->loadMissing(['items', 'courier']);
        $statusLabel = match ($order->status) {
            'new' => '🆕 Yangi buyurtma',
            'processing' => '👨‍🍳 Tayyorlanmoqda',
            'ready' => '✅ Tayyor — kassadan oling!',
            'on_the_way' => '🚚 Yetkazilmoqda',
            'completed' => '🎉 Yetkazildi',
            'cancelled' => '❌ Bekor qilingan',
            default => $order->status,
        };
        $payLabel = match ($order->payment_method) {
            'cash' => 'Naqd pul',
            'card' => 'Karta',
            'payme' => 'Payme (QR)',
            'click' => 'Click (QR)',
            default => (string) $order->payment_method,
        };
        $items = $order->items->map(function ($it) {
            return '• '.$it->product_name.' × '.$it->quantity.' — '.number_format((float) $it->total, 0, '.', ' ')." so'm";
        })->implode("\n");
        $total = number_format((float) $order->total, 0, '.', ' ');
        $createdAt = optional($order->created_at)->format('d.m.Y · H:i') ?? '—';

        $lines = [];
        if ($headline) {
            $lines[] = $headline;
        }
        $lines[] = "📦 <b>Buyurtma #{$order->order_number}</b>";
        $lines[] = "Holati: <b>{$statusLabel}</b>";
        $lines[] = "📅 Buyurtma vaqti: <b>{$createdAt}</b>";
        $lines[] = "👤 Mijoz: <b>{$order->customer_name}</b>";
        $lines[] = "📞 Telefon: {$order->customer_phone}";
        if (! empty($order->address)) {
            $lines[] = "📍 Manzil: {$order->address}";
        }
        if ($order->distance_km) {
            $kmStr = number_format((float) $order->distance_km, 2, '.', '');
            $payStr = number_format((float) ($order->courier_pay ?? 0), 0, '.', ' ');
            $branchLabel = $order->branch_name ?: 'Kulcha filiali';
            $lines[] = "🏪 Filial: <b>{$branchLabel}</b> · 📏 <b>{$kmStr} km</b>";
            $lines[] = "💵 Kuryer haqqi: <b>{$payStr} so'm</b>";
        }
        if (is_numeric($order->latitude) && is_numeric($order->longitude)) {
            $mapHost = 'https://'.'yandex.com';
            $lines[] = "🗺 Xarita: {$mapHost}/maps/?pt={$order->longitude},{$order->latitude}&z=17&l=map";
        }
        if ($order->scheduled_at) {
            $lines[] = '🗓 Oldindan buyurtma: '.$order->scheduled_at->format('d.m.Y H:i');
        }
        if (! empty($order->note)) {
            $lines[] = "💬 Izoh: {$order->note}";
        }
        $lines[] = "💳 To‘lov: {$payLabel}";
        if ($items !== '') {
            $lines[] = "\n<b>Mahsulotlar:</b>\n{$items}";
        }
        if ($order->discountTotal() > 0) {
            $lines[] = "\n🎁 Chegirma: −".number_format($order->discountTotal(), 0, '.', ' ')." so'm";
        }
        $lines[] = "\n💰 <b>Jami: {$total} so'm</b>";

        return implode("\n", $lines);
    }

    private static function formatOrderStatusText(Order $order): string
    {
        $order->loadMissing(['items', 'courier']);
        $statusLabel = match ($order->status) {
            'new' => '🆕 Qabul qilindi (Yangi)',
            'processing' => '👨‍🍳 Tayyorlanmoqda',
            'ready' => '👨‍🍳 Tayyorlanmoqda',
            'on_the_way' => '🚚 Yetkazilmoqda (Yo‘lda)',
            'completed' => '🎉 Yetkazildi',
            'cancelled' => '❌ Bekor qilingan',
            default => $order->status,
        };
        $items = $order->items->map(function ($it) {
            return '• '.$it->product_name.' × '.$it->quantity.' — '.number_format((float) $it->total, 0, '.', ' ')." so'm";
        })->implode("\n");
        $total = number_format((float) $order->total, 0, '.', ' ');
        $lines = [
            "📦 <b>Buyurtma #{$order->order_number}</b>",
            "Holati: <b>{$statusLabel}</b>",
        ];
        if ($order->courier) {
            $lines[] = "🛵 Kuryer: <b>{$order->courier->name}</b>";
        }
        if ($items !== '') {
            $lines[] = "\n{$items}";
        }
        if ($order->discountTotal() > 0) {
            $lines[] = "\n🎁 Chegirma: −".number_format($order->discountTotal(), 0, '.', ' ')." so'm";
        }
        $lines[] = "\n💰 <b>Jami: {$total} so'm</b>";
        $lines[] = '🔎 Kuzatish: '.self::trackingMiniAppUrl($order->order_number);

        return implode("\n", $lines);
    }

    private function handleTelegramUpdate(array $upd, array $cfg, bool $isTrusted = true): void
    {
        $msg = $upd['message'] ?? null;
        if (! is_array($msg) || empty($msg['chat']['id'])) {
            return;
        }
        $chatId = (string) $msg['chat']['id'];
        $text = trim((string) ($msg['text'] ?? ''));
        $contact = $msg['contact'] ?? null;
        $subs = self::loadTelegramSubscribers();
        $knownCourier = self::findCourierByChatId($chatId, $subs);

        $kbRows = [];
        $shopUrl = self::publicAppBase().'/mahsulotlar';
        if (! $knownCourier) {
            $kbRows[] = [['text' => '🛍 Buyurtma berish', 'web_app' => ['url' => $shopUrl]]];
            $kbRows[] = [['text' => '📍 Buyurtmani kuzatish', 'web_app' => ['url' => self::trackingMiniAppUrl()]]];
        }
        $kbRows[] = [['text' => '📱 Telefon raqamni ulashish', 'request_contact' => true]];
        $kbRows[] = [['text' => $knownCourier ? '📦 Kuryer zakazlarim' : '🔄 Buyurtma holatini yangilash']];
        $keyboard = [
            'keyboard' => $kbRows,
            'resize_keyboard' => true,
        ];

        $courierKeyboard = [
            'keyboard' => [
                [['text' => '📦 Kuryer zakazlarim']],
                [['text' => '📱 Telefon raqamni ulashish', 'request_contact' => true]],
            ],
            'resize_keyboard' => true,
        ];

        $resetKey = 'telegram-password-reset:'.$chatId;
        if ($text === '/start reset') {
            Cache::put($resetKey, true, now()->addMinutes(PhonePasswordReset::LIFETIME_MINUTES));
            $this->sendTelegramPayload(
                $chatId,
                '🔑 Parolni tiklash uchun pastdagi <b>📱 Telefon raqamni ulashish</b> tugmasini bosing.',
                $cfg,
                ['keyboard' => [[['text' => '📱 Telefon raqamni ulashish', 'request_contact' => true]]], 'resize_keyboard' => true]
            );

            return;
        }
        if (is_array($contact) && ! empty($contact['phone_number']) && Cache::pull($resetKey)) {
            $this->sendPasswordResetCode($msg, $chatId, $cfg, $isTrusted, $knownCourier ? $courierKeyboard : $keyboard);

            return;
        }

        if (is_array($contact) && ! empty($contact['phone_number'])) {
            $tail = self::phoneTail($contact['phone_number']);
            if ($tail !== '') {
                $subs['phones'][$tail] = $chatId;
                $subs['chats'][$chatId] = $tail;
                $courier = self::findCourierByPhoneTail($tail);
                if ($courier) {
                    $subs['couriers'][(string) $courier->id] = $chatId;
                    self::saveTelegramSubscribers($subs);
                    $courierOrders = Order::with(['items', 'courier'])
                        ->where(function ($q) use ($courier) {
                            $q->where('courier_id', $courier->id)
                                ->orWhere(function ($q2) {
                                    $q2->whereNull('courier_id')
                                        ->where('delivery_type', 'delivery')
                                        ->where('status', 'ready');
                                });
                        })
                        ->whereNotIn('status', ['completed', 'cancelled'])
                        ->latest()
                        ->limit(5)
                        ->get();
                    $greeting = "🛵 <b>Xush kelibsiz, kuryer {$courier->name}!</b>\n\n"
                        .'Raqamingiz Telegram botga ulandi. Endi sizga zakaz biriktirilganda yoki buyurtma <b>Tayyor</b> bo‘lganda shu yerga avtomatik xabar keladi.';
                    if ($courierOrders->isEmpty()) {
                        $this->sendTelegramPayload($chatId, $greeting."\n\nHozircha faol buyurtmalaringiz yo‘q.", $cfg, $courierKeyboard);

                        return;
                    }
                    $body = $courierOrders->map(fn ($o) => self::formatCourierOrderText($o))->implode("\n\n━━━━━━━━━━\n\n");
                    $this->sendTelegramPayload($chatId, $greeting."\n\n━━━━━━━━━━\n\n".$body, $cfg, $courierKeyboard);

                    return;
                }
                self::saveTelegramSubscribers($subs);
                $orders = Order::with(['items', 'courier'])->latest()->limit(50)->get()
                    ->filter(fn ($o) => self::phoneTail($o->customer_phone) === $tail)
                    ->take(3);
                if ($orders->isEmpty()) {
                    $this->sendTelegramPayload($chatId, 'Raqamingiz saqlandi! Hozircha bu raqam bo‘yicha buyurtma topilmadi. Saytdan buyurtma berganingizda holati shu yerda avtomatik ko‘rinib turadi.', $cfg, $keyboard);

                    return;
                }
                $body = $orders->map(fn ($o) => self::formatOrderStatusText($o))->implode("\n\n━━━━━━━━━━\n\n");
                $this->sendTelegramPayload($chatId, $body, $cfg, $keyboard);

                return;
            }
        }

        if (preg_match('/(KUL-[A-Z0-9]+|\b\d{4,6}\b)/i', $text, $m)) {
            $code = strtoupper(ltrim($m[1], '#'));
            $order = Order::with(['items', 'courier'])->whereRaw('UPPER(order_number) = ?', [$code])->first();
            if ($order) {
                $subs['orders'][$order->order_number] = $chatId;
                self::saveTelegramSubscribers($subs);
                $reply = $knownCourier
                    ? self::formatCourierOrderText($order)
                    : self::formatOrderStatusText($order)."\n\n🔔 Holat o‘zgarganda sizga avtomatik xabar yuboramiz.";
                $this->sendTelegramPayload(
                    $chatId,
                    $reply,
                    $cfg,
                    $knownCourier ? $courierKeyboard : self::trackingMiniAppButton($order->order_number)
                );
            } else {
                $this->sendTelegramPayload($chatId, "❌ <b>#{$code}</b> raqamli buyurtma topilmadi. Raqamni tekshirib qayta yuboring yoki telefon raqamingizni ulashing.", $cfg, $knownCourier ? $courierKeyboard : $keyboard);
            }

            return;
        }

        if ($text === '📦 Kuryer zakazlarim' || ($knownCourier && $text === '🔄 Buyurtma holatini yangilash')) {
            if (! $knownCourier) {
                $this->sendTelegramPayload($chatId, 'Kuryer sifatida ulanish uchun avval <b>📱 Telefon raqamni ulashish</b> tugmasini bosing.', $cfg, $keyboard);

                return;
            }
            $courierOrders = Order::with(['items', 'courier'])
                ->where(function ($q) use ($knownCourier) {
                    $q->where('courier_id', $knownCourier->id)
                        ->orWhere(function ($q2) {
                            $q2->whereNull('courier_id')
                                ->where('delivery_type', 'delivery')
                                ->where('status', 'ready');
                        });
                })
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->latest()
                ->limit(5)
                ->get();
            if ($courierOrders->isEmpty()) {
                $this->sendTelegramPayload($chatId, '🛵 Hozircha faol buyurtmalaringiz yo‘q. Yangi yoki tayyor buyurtma bo‘lsa, shu yerda darhol xabar keladi.', $cfg, $courierKeyboard);

                return;
            }
            $body = $courierOrders->map(fn ($o) => self::formatCourierOrderText($o))->implode("\n\n━━━━━━━━━━\n\n");
            $this->sendTelegramPayload($chatId, $body, $cfg, $courierKeyboard);

            return;
        }

        if ($text === '🔄 Buyurtma holatini yangilash') {
            $tail = $subs['chats'][$chatId] ?? '';
            $orders = collect();
            if ($tail !== '') {
                $orders = Order::with(['items', 'courier'])->latest()->limit(50)->get()
                    ->filter(fn ($o) => self::phoneTail($o->customer_phone) === $tail)
                    ->take(3);
            } else {
                $codes = array_keys(array_filter($subs['orders'], fn ($c) => (string) $c === $chatId));
                if (! empty($codes)) {
                    $orders = Order::with(['items', 'courier'])->whereIn('order_number', $codes)->latest()->limit(3)->get();
                }
            }
            if ($orders->isEmpty()) {
                $this->sendTelegramPayload($chatId, 'Buyurtmalaringizni ko‘rish uchun pastdagi <b>📱 Telefon raqamni ulashish</b> tugmasini bosing yoki 5 xonali buyurtma raqamingizni (masalan: <code>65640</code>) yuboring.', $cfg, $keyboard);

                return;
            }
            $body = $orders->map(fn ($o) => self::formatOrderStatusText($o))->implode("\n\n━━━━━━━━━━\n\n");
            $this->sendTelegramPayload($chatId, $body, $cfg, $keyboard);

            return;
        }

        if (str_starts_with($text, '/start')) {
            $site = self::siteSettings();
            $phones = $site['phone_primary'].($site['phone_secondary'] ? ' · '.$site['phone_secondary'] : '');
            $caption = "Assalomu alaykum! 🥐 <b>Kulcha</b> rasmiy botiga xush kelibsiz!\n\n"
                ."Tandirdan yangi uzilgan milliy kulcha, non va shirinliklar — Jizzax shahri bo‘ylab yetkazib berish.\n\n"
                ."🕐 <b>Ish vaqti:</b> Har kuni · {$site['work_open']} — {$site['work_close']}\n"
                ."📞 <b>Aloqa:</b> {$phones}\n"
                ."📍 <b>Manzil:</b> Jizzax shahri, Mustaqillik ko‘chasi\n\n"
                .'📦 Buyurtmangiz holatini (Qabul qilindi → Tayyorlanmoqda → Yetkazilmoqda → Yetkazildi) kuzatish yoki <b>kuryer sifatida ulanish</b> uchun pastdagi <b>📱 Telefon raqamni ulashish</b> tugmasini bosing.';
            $photoPath = public_path('assets/images/bot-welcome.jpg');
            if (is_file($photoPath)) {
                $sent = $this->sendTelegramPhoto($chatId, $photoPath, $caption, $cfg, $knownCourier ? $courierKeyboard : $keyboard);
                if ($sent) {
                    return;
                }
            }
            $this->sendTelegramPayload($chatId, $caption, $cfg, $knownCourier ? $courierKeyboard : $keyboard);
        }
    }

    /**
     * @param  array<string, mixed>  $msg
     * @param  array<string, mixed>  $cfg
     * @param  array<string, mixed>  $keyboard
     */
    private function sendPasswordResetCode(array $msg, string $chatId, array $cfg, bool $isTrusted, array $keyboard): void
    {
        $contact = $msg['contact'];
        $senderId = (string) ($msg['from']['id'] ?? '');
        $isOwnContact = $senderId !== ''
            && (string) ($contact['user_id'] ?? '') === $senderId
            && ($msg['chat']['type'] ?? '') === 'private';

        if (! $isTrusted) {
            $this->sendTelegramPayload($chatId, 'Hozir parolni tiklab bo‘lmadi. Birozdan keyin qayta urinib ko‘ring.', $cfg, $keyboard);

            return;
        }
        if (! $isOwnContact) {
            $this->sendTelegramPayload($chatId, '❌ Faqat o‘zingizning Telegram raqamingizni ulashing.', $cfg, $keyboard);

            return;
        }

        $resets = app(PhonePasswordReset::class);
        $user = $resets->findCustomer((string) $contact['phone_number']);
        if (! $user) {
            $this->sendTelegramPayload($chatId, '❌ Bu raqam bilan ro‘yxatdan o‘tgan mijoz hisobi topilmadi.', $cfg, $keyboard);

            return;
        }

        $code = $resets->issueCode($user);
        $minutes = PhonePasswordReset::LIFETIME_MINUTES;
        $this->sendTelegramPayload(
            $chatId,
            "🔑 Parolni tiklash kodi: <code>{$code}</code>\n\nKod {$minutes} daqiqa amal qiladi. Uni hech kimga bermang.",
            $cfg,
            $keyboard
        );
    }

    /** Kuryerga zakaz biriktirilganda yoki buyurtma Tayyor bo'lganda Telegram orqali xabar yuborish. */
    public static function notifyCourierTelegram(Order $order, string $event = 'assigned'): void
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return;
        }
        $order->loadMissing(['items', 'courier']);
        $subs = self::loadTelegramSubscribers();
        $chatIds = [];

        if ($order->courier) {
            $cid = $subs['couriers'][(string) $order->courier->id] ?? null;
            if (! $cid) {
                $tail = self::phoneTail($order->courier->phone);
                if ($tail !== '' && ! empty($subs['phones'][$tail])) {
                    $cid = (string) $subs['phones'][$tail];
                }
            }
            if ($cid) {
                $chatIds[] = (string) $cid;
            }
        } elseif ($order->delivery_type === 'delivery') {
            $couriers = User::query()->where('is_courier', true)->get();
            foreach ($couriers as $c) {
                $cid = $subs['couriers'][(string) $c->id] ?? null;
                if (! $cid) {
                    $tail = self::phoneTail($c->phone);
                    if ($tail !== '' && ! empty($subs['phones'][$tail])) {
                        $cid = (string) $subs['phones'][$tail];
                    }
                }
                if ($cid) {
                    $chatIds[] = (string) $cid;
                }
            }
        }

        $chatIds = array_values(array_unique($chatIds));
        if (empty($chatIds)) {
            return;
        }

        $headline = match ($event) {
            'ready' => '✅ <b>Buyurtma tayyor! Kassadan oling</b>',
            'new' => '🆕 <b>Yangi bo‘sh buyurtma! Birinchi bo‘lib qabul qiling</b>',
            default => '🛵 <b>Sizga yangi buyurtma biriktirildi!</b>',
        };
        $text = self::formatCourierOrderText($order, $headline);

        foreach ($chatIds as $cid) {
            try {
                Http::withoutVerifying()->timeout(6)->post("https://api.telegram.org/bot{$cfg['bot_token']}/sendMessage", [
                    'chat_id' => $cid,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => true,
                ]);
            } catch (\Throwable $e) {
                // ignore
            }
        }
    }

    /** Holat o'zgarganda botga ulangan mijozga avtomatik xabar yuborish ('ready' faqat kuryerga boradi). */
    public static function notifyCustomerTelegramStatus(Order $order): void
    {
        if ($order->status === 'ready') {
            return;
        }
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return;
        }
        $subs = self::loadTelegramSubscribers();
        $chatIds = [];
        if (! empty($subs['orders'][$order->order_number])) {
            $chatIds[] = (string) $subs['orders'][$order->order_number];
        }
        $tail = self::phoneTail($order->customer_phone);
        if ($tail !== '' && ! empty($subs['phones'][$tail])) {
            $chatIds[] = (string) $subs['phones'][$tail];
        }
        $chatIds = array_values(array_unique($chatIds));
        if (empty($chatIds)) {
            return;
        }
        $text = "🔔 <b>Buyurtma holati yangilandi!</b>\n\n".self::formatOrderStatusText($order);
        $markup = self::trackingMiniAppButton($order->order_number);
        foreach ($chatIds as $cid) {
            try {
                Http::withoutVerifying()->timeout(6)->post("https://api.telegram.org/bot{$cfg['bot_token']}/sendMessage", [
                    'chat_id' => $cid,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                    'reply_markup' => json_encode($markup, JSON_UNESCAPED_UNICODE),
                ]);
            } catch (\Throwable $e) {
                // ignore
            }
        }
    }

    /** Yetkazib berish narxi qo'lda o'zgartirilganda mijozga Telegram orqali xabar yuborish. */
    public static function notifyCustomerTelegramDeliveryFee(Order $order): bool
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return false;
        }
        $subs = self::loadTelegramSubscribers();
        $chatIds = [];
        if (! empty($subs['orders'][$order->order_number])) {
            $chatIds[] = (string) $subs['orders'][$order->order_number];
        }
        $tail = self::phoneTail($order->customer_phone);
        if ($tail !== '' && ! empty($subs['phones'][$tail])) {
            $chatIds[] = (string) $subs['phones'][$tail];
        }
        $chatIds = array_values(array_unique($chatIds));
        if (empty($chatIds)) {
            return false;
        }
        $feeText = (float) $order->delivery_fee > 0
            ? number_format((float) $order->delivery_fee, 0, '.', ' ')." so'm"
            : 'Bepul';
        $totalText = number_format((float) $order->total, 0, '.', ' ')." so'm";
        $lines = [
            "🚚 <b>Buyurtma #{$order->order_number} yetkazib berish narxi yangilandi</b>",
        ];
        if (! empty($order->address)) {
            $lines[] = "📍 Manzil: {$order->address}";
        }
        $lines[] = "Yetkazib berish: <b>{$feeText}</b>";
        $lines[] = "💰 <b>Yangi jami summa: {$totalText}</b>";
        $text = implode("\n", $lines);
        $sent = false;
        foreach ($chatIds as $cid) {
            try {
                $res = Http::withoutVerifying()->timeout(8)->post("https://api.telegram.org/bot{$cfg['bot_token']}/sendMessage", [
                    'chat_id' => $cid,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                ]);
                if ($res->successful() && (bool) $res->json('ok')) {
                    $sent = true;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        return $sent;
    }

    private function sendTelegramPhoto(string $chatId, string $photoPath, string $caption, array $cfg, ?array $replyMarkup = null): bool
    {
        try {
            $payload = [
                'chat_id' => $chatId,
                'caption' => $caption,
                'parse_mode' => 'HTML',
            ];
            if ($replyMarkup !== null) {
                $payload['reply_markup'] = json_encode($replyMarkup, JSON_UNESCAPED_UNICODE);
            }
            $res = Http::withoutVerifying()->timeout(8)
                ->attach('photo', (string) @file_get_contents($photoPath), basename($photoPath))
                ->post("https://api.telegram.org/bot{$cfg['bot_token']}/sendPhoto", $payload);

            return $res->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function sendTelegramPayload(string $chatId, string $text, array $cfg, ?array $replyMarkup = null): bool
    {
        try {
            $body = [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ];
            if ($replyMarkup !== null) {
                $body['reply_markup'] = $replyMarkup;
            }
            $res = Http::withoutVerifying()->timeout(6)->post("https://api.telegram.org/bot{$cfg['bot_token']}/sendMessage", $body);

            return $res->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function notifyTelegramOrderAlert(Order $order, string $action): void
    {
        $cfg = self::telegramSettings();
        if (! $cfg['enabled'] || ! $cfg['bot_token'] || ! $cfg['chat_id']) {
            return;
        }

        $order->loadMissing('items');
        $itemsText = $order->items->map(function ($it) {
            $sum = number_format((float) $it->total, 0, '.', ' ');

            return "• {$it->product_name} × {$it->quantity} — {$sum} so'm";
        })->implode("\n");

        $total = number_format((float) $order->total, 0, '.', ' ');
        $actor = auth()->user()?->name ?? 'Admin';
        $title = $action === 'deleted'
            ? "🗑 <b>OGOHLANTIRISH: Buyurtma #{$order->order_number} O‘CHIRILDI!</b>"
            : "⚠️ <b>OGOHLANTIRISH: Buyurtma #{$order->order_number} BEKOR QILINDI!</b>";

        $lines = [
            $title,
            "👤 Mijoz: <b>{$order->customer_name}</b> ({$order->customer_phone})",
            "🧑‍💼 Kim bajardi: <b>{$actor}</b>",
            "\n<b>Mahsulotlar:</b>\n{$itemsText}",
            "\n💰 <b>Summa: {$total} so'm</b>",
        ];

        $this->sendTelegramText(implode("\n", $lines), $cfg);
    }

    private function notifyCustomerOrderPlaced(Order $order): void
    {
        $cfg = self::telegramSettings();
        if (! $cfg['bot_token']) {
            return;
        }

        $subs = self::loadTelegramSubscribers();
        $tail = self::phoneTail($order->customer_phone);
        $chatId = ($tail !== '' && ! empty($subs['phones'][$tail])) ? (string) $subs['phones'][$tail] : '';
        if ($chatId === '') {
            return;
        }

        $subs['orders'][$order->order_number] = $chatId;
        self::saveTelegramSubscribers($subs);

        $trackUrl = self::trackingMiniAppUrl($order->order_number);
        $text = "✅ <b>Buyurtma #{$order->order_number} qabul qilindi.</b>\n\n"
            .self::formatOrderStatusText($order)
            ."\n\nKuzatish havolasi: {$trackUrl}";

        $this->sendTelegramPayload($chatId, $text, $cfg, self::trackingMiniAppButton($order->order_number));
    }

    private function notifyTelegramNewOrder(Order $order): void
    {
        $cfg = self::telegramSettings();
        if (! $cfg['enabled'] || ! $cfg['bot_token'] || ! $cfg['chat_id']) {
            Log::warning('Yangi buyurtma Telegramga yuborilmadi: bot sozlamalari to‘liq emas.', [
                'order' => $order->order_number,
                'enabled' => (bool) $cfg['enabled'],
                'token' => $cfg['bot_token'] !== '',
                'chat' => $cfg['chat_id'] !== '',
            ]);

            return;
        }

        $safeItem = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $itemsText = $order->items->map(function ($it) use ($safeItem) {
            $sum = number_format((float) $it->total, 0, '.', ' ');

            return '• '.$safeItem($it->product_name).' × '.$safeItem($it->quantity).' — '.$sum." so'm";
        })->implode("\n");

        $total = number_format((float) $order->total, 0, '.', ' ');
        $deliv = $order->delivery_type === 'delivery' ? '🚚 Yetkazib berish' : '🏪 Olib ketish';
        $pay = $order->payment_method === 'cash' ? 'Naqd' : ucfirst((string) $order->payment_method);

        $safe = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $lines = [
            '🆕 <b>Yangi buyurtma #'.$safe($order->order_number).'</b>',
            '👤 Mijoz: <b>'.$safe($order->customer_name).'</b>',
            '📞 Telefon: '.$safe($order->customer_phone),
            $deliv.' · 💳 '.$safe($pay),
        ];
        if ($order->address) {
            $lines[] = '📍 Manzil: '.$safe($order->address);
        }
        if ($order->latitude && $order->longitude) {
            $lines[] = '🗺 Xarita: https://yandex.com/maps/?pt='.$safe($order->longitude).','.$safe($order->latitude).'&z=17&l=map';
        }
        if ($order->scheduled_at) {
            $lines[] = '🗓 Oldindan buyurtma: '.$order->scheduled_at->format('d.m.Y H:i');
        }
        if ($order->note) {
            $lines[] = '💬 Izoh: '.$safe($order->note);
        }
        $lines[] = "\n<b>Mahsulotlar:</b>\n{$itemsText}";
        if ($order->discountTotal() > 0) {
            $lines[] = "\n🎁 Chegirma: −".number_format($order->discountTotal(), 0, '.', ' ')." so'm".($order->promo_code ? ' ('.$safe($order->promo_code).')' : '');
        }
        $lines[] = "\n💰 <b>Jami: {$total} so'm</b>";

        $this->sendTelegramText(implode("\n", $lines), $cfg);
    }

    private function sendTelegramText(string $text, array $cfg): bool
    {
        try {
            $payload = [
                'chat_id' => $cfg['chat_id'] ?: '7197398807',
                'text' => $text,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ];
            $res = Http::withoutVerifying()->timeout(12)->post(
                "https://api.telegram.org/bot{$cfg['bot_token']}/sendMessage",
                $payload
            );
            if ((! $res->successful() || ! $res->json('ok')) && str_contains((string) $res->json('description'), 'parse')) {
                unset($payload['parse_mode']);
                $payload['text'] = trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $res = Http::withoutVerifying()->timeout(12)->post(
                    "https://api.telegram.org/bot{$cfg['bot_token']}/sendMessage",
                    $payload
                );
            }
            if (! $res->successful() || ! $res->json('ok')) {
                Log::warning('Telegram xabari yuborilmadi.', [
                    'status' => $res->status(),
                    'description' => $res->json('description'),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Telegram xabari yuborilmadi.', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
