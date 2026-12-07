
@extends('layouts.store')

@section('title', $category->name . ' - StockFlow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store/categories.css') }}">
@endpush

@section('content')

{{-- Breadcrumb --}}
<section class="category-breadcrumb">
    <div class="container">
        <a href="{{ route('store.home') }}">Home</a>
        <i class="bi bi-chevron-right"></i>
        <span>{{ $category->name }}</span>
    </div>
</section>

{{-- Category Header --}}
<section class="category-header">
    <div class="container">
        <div class="category-header-content">

            <div class="category-header-text">
                <span class="category-label">EXPLORE COLLECTION</span>

                <h1>{{ $category->name }}</h1>

                @if($category->description)
                    <p>{{ $category->description }}</p>
                @else
                    <p>
                        Explore our {{ $category->name }} collection
                        and discover your perfect style.
                    </p>
                @endif

                <a href="#category-products" class="category-shop-btn">
                    EXPLORE PRODUCTS
                    <i class="bi bi-arrow-down"></i>
                </a>
            </div>

            {{-- Category Image - Spatie --}}
       {{-- Category Images Slider --}}
{{-- Category Images Slider --}}
<div class="category-header-image">

    @php
        $categoryImages = $category->getMedia('category-images');
        $categorySliderId = 'category-main-slider-' . $category->id;
    @endphp

    @if($categoryImages->isNotEmpty())

        <div class="category-image-slider" id="{{ $categorySliderId }}">

            {{-- Images --}}
            <div class="category-slider-viewport">

                <div class="category-slider-track">

                    @foreach($categoryImages as $index => $image)

                        <div class="category-slider-slide">

                            <img
                                src="{{ $image->getUrl() }}"
                                alt="{{ $category->name }} - Image {{ $index + 1 }}"
                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                            >

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- Dots Outside Image --}}
            @if($categoryImages->count() > 1)

                <div class="category-slider-dots">

                    @foreach($categoryImages as $index => $image)

                        <button
                            type="button"
                            class="category-slider-dot {{ $index === 0 ? 'active' : '' }}"
                            data-category-slide-to="{{ $index }}"
                            aria-label="Go to image {{ $index + 1 }}"
                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                        ></button>

                    @endforeach

                </div>

                {{-- Counter --}}
                <span class="category-slider-counter">
                    <span data-category-current>1</span>
                    /
                    {{ $categoryImages->count() }}
                </span>

            @endif

        </div>

    @else

        <div class="category-header-placeholder">
            <i class="bi bi-grid"></i>
        </div>

    @endif

</div>
        </div>
    </div>
</section>

{{-- Subcategories --}}
@if($category->children->isNotEmpty())

<section class="store-section subcategories-section">
    <div class="container">

        <div class="section-heading">
            <span>DISCOVER MORE</span>
            <h2>Explore Subcategories</h2>
            <p>Find exactly what you are looking for</p>
        </div>

        <div class="row g-4">

            @foreach($category->children as $subcategory)

                <div class="col-6 col-md-4 col-lg-3">

                    <a
                        href="{{ route('store.categories.show', $subcategory->id) }}"
                        class="subcategory-card"
                    >

                        <div class="subcategory-image">

                            {{-- Subcategory Image - Spatie --}}
                            @if($subcategory->getFirstMediaUrl('category-images'))

                                <img
                                    src="{{ $subcategory->getFirstMediaUrl('category-images') }}"
                                    alt="{{ $subcategory->name }}"
                                    loading="lazy"
                                >

                            @else

                                <div class="subcategory-placeholder">
                                    <i class="bi bi-grid"></i>
                                </div>

                            @endif

                            <div class="subcategory-overlay">
                                <span>EXPLORE</span>
                                <i class="bi bi-arrow-up-right"></i>
                            </div>

                        </div>

                        <h5>{{ $subcategory->name }}</h5>

                    </a>

                </div>

            @endforeach

        </div>

    </div>
</section>

@endif

{{-- Category Products --}}
<section
    class="store-section category-products-section"
    id="category-products"
>

    <div class="container">

        <div class="section-heading">
            <span>OUR COLLECTION</span>
            <h2>{{ $category->name }} Products</h2>
            <p>Discover our latest products in this collection</p>
        </div>

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="category-product-card">

                  
@php
    $productImages = $product->getMedia('product-images');
    $sliderId = 'product-slider-' . $product->id;
@endphp

<div class="category-product-image">

    @if($productImages->isNotEmpty())

        <div class="product-slider" id="{{ $sliderId }}">

            <a href="{{ route('store.products.show', $product->id) }}"
               class="product-slider-link">

                @foreach($productImages as $index => $image)

                    <img
                        src="{{ $image->getUrl() }}"
                        alt="{{ $product->name }} - Image {{ $index + 1 }}"
                        class="product-slide {{ $index === 0 ? 'active' : '' }}"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                    >

                @endforeach

            </a>

            @if($productImages->count() > 1)

                <button type="button"
                        class="slider-arrow slider-prev"
                        aria-label="Previous image"
                        data-slider-prev>
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button type="button"
                        class="slider-arrow slider-next"
                        aria-label="Next image"
                        data-slider-next>
                    <i class="bi bi-chevron-right"></i>
                </button>

                <div class="slider-dots">

                    @foreach($productImages as $index => $image)

                        <button
                            type="button"
                            class="slider-dot {{ $index === 0 ? 'active' : '' }}"
                            data-slide-to="{{ $index }}"
                            aria-label="Go to image {{ $index + 1 }}">
                        </button>

                    @endforeach

                </div>

                <span class="slider-counter">
                    1 / {{ $productImages->count() }}
                </span>

            @endif

        </div>

    @else

        <div class="product-placeholder">
            <i class="bi bi-image"></i>
        </div>

    @endif

</div>


                        <div class="category-product-info">

                            <h5>{{ $product->name }}</h5>

                            <p class="category-product-price">
                                {{ number_format($product->price, 2) }}
                            </p>

                            <div class="category-product-stock">
                                <i class="bi bi-box-seam"></i>
                                <span>Stock: {{ $product->quantity }}</span>
                            </div>

                            <div class="category-product-actions">

                                <form
                                    action="{{ route('cart.add', $product->id) }}"
                                    method="POST"
                                >

                                    @csrf

                                    <input
                                        type="hidden"
                                        name="quantity"
                                        value="1"
                                    >

                                    <button
                                        type="submit"
                                        class="category-add-cart"
                                    >
                                        <i class="bi bi-cart-plus"></i>
                                        Add to Cart
                                    </button>

                                </form>

                                <a
                                    href="{{ route('store.products.show', $product->id) }}"
                                    class="category-view-btn"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="category-empty-state">
                        <i class="bi bi-bag-x"></i>
                        <h4>No Products Available</h4>
                        <p>There are no products in this category yet.</p>

                        <a href="{{ route('store.home') }}">
                            Back to Store
                        </a>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($products->hasPages())

            <div class="d-flex justify-content-center mt-5">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</section>

@push('scripts')
    <script src="{{ asset('js/store/show.js') }}"></script>
@endpush


@endsection
