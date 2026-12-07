
@extends('layout.main')

@section('page-title', 'Products')
@section('page-description', 'Manage your store products')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products/index.css') }}">
@endpush

@section('content')

<div class="container-fluid products-page">

    {{-- Header --}}
    <div class="products-header">
        <div>
            <h2>Products List</h2>
            <p>Manage your store products</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Add Product
        </a>
    </div>

    {{-- Alerts --}}
    <x-alert type="success" :message="session('success')" />
    <x-alert type="danger" :message="session('error')" />

    {{-- Filters --}}
    <div class="card filter-card">

        <div class="card-header">
            <h5>Find Products</h5>
            <p>Search by product name, category, or price range.</p>
        </div>

        <div class="card-body">

            <form action="{{ route('products.index') }}" method="GET">

                <div class="row g-3">

                    {{-- Product Search --}}
                    <div class="col-md-4">
                        <label class="form-label">Product Name</label>

                        <input
                            type="text"
                            name="product_search"
                            class="form-control"
                            placeholder="Search product..."
                            value="{{ request('product_search') }}"
                        >
                    </div>

                    {{-- Parent Category --}}
                    <div class="col-md-4">
                        <label class="form-label">Parent Category</label>

                        <select name="parent_category" id="parent_category" class="form-select">
                            <option value="">All Parent Categories</option>

                            @foreach($parentCategories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(request('parent_category') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Subcategory --}}
                    <div class="col-md-4">
                        <label class="form-label">Subcategory</label>

                        <select name="subcategory" id="subcategory" class="form-select">
                            <option value="">All Subcategories</option>

                            @foreach($parentCategories as $parent)
                                @foreach($parent->children as $child)
                                    <option
                                        value="{{ $child->id }}"
                                        data-parent="{{ $parent->id }}"
                                        @selected(request('subcategory') == $child->id)
                                    >
                                        {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    {{-- Minimum Price --}}
                    <div class="col-md-4">
                        <label class="form-label">Minimum Price</label>

                        <input
                            type="number"
                            name="min_price"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ request('min_price') }}"
                            placeholder="Minimum price"
                        >
                    </div>

                    {{-- Maximum Price --}}
                    <div class="col-md-4">
                        <label class="form-label">Maximum Price</label>

                        <input
                            type="number"
                            name="max_price"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ request('max_price') }}"
                            placeholder="Maximum price"
                        >
                    </div>

                    {{-- Status --}}
                    <div class="col-md-4">
                        <label class="form-label">Product Status</label>

                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>

                            <option value="1" @selected(request('status') === '1')>
                                Active
                            </option>

                            <option value="0" @selected(request('status') === '0')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    {{-- Filter Actions --}}
                    <div class="col-md-4 filter-actions">
                        <button type="submit" class="btn btn-primary">
                            Search
                        </button>

                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Products Table --}}
    <div class="card products-card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Products</h5>

            <span class="badge bg-primary">
                {{ $products->total() }} Products
            </span>
        </div>

        <div class="card-body">

            <div class="products-table-wrapper">

                <x-table
                    :headers="[
                        'ID',
                        'Image',
                        'Product',
                        'Category',
                        'Price',
                        'Product Colors',
                        'Product Sizes',
                        'Quantity',
                        'Total',
                        'Status',
                        'Actions'
                    ]"
                    class="align-middle products-table"
                >

                    @forelse($products as $product)

                        <tr>

                            {{-- ID --}}
                            <td>{{ $product->id }}</td>

                            {{-- Spatie Images --}}
                            <td>
                                <div class="product-images">

                                    @forelse($product->getMedia('product-images')->take(2) as $media)

                                        <img
                                            src="{{ $media->getUrl() }}"
                                            class="product-image"
                                            alt="{{ $product->name }}"
                                        >

                                    @empty

                                        <span class="no-image">No Image</span>

                                    @endforelse

                                </div>
                            </td>

                            {{-- Product --}}
                            <td>
                                <span class="product-name">
                                    {{ $product->name }}
                                </span>
                            </td>

                            {{-- Category --}}
                            <td>
                                <div class="category-info">

                                    @if($product->category)

                                        @if($product->category->parent)

                                            <span class="category-parent">
                                                {{ $product->category->parent->name }}
                                            </span>

                                            <span class="category-child">
                                                {{ $product->category->name }}
                                            </span>

                                        @else

                                            <span class="category-parent">
                                                {{ $product->category->name }}
                                            </span>

                                        @endif

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif

                                </div>
                            </td>

                            {{-- Price --}}
                            <td>
                                {{ number_format($product->price, 2) }}
                            </td>

                            {{-- Colors --}}
                            <td>
                                <div class="product-colors">

                                    @forelse($product->colors as $color)

                                        <span class="product-color-item">

                                            <span
                                                class="product-color-circle"
                                                style="background-color: {{ $color->hex_code ?? '#cccccc' }}"
                                                title="{{ $color->name }}"
                                            ></span>

                                            {{ $color->name }}

                                        </span>

                                    @empty

                                        <span class="no-colors">No Colors</span>

                                    @endforelse

                                </div>
                            </td>

                            {{-- Sizes --}}
                            <td>
                                <div class="product-sizes">

                                    @forelse($product->sizes as $size)

                                        <span class="product-size-item">
                                            {{ $size->name }}
                                        </span>

                                    @empty

                                        <span class="no-sizes">No Sizes</span>

                                    @endforelse

                                </div>
                            </td>

                            {{-- Quantity --}}
                            <td>
                                <strong>{{ $product->quantity }}</strong>
                            </td>

                            {{-- Total --}}
                            <td class="total-price">
                                {{ number_format($product->price * $product->quantity, 2) }}
                            </td>

                            {{-- Status --}}
                            <td>

                                @if($product->is_active)

                                    <span class="badge bg-success">
                                        Active
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="{{ route('products.edit', $product->id) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <x-button type="submit" variant="danger" size="sm">
                                            Delete
                                        </x-button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="text-center py-4">
                                No products found.
                            </td>
                        </tr>

                    @endforelse

                </x-table>

            </div>

            {{-- Pagination --}}
            <div class="products-pagination">
                {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/products/index.js') }}"></script>
@endpush
