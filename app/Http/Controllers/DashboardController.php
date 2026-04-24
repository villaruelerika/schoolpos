<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalProducts' => Product::count(),
            'totalCategories' => Product::distinct('category')->count('category'),
            'totalSales' => 0,
            'lowStockItems' => Product::where('stock', '<=', 10)->count(),
            'recentProducts' => Product::latest()->take(5)->get(),
        ]);
    }
}
