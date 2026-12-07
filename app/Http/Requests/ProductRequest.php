<?php

namespace App\Http\Requests;


use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            // Product information
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            // Product colors (maximum 4)
            'colors' => [
                'nullable',
                'array',
                'max:4',
            ],

            'colors.*' => [
                'integer',
                'distinct',
                'exists:colors,id',
            ],

            // Product sizes
            'sizes' => [
                'nullable',
                'array',
            ],

            'sizes.*' => [
                'integer',
                'distinct',
                'exists:sizes,id',
            ],

            // Product status
            'is_active' => [
                'required',
                'boolean',
            ],

            // Categories
            'parent_category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            // New images - Spatie Media Library
            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Existing Spatie media selected for deletion
            'delete_media' => [
                'nullable',
                'array',
            ],

            'delete_media.*' => [
                'integer',
                'distinct',
                'exists:media,id',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                $parentId = $this->input('parent_category_id');
                $categoryId = $this->input('category_id');

                if (!$parentId) {
                    return;
                }

                $parent = Category::find($parentId);

                if (!$parent) {
                    return;
                }

                // Main category must be a root category
                if ($parent->parent_id !== null) {
                    $validator->errors()->add(
                        'parent_category_id',
                        'The selected main category is invalid.'
                    );

                    return;
                }

                // Selected category must be the parent itself
                // or one of its direct children.
                if ($categoryId) {

                    $category = Category::find($categoryId);

                    if (!$category) {
                        return;
                    }

                    $validCategory =
                        (int) $category->id === (int) $parent->id ||
                        (int) $category->parent_id === (int) $parent->id;

                    if (!$validCategory) {
                        $validator->errors()->add(
                            'category_id',
                            'The selected subcategory does not belong to the selected main category.'
                        );
                    }
                }
            },
        ];
    }
}
