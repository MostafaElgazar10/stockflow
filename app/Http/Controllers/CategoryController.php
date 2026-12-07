<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    // Display categories as a tree hierarchy
    public function index()
    {
        $allCategories = Category::with('media')
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $childrenByParent = $allCategories->groupBy('parent_id');

        $mainCategories = $allCategories
            ->whereNull('parent_id')
            ->values();

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $paginatedMainCategories = $mainCategories
            ->forPage($currentPage, $perPage)
            ->values();

        $categoryRows = [];

        $buildTree = function ($category, $depth = 0) use (
            &$buildTree,
            &$categoryRows,
            $childrenByParent
        ) {
            $children = $childrenByParent->get(
                $category->id,
                collect()
            );

            $categoryRows[] = [
                'category' => $category,
                'depth' => $depth,
            ];

            $totalProducts = (int) $category->products_count;
            $totalSubcategories = 0;

            foreach ($children as $child) {
                $childTotals = $buildTree($child, $depth + 1);

                $totalSubcategories += 1 + $childTotals['subcategories'];
                $totalProducts += $childTotals['products'];
            }

            $category->setAttribute(
                'subcategories_count',
                $totalSubcategories
            );

            $category->setAttribute(
                'products_count',
                $totalProducts
            );

            return [
                'subcategories' => $totalSubcategories,
                'products' => $totalProducts,
            ];
        };

        foreach ($paginatedMainCategories as $mainCategory) {
            $buildTree($mainCategory);
        }

        $categories = new LengthAwarePaginator(
            $paginatedMainCategories,
            $mainCategories->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('categories.index', compact(
            'categories',
            'categoryRows',
            'allCategories'
        ));
    }

    // Show create form
    public function create()
    {
        return view('categories.create');
    }

    // Store new category
    public function store(CategoryRequest $request)
    {
        $validated = $request->validated();

        unset(
            $validated['images'],
            $validated['delete_images']
        );

        $validated['parent_id'] = null;

        DB::transaction(function () use ($validated, $request) {

            $category = Category::create($validated);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $category
                        ->addMedia($image)
                        ->toMediaCollection('category-images');
                }
            }
        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Main Category created successfully.');
    }

    // Show edit form
    public function edit(Category $category)
    {
        $category->load('media');

        return view('categories.edit', compact('category'));
    }

    // Update category
    public function update(CategoryRequest $request, Category $category)
    {
        $validated = $request->validated();

        unset(
            $validated['images'],
            $validated['delete_images']
        );

        DB::transaction(function () use ($validated, $request, $category) {

            $category->update($validated);

            // Delete selected images from this category only
            $deleteImages = $request->input('delete_images', []);

            if (!empty($deleteImages)) {
                $mediaItems = $category->getMedia('category-images')
                    ->whereIn('id', $deleteImages);

                foreach ($mediaItems as $media) {
                    $media->delete();
                }
            }

            // Upload new images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $category
                        ->addMedia($image)
                        ->toMediaCollection('category-images');
                }
            }
        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    // Delete category
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Cannot delete category because it has products.');
        }

        if ($category->children()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Cannot delete category because it has subcategories.');
        }

        DB::transaction(function () use ($category) {
            $category->clearMediaCollection('category-images');
            $category->delete();
        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}