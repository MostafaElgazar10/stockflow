<?php

namespace App\Http\Controllers;


use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Display products with filters.
     */
    public function index(Request $request)
    {
        $products = $this->filterProducts($request)
            ->with([
                'category.parent',
                'colors',
                'sizes',
                'media',
            ])
            ->latest()
            ->paginate(7)
            ->withQueryString();

        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        $sizes = Size::orderBy('name')->get();

        return view('products.index', compact(
            'products',
            'parentCategories',
            'sizes'
        ));
    }

    /**
     * Filter products.
     */
    private function filterProducts(Request $request)
    {
        $query = Product::query();

        // Product search
        if ($request->filled('product_search')) {
            $search = $request->product_search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Main category filter
        if ($request->filled('parent_category')) {
            $parentId = $request->parent_category;

            $categoryIds = Category::where('parent_id', $parentId)
                ->pluck('id')
                ->push((int) $parentId);

            $query->whereIn('category_id', $categoryIds);
        }

        // Subcategory filter
        if ($request->filled('subcategory')) {
            $query->where('category_id', $request->subcategory);
        }

        // Size filter
        if ($request->filled('size')) {
            $sizeId = $request->size;

            $query->whereHas('sizes', function ($q) use ($sizeId) {
                $q->where('sizes.id', $sizeId);
            });
        }

        // Minimum price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Maximum price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Product status
       
// Product status
if ($request->filled('status')) {
    if ($request->status === '1') {
        $query->where('is_active', true);
    } elseif ($request->status === '0') {
        $query->where('is_active', false);
    }
}


        return $query;
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->orderBy('name')
            ->get();

        $colors = Color::orderBy('name')->get();
        $sizes = Size::orderBy('name')->get();

        return view('products.create', compact(
            'categories',
            'colors',
            'sizes'
        ));
    }

    /**
     * Store a new product.
     */
    public function store(ProductRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            // Determine category
            $categoryId = $data['category_id']
                ?? $data['parent_category_id']
                ?? null;

            $product = Product::create([
                'name'        => $data['name'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'quantity'    => $data['quantity'],
                'category_id' => $categoryId,
                'is_active'   => $data['is_active'],
            ]);

            // Sync colors
            $product->colors()->sync($data['colors'] ?? []);

            // Sync sizes
            $product->sizes()->sync($data['sizes'] ?? []);

            // Upload images using Spatie Media Library
            if (!empty($data['images'])) {
                foreach ($data['images'] as $image) {
                    $product
                        ->addMedia($image)
                        ->toMediaCollection('product-images');
                }
            }
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Product $product)
    {
        $product->load([
            'category.parent',
            'colors',
            'sizes',
            'media',
        ]);

        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->orderBy('name')
            ->get();

        $colors = Color::orderBy('name')->get();
        $sizes = Size::orderBy('name')->get();

        return view('products.edit', compact(
            'product',
            'categories',
            'colors',
            'sizes'
        ));
    }

    /**
     * Update product.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data, $product) {

            // Keep current category if category fields were not submitted
            $categoryId = $product->category_id;

            if (array_key_exists('parent_category_id', $data)
                || array_key_exists('category_id', $data)) {

                $categoryId = $data['category_id']
                    ?? $data['parent_category_id']
                    ?? null;
            }

            // Update product information
            $product->update([
                'name'        => $data['name'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'quantity'    => $data['quantity'],
                'category_id' => $categoryId,
                'is_active'   => $data['is_active'],
            ]);

            // Update colors only when the form submitted this field
            if ($request->has('colors_present') || $request->has('colors')) {
                $product->colors()->sync($data['colors'] ?? []);
            }

            // Update sizes only when the form submitted this field
            if ($request->has('sizes_present') || $request->has('sizes')) {
                $product->sizes()->sync($data['sizes'] ?? []);
            }

            // Delete selected Spatie media images
            $deleteMediaIds = $request->input('delete_media', []);

            if (!empty($deleteMediaIds)) {
                $mediaItems = $product->media()
                    ->where('collection_name', 'product-images')
                    ->whereIn('id', $deleteMediaIds)
                    ->get();

                foreach ($mediaItems as $media) {
                    $media->delete();
                }
            }

            // Upload new images using Spatie
            if (!empty($data['images'])) {
                foreach ($data['images'] as $image) {
                    $product
                        ->addMedia($image)
                        ->toMediaCollection('product-images');
                }
            }
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete product.
     */
    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {

            // Delete all Spatie images belonging to this product
            $product->clearMediaCollection('product-images');

            // Delete old ProductImage records and their files, if any remain
            foreach ($product->productImages as $oldImage) {
                if ($oldImage->image) {
                    Storage::disk('public')->delete($oldImage->image);
                }

                $oldImage->delete();
            }

            // Delete old MorphImage records, if any remain
            $product->morphImages()->delete();

            // Detach many-to-many relations
            $product->colors()->detach();
            $product->sizes()->detach();

            // Delete product
            $product->delete();
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
