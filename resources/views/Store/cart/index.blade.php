@extends('layouts.store')

@section('title', 'Shopping Cart - StockFlow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/store/cart.css') }}">
@endpush

@section('content')

<section class="cart-section">

    <div class="container">

        {{-- Page Heading --}}
        <div class="cart-heading">
            <span>YOUR SHOPPING</span>
            <h1>Shopping Cart</h1>
            <p>Review your selected products</p>
        </div>


        {{-- Empty Cart --}}
        @if($items->isEmpty())

            <div class="empty-cart">

                <i class="bi bi-cart-x"></i>

                <h3>Your Cart Is Empty</h3>

                <p>You haven't added any products yet.</p>

                <a href="{{ route('store.home') }}"
                   class="continue-shopping">

                    Continue Shopping

                </a>

            </div>

        @else

            <div class="row g-4">

                {{-- Cart Items --}}
                <div class="col-lg-8">

                    @foreach($items as $item)

                        <div class="cart-item"
                             data-price="{{ $item->product->price }}">

                            {{-- Product Image --}}
                            <div class="cart-item-image">

                                @if($item->product->productImages->isNotEmpty())

                                    <img
                                        src="{{ asset('storage/' . $item->product->productImages->first()->image) }}"
                                        alt="{{ $item->product->name }}">

                                @else

                                    <i class="bi bi-image"></i>

                                @endif

                            </div>


                            {{-- Product Information --}}
                            <div class="cart-item-info">

                                <h5>
                                    {{ $item->product->name }}
                                </h5>

                                {{-- Selected Color --}}
                                @if($item->color)
                                    <p class="cart-item-color">
                                        Color:

                                        <span
                                            style="display:inline-block;width:12px;height:12px;border-radius:50%;border:1px solid #ccc;vertical-align:middle;background-color: {{ $item->color->hex_code ?? '#cccccc' }}"></span>

                                        {{ $item->color->name }}
                                    </p>
                                @endif

                                {{-- Selected Size --}}
                                @if($item->size)
                                    <p class="cart-item-size">
                                        Size:
                                        {{ $item->size->name }}
                                    </p>
                                @endif

                                {{-- Product Price --}}
                                <p>
                                    Price:
                                    {{ number_format($item->product->price, 2) }}
                                </p>

                                {{-- Product Subtotal --}}
                                <p class="item-subtotal">
                                    Subtotal:

                                    <span class="item-subtotal-value">
                                        {{ number_format(
                                            $item->product->price * $item->quantity,
                                            2
                                        ) }}
                                    </span>
                                </p>


                                {{-- Update Quantity --}}
                                <form
                                    action="{{ route('cart.update', $item->id) }}"
                                    method="POST"
                                    class="cart-update-form">

                                    @csrf
                                    @method('PATCH')

                                    <div class="quantity-selector">

                                        {{-- Decrease Quantity --}}
                                        <button
                                            type="button"
                                            class="quantity-btn"
                                            data-action="decrease">

                                            <i class="bi bi-dash"></i>

                                        </button>


                                        {{-- Quantity Input --}}
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            max="{{ $item->product->quantity }}"
                                            class="quantity-input"
                                            required>


                                        {{-- Increase Quantity --}}
                                        <button
                                            type="button"
                                            class="quantity-btn"
                                            data-action="increase">

                                            <i class="bi bi-plus"></i>

                                        </button>

                                    </div>


                                    {{-- Update Button --}}
                                    <button
                                        type="submit"
                                        class="update-btn">

                                        Update

                                    </button>

                                </form>


                                {{-- Remove Product --}}
                                <form
                                    action="{{ route('cart.remove', $item->id) }}"
                                    method="POST"
                                    class="remove-form">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="remove-btn"
                                        onclick="return confirm('Are you sure you want to remove this product from your cart?')">

                                        <i class="bi bi-trash"></i>
                                        Remove

                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- Cart Summary --}}
                <div class="col-lg-4">

                    <div class="cart-summary">

                        <h4>Cart Summary</h4>


                        {{-- Products Count --}}
                        <div class="summary-row">

                            <span>Products</span>

                            <span class="cart-products-count">
                                {{ $items->sum('quantity') }}
                            </span>

                        </div>


                        {{-- Subtotal --}}
                        <div class="summary-row">

                            <span>Subtotal</span>

                            <span class="cart-subtotal">
                                {{ number_format($total, 2) }}
                            </span>

                        </div>


                        {{-- Shipping --}}
                        <div class="summary-row">

                            <span>Shipping</span>

                            <span>Calculated at checkout</span>

                        </div>


                        {{-- Grand Total --}}
                        <div class="summary-row total-row">

                            <span>Total</span>

                            <strong class="cart-grand-total">
                                {{ number_format($total, 2) }}
                            </strong>

                        </div>


                        {{-- Checkout --}}
                        <a href="{{ route('checkout.index') }}"
                           class="checkout-btn">

                            Proceed To Checkout

                            <i class="bi bi-arrow-right"></i>

                        </a>

                        {{-- Continue Shopping --}}
                        <a
                            href="{{ route('store.home') }}"
                            class="continue-link">

                            Continue Shopping

                        </a>

                    </div>

                </div>

            </div>

        @endif

    </div>

</section>

@endsection


{{-- Cart JavaScript --}}
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const cartItems = document.querySelectorAll('.cart-item');

    const productsCount = document.querySelector('.cart-products-count');
    const cartSubtotal = document.querySelector('.cart-subtotal');
    const grandTotal = document.querySelector('.cart-grand-total');

    const formatter = new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });


    // Update Cart Summary
    function updateCart() {

        let total = 0;
        let count = 0;

        cartItems.forEach(function (item) {

            const price = parseFloat(item.dataset.price);

            const input = item.querySelector('.quantity-input');

            const decreaseBtn = item.querySelector('[data-action="decrease"]');
            const increaseBtn = item.querySelector('[data-action="increase"]');

            const quantity = parseInt(input.value) || 1;

            const min = parseInt(input.min);
            const max = parseInt(input.max);

            // Calculate Item Subtotal
            const subtotal = price * quantity;

            item.querySelector('.item-subtotal-value').textContent =
                formatter.format(subtotal);

            // Calculate Cart Total
            total += subtotal;
            count += quantity;

            // Disable Buttons
            decreaseBtn.disabled = quantity <= min;
            increaseBtn.disabled = quantity >= max;

        });


        // Update Summary
        productsCount.textContent = count;

        cartSubtotal.textContent = formatter.format(total);

        grandTotal.textContent = formatter.format(total);

    }


    // Quantity Controls
    cartItems.forEach(function (item) {

        const input = item.querySelector('.quantity-input');

        const decreaseBtn = item.querySelector('[data-action="decrease"]');
        const increaseBtn = item.querySelector('[data-action="increase"]');


        // Decrease Quantity
        decreaseBtn.addEventListener('click', function () {

            let quantity = parseInt(input.value) || 1;

            if (quantity > parseInt(input.min)) {

                input.value = quantity - 1;

                updateCart();

            }

        });


        // Increase Quantity
        increaseBtn.addEventListener('click', function () {

            let quantity = parseInt(input.value) || 1;

            if (quantity < parseInt(input.max)) {

                input.value = quantity + 1;

                updateCart();

            }

        });


        // Manual Quantity Change
        input.addEventListener('change', function () {

            let quantity = parseInt(input.value);

            const min = parseInt(input.min);
            const max = parseInt(input.max);

            if (isNaN(quantity)) {
                quantity = min;
            }

            input.value = Math.min(Math.max(quantity, min), max);

            updateCart();

        });

    });


    // Initial Calculation
    if (cartItems.length > 0) {
        updateCart();
    }

});
</script>

@endpush