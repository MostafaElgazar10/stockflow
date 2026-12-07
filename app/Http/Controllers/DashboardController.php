<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
   
public function index()
{
    $totalProducts = Product::count();

    $totalCategories = Category::count();

    $totalStock = Product::sum('quantity');

    $lowStock = Product::where('quantity', '<=', 5)->count();

    // Latest products
    $recentProducts = Product::latest()
        ->take(5)
        ->get();

    // Low stock products
    $lowStockProducts = Product::where('quantity', '<=', 5)
        ->orderBy('quantity')
        ->take(5)
        ->get();

    return view('dashboard.index', compact(
        'totalProducts',
        'totalCategories',
        'totalStock',
        'lowStock',
        'recentProducts',
        'lowStockProducts'
    ));
}


    
}
