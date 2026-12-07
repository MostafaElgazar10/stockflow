
@extends('layouts.store')

@section('title', $product->name . ' - StockFlow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store/product-details.css') }}">
@endpush

@section('content')

@php
    $productImages = $product->getMedia('product-images');
    $carouselId = 'productCarousel-' . $product->id;
    $firstColor = $product->colors->first();
    $firstSize = $product->sizes->first();
@endphp

{{-- Breadcrumb --}}
<section class="product-breadcrumb">
    <div class="container">
        <a href="{{ route('store.home') }}">Home</a>
        <i class="bi bi-chevron-right"></i>
        <span>{{ $product->category?->name ?? 'Products' }}</span>
        <i class="bi bi-chevron-right"></i>
        <span class="current">{{ $product->name }}</span>
    </div>
</section>

<section class="product-details-section">
    <div class="container">

        <div class="row g-5">

            {{-- =====================================
                 PRODUCT GALLERY
            ====================================== --}}
            <div class="col-lg-7">

                <div class="product-gallery">

                    @if($productImages->isNotEmpty())

                        {{-- Main Carousel --}}
                        <div id="{{ $carouselId }}"
                             class="carousel slide product-main-carousel"
                             data-bs-ride="false"
                             data-bs-touch="true"
                             data-bs-interval="false">

                            <div class="carousel-inner">

                                @foreach($productImages as $index => $image)

                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">

                                        <div class="product-main-image">

                                            <img
                                                src="{{ $image->getUrl() }}"
                                                alt="{{ $product->name }} - Image {{ $index + 1 }}"
                                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                            >

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                      

                            {{-- Image Counter --}}
                            @if($productImages->count() > 1)

                                <span class="gallery-image-count">
                                    {{ $productImages->count() }} Photos
                                </span>

                            @endif

                        </div>

                        {{-- Thumbnail Gallery --}}
                        @if($productImages->count() > 1)

                            <div class="product-thumbnails">

                                @foreach($productImages as $index => $image)

                                    <button
                                        type="button"
                                        class="product-thumbnail {{ $index === 0 ? 'active' : '' }}"
                                        data-bs-target="#{{ $carouselId }}"
                                        data-bs-slide-to="{{ $index }}"
                                        aria-label="View image {{ $index + 1 }}"
                                        aria-current="{{ $index === 0 ? 'true' : 'false' }}">

                                        <img
                                            src="{{ $image->getUrl() }}"
                                            alt="{{ $product->name }} thumbnail {{ $index + 1 }}"
                                            loading="lazy">

                                    </button>

                                @endforeach

                            </div>

                        @endif

                    @else

                        <div class="product-main-image product-no-image">
                            <i class="bi bi-image"></i>
                            <span>No Image Available</span>
                        </div>

                    @endif

                </div>

            </div>


            {{-- =====================================
                 PRODUCT INFORMATION
            ====================================== --}}
            <div class="col-lg-5">

                <div class="product-details-info">

                    {{-- Category --}}
                    <div class="product-category-label">
                        <i class="bi bi-grid"></i>
                        {{ $product->category?->name ?? 'Uncategorized' }}
                    </div>

                    {{-- Product Name --}}
                    <h1 class="product-title">
                        {{ $product->name }}
                    </h1>

                    {{-- Price --}}
                    <div class="product-price">
                        <span>{{ number_format($product->price, 2) }}</span>
                        <small>EGP</small>
                    </div>

                    <div class="product-divider"></div>

                    {{-- Description --}}
                    <div class="product-description">

                        <h5>Product Description</h5>

                        <p>
                            {{ $product->description ?: 'No description available for this product.' }}
                        </p>

                    </div>

                    {{-- Stock --}}
                    <div class="product-stock-wrapper">

                        @if($product->quantity > 0)

                            <span class="product-stock in-stock">
                                <i class="bi bi-check-circle-fill"></i>
                                In Stock
                            </span>

                            <span class="stock-quantity">
                                {{ $product->quantity }} items available
                            </span>

                        @else

                            <span class="product-stock out-of-stock">
                                <i class="bi bi-x-circle-fill"></i>
                                Out Of Stock
                            </span>

                        @endif

                    </div>


                    {{-- =====================================
                         ADD TO CART FORM
                    ====================================== --}}

                    @if($product->quantity > 0)

                        <form action="{{ route('cart.add', $product->id) }}"
                              method="POST"
                              class="product-cart-form">

                            @csrf

                            {{-- Colors --}}
                            @if($product->colors->isNotEmpty())

                                <div class="product-option-group">

                                    <div class="option-heading">
                                        <label>Color</label>

                                        <span id="selected-color-name">
                                            {{ $firstColor?->name }}
                                        </span>
                                    </div>

                                    <div class="product-color-options">

                                        @foreach($product->colors as $color)

                                            <input
                                                type="radio"
                                                class="color-radio"
                                                name="color_id"
                                                id="color_{{ $color->id }}"
                                                value="{{ $color->id }}"
                                                data-color-name="{{ $color->name }}"
                                                @checked((string) old('color_id', $firstColor?->id) === (string) $color->id)
                                                required>

                                            <label
                                                for="color_{{ $color->id }}"
                                                class="color-option"
                                                title="{{ $color->name }}">

                                                <span style="background-color: {{ $color->hex_code ?? '#cccccc' }}"></span>

                                            </label>

                                        @endforeach

                                    </div>

                                    @error('color_id')
                                        <small class="text-danger d-block mt-2">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            @endif


                            {{-- Sizes --}}
                            @if($product->sizes->isNotEmpty())

                                <div class="product-option-group">

                                    <div class="option-heading">
                                        <label>Size</label>
                                    </div>

                                    <div class="product-size-options">

                                        @foreach($product->sizes as $size)

                                            <input
                                                type="radio"
                                                name="size_id"
                                                id="size_{{ $size->id }}"
                                                value="{{ $size->id }}"
                                                @checked((string) old('size_id', $firstSize?->id) === (string) $size->id)
                                                required>

                                            <label for="size_{{ $size->id }}">
                                                {{ $size->name }}
                                            </label>

                                        @endforeach

                                    </div>

                                    @error('size_id')
                                        <small class="text-danger d-block mt-2">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                </div>

                            @endif


                            {{-- Quantity --}}
                            <div class="product-option-group">

                                <label class="quantity-label" for="product-quantity">
                                    Quantity
                                </label>

                                <div class="quantity-control">

                                    <button type="button"
                                            class="quantity-btn"
                                            id="decrease-quantity"
                                            aria-label="Decrease quantity">
                                        <i class="bi bi-dash"></i>
                                    </button>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="product-quantity"
                                        value="{{ old('quantity', 1) }}"
                                        min="1"
                                        max="{{ $product->quantity }}"
                                        required>

                                    <button type="button"
                                            class="quantity-btn"
                                            id="increase-quantity"
                                            aria-label="Increase quantity">
                                        <i class="bi bi-plus"></i>
                                    </button>

                                </div>

                                @error('quantity')
                                    <small class="text-danger d-block mt-2">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- Add To Cart --}}
                            <button type="submit" class="add-to-cart-btn">

                                <i class="bi bi-bag-plus"></i>

                                <span>Add To Cart</span>

                            </button>

                        </form>

                    @else

                        <button class="add-to-cart-btn disabled" disabled>
                            <i class="bi bi-x-circle"></i>
                            Out Of Stock
                        </button>

                    @endif


                    {{-- Additional Information --}}
                    <div class="product-extra-info">

                        <div class="extra-info-item">
                            <i class="bi bi-truck"></i>

                            <div>
                                <strong>Delivery</strong>
                                <span>Fast and reliable delivery</span>
                            </div>
                        </div>

                        <div class="extra-info-item">
                            <i class="bi bi-shield-check"></i>

                            <div>
                                <strong>Secure Shopping</strong>
                                <span>Safe and secure checkout</span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // QUANTITY CONTROL
    // =====================================

    const quantityInput = document.getElementById('product-quantity');

    const decreaseBtn = document.getElementById('decrease-quantity');

    const increaseBtn = document.getElementById('increase-quantity');

    if (quantityInput && decreaseBtn && increaseBtn) {

        const min = Number(quantityInput.min) || 1;

        const max = Number(quantityInput.max) || 1;

        function updateQuantity(value) {

            let quantity = Number(value);

            if (!Number.isFinite(quantity)) {
                quantity = min;
            }

            quantity = Math.max(min, Math.min(max, Math.floor(quantity)));

            quantityInput.value = quantity;

            decreaseBtn.disabled = quantity <= min;

            increaseBtn.disabled = quantity >= max;
        }

        decreaseBtn.addEventListener('click', function () {

            updateQuantity(Number(quantityInput.value) - 1);

        });

        increaseBtn.addEventListener('click', function () {

            updateQuantity(Number(quantityInput.value) + 1);

        });

        quantityInput.addEventListener('input', function () {

            if (this.value !== '') {
                updateQuantity(this.value);
            }

        });

        quantityInput.addEventListener('blur', function () {

            updateQuantity(this.value);

        });

        updateQuantity(quantityInput.value);
    }


    // =====================================
    // COLOR NAME
    // =====================================

    const colorRadios = document.querySelectorAll('.color-radio');

    const selectedColorName = document.getElementById('selected-color-name');

    colorRadios.forEach(function (radio) {

        radio.addEventListener('change', function () {

            if (this.checked && selectedColorName) {

                selectedColorName.textContent = this.dataset.colorName;

            }

        });

    });


    // =====================================
    // BOOTSTRAP CAROUSEL THUMBNAILS
    // =====================================

    document.querySelectorAll('.product-main-carousel').forEach(function (carousel) {

        carousel.addEventListener('slid.bs.carousel', function (event) {

            const index = event.to;

            const gallery = carousel.closest('.product-gallery');

            const thumbnails = gallery.querySelectorAll('.product-thumbnail');

            thumbnails.forEach(function (thumbnail, i) {

                thumbnail.classList.toggle('active', i === index);

                thumbnail.setAttribute(
                    'aria-current',
                    i === index ? 'true' : 'false'
                );

            });

        });

    });

});
</script>

@endpush
