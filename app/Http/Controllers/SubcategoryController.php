<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    // ==========================================
    // Display All Subcategories
    // ==========================================
    public function index()
    {
        $subcategories = Category::with('media')
            ->whereNotNull('parent_id')
            ->withCount('products')
            ->latest()
            ->paginate(10);

        return view('subcategories.index', compact('subcategories'));
    }

    // ==========================================
    // Show Create Form
    // ==========================================
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('subcategories.create', compact('parentCategories'));
    }

    // ==========================================
    // Store New Subcategory
    // ==========================================
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'parent_id' => 'required|exists:categories,id',

            'images' => 'nullable|array|max:10',

            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);

        // Make sure parent is a main category
        $parent = Category::whereNull('parent_id')
            ->find($validated['parent_id']);

        if (!$parent) {
            return back()
                ->withErrors([
                    'parent_id' => 'Please select a main category.'
                ])
                ->withInput();
        }

        // Remove images from category data
        unset($validated['images']);

        // Create subcategory
        $subcategory = Category::create($validated);

        // Upload images to Spatie Media Library
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $subcategory
                    ->addMedia($image)
                    ->toMediaCollection('category-images');
            }
        }

        return redirect()
            ->route('subcategories.index')
            ->with('success', 'Subcategory created successfully.');
    }

    // ==========================================
    // Show Edit Form
    // ==========================================
    public function edit(Category $subcategory)
    {
        // Make sure this is a subcategory
        abort_if(!$subcategory->parent_id, 404);

        $subcategory->load('media');

        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('subcategories.edit', compact(
            'subcategory',
            'parentCategories'
        ));
    }

    // ==========================================
    // Update Subcategory
    // ==========================================
    public function update(Request $request, Category $subcategory)
    {
        // Make sure this is a subcategory
        abort_if(!$subcategory->parent_id, 404);

        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'parent_id' => 'required|exists:categories,id',

            'images' => 'nullable|array|max:10',

            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'delete_images' => 'nullable|array',

            'delete_images.*' => 'integer',

        ]);

        // Make sure parent is a main category
        $parent = Category::whereNull('parent_id')
            ->find($validated['parent_id']);

        if (!$parent) {
            return back()
                ->withErrors([
                    'parent_id' => 'Please select a main category.'
                ])
                ->withInput();
        }

        // Remove image fields from category data
        unset($validated['images'], $validated['delete_images']);

        // Update subcategory
        $subcategory->update($validated);

        // Delete selected images from Media Library
        $deleteImages = $request->input('delete_images', []);

        if (!empty($deleteImages)) {

            $imagesToDelete = $subcategory
                ->getMedia('category-images')
                ->whereIn('id', $deleteImages);

            foreach ($imagesToDelete as $image) {
                $image->delete();
            }
        }

        // Upload new images
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $subcategory
                    ->addMedia($image)
                    ->toMediaCollection('category-images');
            }
        }

        return redirect()
            ->route('subcategories.index')
            ->with('success', 'Subcategory updated successfully.');
    }

    // ==========================================
    // Delete Subcategory
    // ==========================================
    public function destroy(Category $subcategory)
    {
        // Make sure this is a subcategory
        abort_if(!$subcategory->parent_id, 404);

        // Prevent deletion if it has products
        if ($subcategory->products()->exists()) {

            return redirect()
                ->route('subcategories.index')
                ->with('error', 'Cannot delete subcategory because it has products.');
        }

        // Prevent deletion if it has children
        if ($subcategory->children()->exists()) {

            return redirect()
                ->route('subcategories.index')
                ->with('error', 'Cannot delete subcategory because it has child categories.');
        }

        // Delete images from Media Library
        $subcategory->clearMediaCollection('category-images');

        // Delete subcategory
        $subcategory->delete();

        return redirect()
            ->route('subcategories.index')
            ->with('success', 'Subcategory deleted successfully.');
    }
}
