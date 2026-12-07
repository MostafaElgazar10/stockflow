
@extends('layout.main')

@section('page-title', 'Edit Product')
@section('page-description', 'Update your product information')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products/edit.css') }}">
@endpush

@section('content')

@php
    $currentCategory = $product->category;

    $selectedCategoryId = old('category_id', $product->category_id);

    $selectedParentId = old(
        'parent_category_id',
        $currentCategory
            ? ($currentCategory->parent_id ?? $currentCategory->id)
            : ''
    );

    $selectedSubcategoryId = null;

    foreach ($categories as $parent) {
        foreach ($parent->children as $child) {
            if ((string) $child->id === (string) $selectedCategoryId) {
                $selectedSubcategoryId = $child->id;
                break 2;
            }
        }
    }

    $selectedColors = old('colors', $product->colors->pluck('id')->toArray());
    $selectedSizes = old('sizes', $product->sizes->pluck('id')->toArray());
    $selectedMediaIds = old('delete_media', []);
@endphp

<div class="container create-product-page edit-product-page">

    <div class="page-header">
        <h2>Edit Product</h2>
        <p>Update your product information.</p>
    </div>

    <x-alert type="danger" :message="$errors->first()" />

    <div class="card product-form-card">
        <div class="card-body">

            <form
                action="{{ route('products.update', $product->id) }}"
                method="POST"
                enctype="multipart/form-data"
                id="editProductForm"
            >
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Product Name --}}
                    <div class="col-md-6">
                        <x-input
                            type="text"
                            name="name"
                            label="Product Name"
                            :value="old('name', $product->name)"
                            placeholder="Enter product name"
                            required
                        />
                    </div>

                    {{-- Main Category --}}
                    <div class="col-md-6">

                        <label class="form-label">Main Category</label>

                        <select
                            name="parent_category_id"
                            id="parentCategory"
                            class="form-select @error('parent_category_id') is-invalid @enderror"
                        >
                            <option value="">Select Main Category</option>

                            @foreach($categories as $parent)
                                <option
                                    value="{{ $parent->id }}"
                                    @selected((string) $selectedParentId === (string) $parent->id)
                                >
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('parent_category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Subcategory --}}
                    <div class="col-md-6">

                        <label class="form-label">Subcategory</label>

                        <select
                            id="subcategory"
                            class="form-select @error('category_id') is-invalid @enderror"
                            {{ $selectedParentId ? '' : 'disabled' }}
                        >
                            <option value="">Select Subcategory</option>

                            @foreach($categories as $parent)
                                @foreach($parent->children as $child)
                                    <option
                                        value="{{ $child->id }}"
                                        data-parent="{{ $parent->id }}"
                                        @selected((string) $selectedSubcategoryId === (string) $child->id)
                                    >
                                        {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>

                        <small class="text-muted" id="subcategoryHelp">
                            Select a main category first.
                        </small>

                        <input
                            type="hidden"
                            name="category_id"
                            id="categoryId"
                            value="{{ $selectedCategoryId }}"
                        >

                        @error('category_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-12">

                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="4"
                            placeholder="Enter product description"
                        >{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Colors --}}
                    <div class="col-12">

                        <label class="form-label">Product Colors</label>

                        <input type="hidden" name="colors_present" value="1">

                        <div class="row g-3">
                            @forelse($colors as $color)
                                <div class="col-md-3 col-6">

                                    <label class="color-option d-flex align-items-center gap-2 p-2 border rounded">

                                        <input
                                            type="checkbox"
                                            name="colors[]"
                                            value="{{ $color->id }}"
                                            class="form-check-input product-color-checkbox"
                                            @checked(in_array($color->id, $selectedColors))
                                        >

                                        <span
                                            class="color-circle"
                                            style="background-color: {{ $color->hex_code ?? '#cccccc' }}"
                                        ></span>

                                        <span>{{ $color->name }}</span>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted mb-0">No colors available.</p>
                                </div>
                            @endforelse
                        </div>

                        <small class="text-muted d-block mt-2">
                            Select up to 4 colors.
                        </small>

                        @error('colors')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @error('colors.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Sizes --}}
                    <div class="col-12">

                        <label class="form-label">Product Sizes</label>

                        <input type="hidden" name="sizes_present" value="1">

                        <div class="row g-3">
                            @forelse($sizes as $size)
                                <div class="col-md-2 col-4">

                                    <label class="size-option d-flex align-items-center gap-2 p-2 border rounded">

                                        <input
                                            type="checkbox"
                                            name="sizes[]"
                                            value="{{ $size->id }}"
                                            class="form-check-input product-size-checkbox"
                                            @checked(in_array($size->id, $selectedSizes))
                                        >

                                        <span>{{ $size->name }}</span>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted mb-0">No sizes available.</p>
                                </div>
                            @endforelse
                        </div>

                        <small class="text-muted d-block mt-2">
                            Select the available sizes for this product.
                        </small>

                        @error('sizes')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @error('sizes.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="col-md-6">
                        <x-input
                            type="number"
                            name="price"
                            label="Price"
                            id="productPrice"
                            :value="old('price', $product->price)"
                            min="0"
                            step="0.01"
                            placeholder="Enter price"
                            required
                        />
                    </div>

                    {{-- Quantity --}}
                    <div class="col-md-6">

                        <label for="productQuantity" class="form-label">
                            Product Quantity
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            id="productQuantity"
                            class="form-control @error('quantity') is-invalid @enderror"
                            value="{{ old('quantity', $product->quantity) }}"
                            min="0"
                            step="1"
                            required
                        >

                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Status --}}
                    <div class="col-md-6">

                        <label class="form-label">Product Status</label>

                        <select
                            name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror"
                            required
                        >
                            <option
                                value="1"
                                @selected((string) old('is_active', $product->is_active) === '1')
                            >
                                Active
                            </option>

                            <option
                                value="0"
                                @selected((string) old('is_active', $product->is_active) === '0')
                            >
                                Inactive
                            </option>
                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Current Spatie Images --}}
                    <div class="col-12">

                        <label class="form-label">Current Images</label>

                        <div class="existing-images">

                            @forelse($product->getMedia('product-images') as $media)

                                <label class="existing-image-item">

                                    <img
                                        src="{{ $media->getUrl() }}"
                                        alt="{{ $product->name }}"
                                    >

                                    <span>
                                        <input
                                            type="checkbox"
                                            name="delete_media[]"
                                            value="{{ $media->id }}"
                                            @checked(in_array($media->id, $selectedMediaIds))
                                        >

                                        Delete Image
                                    </span>

                                </label>

                            @empty

                                <p class="text-muted">No images available.</p>

                            @endforelse

                        </div>

                        @error('delete_media')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @error('delete_media.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Add New Images --}}
                    <div class="col-12">

                        <label class="form-label">Add New Images</label>

                        <input
                            type="file"
                            name="images[]"
                            id="productImages"
                            class="form-control @error('images') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >

                        <small class="text-muted">
                            You can upload up to 10 new images. Maximum 2MB per image.
                        </small>

                        @error('images')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @error('images.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <div id="imagePreview" class="image-preview"></div>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 form-buttons">

                        <x-button type="submit" variant="primary">
                            Update Product
                        </x-button>

                        <x-button
                            type="button"
                            variant="secondary"
                            onclick="window.location='{{ route('products.index') }}'"
                        >
                            Cancel
                        </x-button>

                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')

    <script src="{{ asset('js/products/edit.js') }}?v={{ filemtime(public_path('js/products/edit.js')) }}" defer></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const colorCheckboxes = document.querySelectorAll('.product-color-checkbox');
            const maxColors = 4;

            function updateColorSelection() {
                const checkedColors = document.querySelectorAll(
                    '.product-color-checkbox:checked'
                );

                colorCheckboxes.forEach(function (checkbox) {
                    checkbox.disabled =
                        checkedColors.length >= maxColors && !checkbox.checked;
                });
            }

            colorCheckboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', updateColorSelection);
            });

            updateColorSelection();

        });
    </script>

@endpush
