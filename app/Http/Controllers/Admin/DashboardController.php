<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'revenue' => (float) Order::where('status', '!=', Order::STATUS_CANCELLED)->sum('total'),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', Order::STATUS_PENDING)->count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
        ];

        $lowStockVariants = ProductVariant::with('product')
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity')
            ->take(6)
            ->get();

        $lowStockProducts = Product::where('is_active', true)
            ->whereDoesntHave('variants')
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->take(6)
            ->get();

        $recentOrders = Order::with(['user', 'items'])
            ->latest('placed_at')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'lowStockVariants',
            'lowStockProducts',
            'recentOrders'
        ));
    }
}
