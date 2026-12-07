
@extends('layouts.store')

@section('title', 'Shop All Products')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store/products.css') }}">
@endpush

@section('content')

<section class="shop-page">
    <div class="container">

        {{-- Page Heading --}}
        <div class="shop-heading">
            <span>DISCOVER YOUR STYLE</span>
            <h1>Our Collection</h1>
            <p>Explore our carefully selected fashion collection</p>
        </div>

        <div class="row g-4 shop-layout">

            {{-- Sidebar --}}
            <aside class="col-lg-3">

                <div class="shop-sidebar">

                    <div class="sidebar-heading">
                        <div>
                            <span>REFINE YOUR SEARCH</span>
                            <h4>Filters</h4>
                        </div>
                        <i class="bi bi-sliders"></i>
                    </div>

                    <form id="shop-filter-form"
                          action="{{ route('store.products.index') }}"
                          method="GET">

                        {{-- Search --}}
                        <div class="filter-group">

                            <label class="filter-title">
                                Search Products
                            </label>

                            <div class="sidebar-search">
                                <i class="bi bi-search"></i>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="What are you looking for?"
                                    value="{{ request('search') }}">
                            </div>

                        </div>

                        <div class="sidebar-divider"></div>

                        {{-- Categories --}}
                        <div class="filter-group">

                            <label class="filter-title">
                                Categories
                            </label>

                            <select name="category" class="form-select">

                                <option value="">
                                    All Categories
                                </option>

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected(request('category') == $category->id)>
                                        {{ $category->name }}
                                    </option>

                                    @if($category->children->isNotEmpty())

                                        <optgroup label="{{ $category->name }} Subcategories">

                                            @foreach($category->children as $subcategory)

                                                <option
                                                    value="{{ $subcategory->id }}"
                                                    @selected(request('category') == $subcategory->id)>
                                                    — {{ $subcategory->name }}
                                                </option>

                                            @endforeach

                                        </optgroup>

                                    @endif

                                @endforeach

                            </select>

                        </div>

                        <div class="sidebar-divider"></div>

                        {{-- Buttons --}}
                        <button type="submit" class="filter-submit">
                            <i class="bi bi-funnel"></i>
                            Apply Filters
                        </button>

                        @if(request()->filled('search') || request()->filled('category'))

                            <a href="{{ route('store.products.index') }}"
                               id="clear-shop-filters"
                               class="filter-reset">

                                <i class="bi bi-arrow-counterclockwise"></i>
                                Clear All Filters

                            </a>

                        @endif

                    </form>

                </div>

                {{-- Sidebar Note --}}
                <div class="sidebar-note">
                    <i class="bi bi-truck"></i>

                    <div>
                        <strong>Find Your Style</strong>
                        <p>Discover the latest products in our collection.</p>
                    </div>
                </div>

            </aside>

            {{-- Products Section --}}
            <div class="col-lg-9">

                <div id="shop-results">

                    {{-- Products Header --}}
                    <div class="products-header">

                        <div>
                            <span class="products-eyebrow">OUR STORE</span>
                            <h4>All Products</h4>
                        </div>

                        <span class="products-count">
                            {{ $products->total() }} Products Found
                        </span>

                    </div>

                    {{-- Products Grid --}}
                    <div class="row g-4">

                        @forelse($products as $product)

                            <div class="col-6 col-md-6 col-xl-4">

                                <div class="product-card">

                                    {{-- Product Image --}}
                                    <div class="product-image">

                                        <a
                                            href="{{ route('store.products.show', $product->id) }}"
                                            class="product-image-link">

                                            @php
                                                $productImage = $product->getFirstMediaUrl('product-images');
                                            @endphp

                                            @if($productImage)

                                                <img
                                                    src="{{ $productImage }}"
                                                    alt="{{ $product->name }}"
                                                    loading="lazy">

                                            @else

                                                <div class="product-placeholder">
                                                    <i class="bi bi-image"></i>
                                                    <span>No Image Available</span>
                                                </div>

                                            @endif

                                        </a>

                                        {{-- Stock Badge --}}
                                        @if($product->quantity > 0)

                                            <span class="product-stock-badge in-stock">
                                                In Stock
                                            </span>

                                        @else

                                            <span class="product-stock-badge out-stock">
                                                Out of Stock
                                            </span>

                                        @endif

                                    </div>

                                    {{-- Product Info --}}
                                    <div class="product-info">

                                        @if($product->category)

                                            <span class="product-category">
                                                {{ $product->category->name }}
                                            </span>

                                        @endif

                                        <h5>{{ $product->name }}</h5>

                                        <p class="product-price">
                                            {{ number_format($product->price, 2) }}
                                        </p>

                                        <div class="product-quantity">
                                            <i class="bi bi-box-seam"></i>
                                            <span>{{ $product->quantity }} available</span>
                                        </div>

                                        {{-- Actions --}}
                                        <div class="product-actions">

                                            <form
                                                action="{{ route('cart.add', $product->id) }}"
                                                method="POST"
                                                class="add-to-cart-form">

                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="quantity"
                                                    value="1">

                                                <button
                                                    type="submit"
                                                    class="add-cart-btn"
                                                    @disabled($product->quantity < 1)>

                                                    <i class="bi bi-bag-plus"></i>

                                                    {{ $product->quantity > 0 ? 'Add to Cart' : 'Out of Stock' }}

                                                </button>

                                            </form>

                                            <a
                                                href="{{ route('store.products.show', $product->id) }}"
                                                class="product-btn"
                                                title="View Details">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="col-12">

                                <div class="empty-products">

                                    <i class="bi bi-search"></i>

                                    <h4>No Products Found</h4>

                                    <p>
                                        We couldn't find products matching your search.
                                    </p>

                                    <a
                                        href="{{ route('store.products.index') }}"
                                        id="empty-clear-filters">

                                        View All Products

                                    </a>

                                </div>

                            </div>

                        @endforelse

                    </div>

                    {{-- Pagination --}}
                    @if($products->hasPages())

                        <div class="shop-pagination">
                            {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>
</section>

@endsection


{{-- AJAX Scripts --}}
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const results = document.getElementById('shop-results');
    const filterForm = document.getElementById('shop-filter-form');

    if (!results || !filterForm) return;

    async function loadShopPage(url, updateHistory = true) {

        results.classList.add('shop-loading');

        try {

            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load products');
            }

            const html = await response.text();

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newResults = doc.querySelector('#shop-results');
            const newForm = doc.querySelector('#shop-filter-form');

            if (!newResults || !newForm) {
                throw new Error('Shop content not found');
            }

            results.innerHTML = newResults.innerHTML;
            filterForm.innerHTML = newForm.innerHTML;

            if (updateHistory) {
                history.pushState({}, '', url);
            }

        } catch (error) {

            console.error(error);
            window.location.href = url;

        } finally {

            results.classList.remove('shop-loading');

        }
    }

    // Search
    filterForm.addEventListener('submit', function (event) {

        event.preventDefault();

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);

        const url = filterForm.action + '?' + params.toString();

        loadShopPage(url);

    });

    // Category Change
    filterForm.addEventListener('change', function (event) {

        if (event.target.name === 'category') {
            filterForm.requestSubmit();
        }

    });

    // Clear Filters
    document.addEventListener('click', function (event) {

        const resetButton = event.target.closest(
            '#clear-shop-filters, #empty-clear-filters'
        );

        if (resetButton) {

            event.preventDefault();
            loadShopPage(resetButton.href);

            return;
        }

        // Pagination
        const paginationLink = event.target.closest(
            '#shop-results .pagination a'
        );

        if (paginationLink) {

            event.preventDefault();
            loadShopPage(paginationLink.href);

        }

    });

    // Browser Back / Forward
    window.addEventListener('popstate', function () {
        loadShopPage(window.location.href, false);
    });

});
</script>

@endpush
