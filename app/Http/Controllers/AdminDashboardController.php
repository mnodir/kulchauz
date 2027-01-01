<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\KitchenController;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use App\Services\AdminInsights;
use App\Services\OrderDiscounts;
use App\Services\SiteBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index(Request $request, AdminInsights $insights, OrderDiscounts $discounts, KitchenController $kitchen, SiteBackup $backup)
    {
        $users = User::latest()->paginate(10);
        $recentUsers = User::latest()->take(5)->get();
        $usersCount = User::count();

        $branches = OrderController::branches();
        $activeBranch = $insights->selectedBranch($request);
        $branchOrders = fn () => $insights->scopeToBranch(Order::query(), $activeBranch);

        $orders = $branchOrders()->with(['items', 'courier', 'review'])
            ->latest()
            ->get();
        $ordersCount = $branchOrders()->count();

        $couriers = User::where('is_courier', true)
            ->withCount('courierOrders')
            ->orderBy('name')
            ->get();

        $productsCount = Schema::hasTable('products') ? Product::count() : 0;
        $revenue = $branchOrders()->where('status', 'completed')->sum('total');

        $today = today();
        $yesterday = today()->subDay();

        $todayOrdersCount = $branchOrders()->whereDate('created_at', $today)->count();
        $yesterdayOrdersCount = $branchOrders()->whereDate('created_at', $yesterday)->count();
        $newOrdersCount = $branchOrders()->where('status', 'new')->count();
        $todayRevenue = $branchOrders()->whereDate('created_at', $today)
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        $yesterdayRevenue = $branchOrders()->whereDate('created_at', $yesterday)
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $weeklyOrders = collect(range(6, 0))->map(function ($daysAgo) use ($branchOrders) {
            return $branchOrders()->whereDate('created_at', today()->subDays($daysAgo))->count();
        })->values();

        $finance = $insights->finance($orders);
        $customerCards = $insights->customers($orders, $users->getCollection()->merge($recentUsers)->unique('id'));
        $notifications = $insights->notifications($orders);

        $promoCodes = PromoCode::query()
            ->withCount(['orders as usages_count' => fn ($query) => $query->where('status', '!=', 'cancelled')])
            ->latest('id')
            ->get();
        $loyalty = $discounts->loyaltySettings();
        $loyaltyIssued = (int) Order::query()->where('status', 'completed')->sum('bonus_earned');
        $loyaltySpent = (int) Order::query()->where('status', '!=', 'cancelled')->sum('bonus_used');

        $kitchenBoard = $kitchen->board($insights, $activeBranch);
        $siteBackups = $backup->all();

        return view('dashboard', compact(
            'kitchenBoard',
            'promoCodes',
            'loyalty',
            'loyaltyIssued',
            'loyaltySpent',
            'users',
            'recentUsers',
            'usersCount',
            'orders',
            'ordersCount',
            'couriers',
            'productsCount',
            'revenue',
            'todayOrdersCount',
            'yesterdayOrdersCount',
            'newOrdersCount',
            'todayRevenue',
            'yesterdayRevenue',
            'weeklyOrders',
            'branches',
            'activeBranch',
            'finance',
            'customerCards',
            'notifications',
            'siteBackups'
        ));
    }
}
