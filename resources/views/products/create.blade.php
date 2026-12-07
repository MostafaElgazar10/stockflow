
@extends('layout.main')

@section('page-title', 'Add Product')
@section('page-description', 'Create a new product in your inventory')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products/create.css') }}">
@endpush

@section('content')

<div class="container create-product-page">

    <div class="page-header">
        <h2>Add New Product</h2>
        <p>Create a new product in your inventory.</p>
    </div>

    <x-alert type="danger" :message="$errors->first()" />

    <div class="card product-form-card">
        <div class="card-body">

            <form
                action="{{ route('products.store') }}"
                method="POST"
                enctype="multipart/form-data"
                id="createProductForm"
            >
                @csrf

                <div class="row g-3">

                    {{-- Product Name --}}
                    <div class="col-md-6">
                        <x-input
                            type="text"
                            name="name"
                            label="Product Name"
                            :value="old('name')"
                            placeholder="Enter product name"
                            required
                        />
                    </div>

                    {{-- Main Category --}}
                    <div class="col-md-6">

                        @php
                            $selectedCategoryId = old('category_id');
                            $selectedParentId = old('parent_category_id');
                            $selectedSubcategoryId = null;

                            foreach ($categories as $parent) {
                                if (
                                    !$selectedParentId &&
                                    (string) $selectedCategoryId === (string) $parent->id
                                ) {
                                    $selectedParentId = $parent->id;
                                }

                                foreach ($parent->children as $child) {
                                    if ((string) $child->id === (string) $selectedCategoryId) {
                                        if (!$selectedParentId) {
                                            $selectedParentId = $parent->id;
                                        }

                                        if ((string) $selectedParentId === (string) $parent->id) {
                                            $selectedSubcategoryId = $child->id;
                                        }
                                    }
                                }
                            }
                        @endphp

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

                        @error('category_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <input
                        type="hidden"
                        name="category_id"
                        id="categoryId"
                        value="{{ old('category_id') }}"
                    >

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="4"
                            placeholder="Enter product description"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Colors --}}
                    <div class="col-12">

                        <label class="form-label">Product Colors</label>

                        <div class="row g-3">
                            @forelse($colors as $color)
                                <div class="col-md-3 col-6">
                                    <label class="color-option d-flex align-items-center gap-2 p-2 border rounded">

                                        <input
                                            type="checkbox"
                                            name="colors[]"
                                            value="{{ $color->id }}"
                                            class="form-check-input product-color-checkbox"
                                            @checked(in_array($color->id, old('colors', [])))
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
                                    <p class="text-muted">No colors available.</p>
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

                        <div class="row g-3">
                            @forelse($sizes as $size)
                                <div class="col-md-2 col-4">
                                    <label class="size-option d-flex align-items-center gap-2 p-2 border rounded">

                                        <input
                                            type="checkbox"
                                            name="sizes[]"
                                            value="{{ $size->id }}"
                                            class="form-check-input product-size-checkbox"
                                            @checked(in_array($size->id, old('sizes', [])))
                                        >

                                        <span>{{ $size->name }}</span>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted">No sizes available.</p>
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
                            :value="old('price')"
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
                            value="{{ old('quantity', 0) }}"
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
                            <option value="1" @selected((string) old('is_active', '1') === '1')>
                                Active
                            </option>

                            <option value="0" @selected((string) old('is_active', '1') === '0')>
                                Inactive
                            </option>
                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Product Images - Spatie --}}
                    <div class="col-12">

                        <label class="form-label">Product Images</label>

                        <input
                            type="file"
                            name="images[]"
                            id="productImages"
                            class="form-control @error('images') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >

                        <small class="text-muted">
                            You can upload up to 10 images. Maximum 2MB per image.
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
                            Save Product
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
    <script src="{{ asset('js/products/create.js') }}?v={{ filemtime(public_path('js/products/create.js')) }}" defer></script>
@endpush
