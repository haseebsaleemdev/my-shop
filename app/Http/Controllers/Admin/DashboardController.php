<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $totalProducts = Product::count();
        $onSaleCount = Product::active()->onSale()->count();
        $lowStockProducts = Product::where('stock', '<=', 10)->orderBy('stock')->take(6)->get();
        $activeCoupons = Coupon::where('is_active', true)->count();

        $recentOrders = Order::with('items')->latest()->take(8)->get();

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'todayOrders',
            'totalProducts',
            'onSaleCount',
            'lowStockProducts',
            'activeCoupons',
            'recentOrders',
            'statusCounts'
        ));
    }
}
