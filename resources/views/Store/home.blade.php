
@extends('layouts.store')

@section('title', 'StockFlow - Fashion Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/store/products.css') }}">
@endpush

@section('content')

{{-- ================================
    HERO SECTION
================================ --}}
<section class="store-hero">

    <div class="container">

        <div class="hero-content">

            <span>NEW COLLECTION 2026</span>

            <h1>
                Discover Your
                <br>
                Unique Style
            </h1>

            <p>
                Explore our latest fashion collections
                and find your perfect look.
            </p>

            <a href="{{ route('store.products.index') }}" class="hero-btn">
                SHOP NOW
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


{{-- ================================
    CATEGORIES
================================ --}}
<section class="store-section" id="categories">

    <div class="container">

        <div class="section-heading">

            <span>EXPLORE</span>

            <h2>Shop By Category</h2>

            <p>Discover our popular categories</p>

        </div>

        <div class="row g-4">

            @forelse(($categories ?? collect()) as $category)

                <div class="col-md-4 col-lg-2">

                    <a href="{{ route('store.categories.show', $category->id) }}"
                       class="category-card">

                        @php
                            $categoryImage = $category->getFirstMediaUrl('category-images');
                        @endphp

                        @if($categoryImage)

                            <img
                                src="{{ $categoryImage }}"
                                alt="{{ $category->name }}"
                                loading="lazy">

                        @else

                            <div class="category-placeholder">
                                <i class="bi bi-grid"></i>
                            </div>

                        @endif

                        <h5>{{ $category->name }}</h5>

                    </a>

                </div>

            @empty

                <div class="col-12 text-center">
                    <p>No categories available yet.</p>
                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- ================================
    LATEST PRODUCTS
================================ --}}
<section class="store-section latest-section shop-page">

    <div class="container">

        <div class="section-heading shop-heading">

            <span>OUR COLLECTION</span>

            <h2>Latest Products</h2>

            <p>Check out our newest arrivals</p>

        </div>

        <div class="products-header">

            <h4>Our Products</h4>

            <span>
                {{ $products->count() }} Products Found
            </span>

        </div>

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card">

                        {{-- Product Image --}}
                        <div class="product-image">

                            <a href="{{ route('store.products.show', $product->id) }}"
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
                                    </div>

                                @endif

                            </a>

                        </div>

                        {{-- Product Information --}}
                        <div class="product-info">

                            <h5>{{ $product->name }}</h5>

                            @if($product->category)

                                <span class="product-category">
                                    {{ $product->category->name }}
                                </span>

                            @endif

                            <p class="product-price">
                                {{ number_format($product->price, 2) }}
                            </p>

                            <div class="product-quantity">

                                <i class="bi bi-box-seam"></i>

                                <span>
                                    Stock: {{ $product->quantity }}
                                </span>

                            </div>

                            {{-- Product Actions --}}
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

                                        <i class="bi bi-cart-plus"></i>

                                        {{ $product->quantity > 0 ? 'Add to Cart' : 'Out of Stock' }}

                                    </button>

                                </form>

                                <a
                                    href="{{ route('store.products.show', $product->id) }}"
                                    class="product-btn">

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

                        <h4>No Products Available</h4>

                        <p>
                            There are no products available at the moment.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        {{-- View All Products --}}
        <div class="text-center mt-5">

            <a href="{{ route('store.products.index') }}"
               class="hero-btn">

                VIEW ALL PRODUCTS
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>

</section>


{{-- ================================
    SHOP BY COLLECTION
================================ --}}
<section class="store-section collections-section">

    <div class="container">

        <div class="section-heading">

            <span>EXPLORE MORE</span>

            <h2>Shop By Collection</h2>

            <p>
                Find your style in our exclusive collections
            </p>

        </div>

        <div class="row g-4">

            @forelse($collections as $collection)

                <div class="col-md-4">

                    <a href="{{ route('store.products.index') }}"
                       class="collection-card">

                        @php
                            $collectionProduct = $collection->products
                                ->first(fn($product) => $product->hasMedia('product-images'));

                            $collectionImage = $collectionProduct
                                ? $collectionProduct->getFirstMediaUrl('product-images')
                                : null;
                        @endphp

                        @if($collectionImage)

                            <img
                                src="{{ $collectionImage }}"
                                alt="{{ $collection->name }}"
                                loading="lazy">

                        @else

                            <div class="collection-placeholder">
                                <i class="bi bi-stars"></i>
                            </div>

                        @endif

                        <div class="collection-overlay">

                            <span>DISCOVER COLLECTION</span>

                            <h3>{{ $collection->name }}</h3>

                            <span class="collection-link">
                                EXPLORE NOW
                                <i class="bi bi-arrow-right"></i>
                            </span>

                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12 text-center">

                    <p>No collections available yet.</p>

                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- ================================
    BEST SELLERS
================================ --}}
<section class="store-section best-sellers-section shop-page">

    <div class="container">

        <div class="section-heading shop-heading">

            <span>POPULAR RIGHT NOW</span>

            <h2>Best Sellers</h2>

            <p>
                Our customers' favorite products
            </p>

        </div>

        <div class="row g-4">

            @forelse($bestSellers as $product)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card">

                        {{-- Product Image --}}
                        <div class="product-image">

                            <a href="{{ route('store.products.show', $product->id) }}"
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
                                    </div>

                                @endif

                            </a>

                            <span class="best-seller-badge">
                                <i class="bi bi-fire"></i>
                                BEST SELLER
                            </span>

                        </div>

                        {{-- Product Information --}}
                        <div class="product-info">

                            <h5>{{ $product->name }}</h5>

                            @if($product->category)

                                <span class="product-category">
                                    {{ $product->category->name }}
                                </span>

                            @endif

                            <p class="product-price">
                                {{ number_format($product->price, 2) }}
                            </p>

                            <div class="product-quantity">

                                <i class="bi bi-box-seam"></i>

                                <span>
                                    Stock: {{ $product->quantity }}
                                </span>

                            </div>

                            {{-- Product Actions --}}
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

                                        <i class="bi bi-cart-plus"></i>

                                        {{ $product->quantity > 0 ? 'Add to Cart' : 'Out of Stock' }}

                                    </button>

                                </form>

                                <a
                                    href="{{ route('store.products.show', $product->id) }}"
                                    class="product-btn">

                                    <i class="bi bi-eye"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-products">

                        <i class="bi bi-fire"></i>

                        <h4>No Best Sellers Yet</h4>

                        <p>
                            Popular products will appear here once customers start ordering.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        <div class="text-center mt-5">

            <a href="{{ route('store.products.index') }}"
               class="hero-btn">

                EXPLORE ALL PRODUCTS
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>

</section>

@endsection
