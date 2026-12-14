<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CollectionBand;
use App\Models\HeroSlide;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'products'       => Product::count(),
            'activeProducts' => Product::where('status', 1)->count(),
            'categories'     => Category::count(),
            'slides'         => HeroSlide::count(),
            'bands'          => CollectionBand::count(),
            'lowStock'       => Product::where('status', 1)->where('quantity', '<=', 5)->count(),
            'recent'         => Product::orderByDesc('updated_at')->limit(6)->get(),

            // Orders placed through the storefront checkout.
            'orders'         => Order::count(),
            'pendingOrders'  => Order::where('status', 'pending')->count(),
            'revenue'        => (int) Order::whereNotIn('status', ['cancelled'])->sum('amount'),
            'recentOrders'   => Order::orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
