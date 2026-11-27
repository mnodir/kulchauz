<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        $recentUsers = User::latest()->take(5)->get();
        $usersCount = User::count();

        $orders = Order::with(['items', 'courier'])
            ->latest()
            ->get();
        $ordersCount = Order::count();

        $couriers = User::where('is_courier', true)
            ->withCount('courierOrders')
            ->orderBy('name')
            ->get();

        $productsCount = Schema::hasTable('products') ? Product::count() : 0;
        $revenue = Order::where('status', 'completed')->sum('total');

        $today = today();
        $yesterday = today()->subDay();

        $todayOrdersCount = Order::whereDate('created_at', $today)->count();
        $yesterdayOrdersCount = Order::whereDate('created_at', $yesterday)->count();
        $newOrdersCount = Order::where('status', 'new')->count();
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        $yesterdayRevenue = Order::whereDate('created_at', $yesterday)
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $weeklyOrders = collect(range(6, 0))->map(function ($daysAgo) {
            return Order::whereDate('created_at', today()->subDays($daysAgo))->count();
        })->values();

        return view('dashboard', compact(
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
            'weeklyOrders'
        ));
    }
}