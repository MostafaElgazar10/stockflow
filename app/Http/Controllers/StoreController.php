<?php

namespace App\Http\Controllers;



use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    // ==========================================
    // Store Home Page
    // ==========================================
    public function index()
    {
        // Main Categories
        $categories = Category::with('media')
            ->whereNull('parent_id')
            ->latest()
            ->take(6)
            ->get();

        // Latest Active Products
        $products = Product::with([
            'media',
            'category',
            'colors',
            'sizes',
        ])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        // Shop By Collection (Tags)
        $collections = Tag::with([
            'products' => function ($query) {
                $query->where('is_active', true)
                    ->with('media');
            }
        ])
            ->whereHas('products', function ($query) {
                $query->where('is_active', true);
            })
            ->latest()
            ->take(3)
            ->get();

        // Best Sellers
        $validSales = function ($query) {
            $query->whereHas('order', function ($orderQuery) {
                $orderQuery->where('status', '!=', 'cancelled');
            });
        };

        $bestSellers = Product::with([
            'media',
            'category',
        ])
            ->where('is_active', true)
            ->whereHas('orderItems', $validSales)
            ->withSum([
                'orderItems as total_sold' => $validSales
            ], 'quantity')
            ->orderByDesc('total_sold')
            ->take(8)
            ->get();

        return view('store.home', compact(
            'categories',
            'products',
            'collections',
            'bestSellers'
        ));
    }

    // ==========================================
    // Show Category Details
    // ==========================================
    public function showCategory(Category $category)
    {
        $category->load([
            'media',
            'children.media',
        ]);

        $categoryIds = collect([$category->id])
            ->merge($category->children->pluck('id'));

        $products = Product::with([
            'media',
            'category',
            'colors',
        ])
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('store.categories.show', compact(
            'category',
            'products'
        ));
    }

    // ==========================================
    // Show All Store Products
    // ==========================================
    public function products(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'category' => 'nullable|integer|exists:categories,id',
        ]);

        // Main Categories and Children
        $categories = Category::with([
            'media',
            'children.media',
        ])
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        // Products Query
        $products = Product::with([
            'media',
            'category',
            'colors',
            'sizes',
        ])
            ->where('is_active', true)

            ->when(!empty($validated['search']), function ($query) use ($validated) {
                $query->where(
                    'name',
                    'LIKE',
                    '%' . $validated['search'] . '%'
                );
            })

            ->when(!empty($validated['category']), function ($query) use ($validated) {

                $category = Category::with('children')
                    ->find($validated['category']);

                if ($category) {
                    $categoryIds = collect([$category->id])
                        ->merge($category->children->pluck('id'));

                    $query->whereIn('category_id', $categoryIds);
                }
            })

            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('store.products.index', compact(
            'products',
            'categories'
        ));
    }

    // ==========================================
    // Show Product Details
    // ==========================================
    public function show($id)
    {
        $product = Product::with([
            'media',
            'category',
            'colors',
            'sizes',
        ])->findOrFail($id);

        return view('store.products.show', compact('product'));
    }
}
