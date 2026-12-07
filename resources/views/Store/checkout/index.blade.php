
@extends('layouts.store')

@section('title', 'Checkout - StockFlow')

@section('content')

<div class="container py-5">

    {{-- Success / Error Messages --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4">
        <h2 class="fw-bold">Checkout</h2>
        <p class="text-muted">
            Complete your order and choose your payment method.
        </p>
    </div>

    <div class="row g-4">

        {{-- Delivery Information --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm p-4">

                <h4 class="fw-bold mb-4">Delivery Information</h4>

                <form
                    id="checkoutForm"
                    action="{{ route('checkout.store') }}"
                    data-cod-url="{{ route('checkout.store') }}"
                    data-online-url="{{ route('checkout.online') }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="customer_name"
                            class="form-control"
                            value="{{ old('customer_name', auth()->user()->name) }}"
                            maxlength="255"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            maxlength="30"
                            placeholder="01xxxxxxxxx"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Delivery Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="4"
                            maxlength="1000"
                            placeholder="Enter your complete delivery address"
                            required>{{ old('address') }}</textarea>
                    </div>

                    <hr>

                    {{-- Payment Methods --}}
                    <h4 class="fw-bold mb-3">Payment Method</h4>

                    <div class="payment-options">

                        {{-- COD --}}
                        <label class="payment-option d-flex align-items-center gap-3 p-3 mb-3 border rounded">

                            <input
                                type="radio"
                                name="payment_method"
                                value="cod"
                                class="form-check-input"
                                {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                required>

                            <i class="bi bi-cash-stack fs-3"></i>

                            <div>
                                <strong>Cash on Delivery</strong>

                                <div class="text-muted small">
                                    Pay when your order arrives.
                                </div>
                            </div>

                        </label>

                        {{-- Card --}}
                        <label class="payment-option d-flex align-items-center gap-3 p-3 mb-3 border rounded">

                            <input
                                type="radio"
                                name="payment_method"
                                value="card"
                                class="form-check-input"
                                {{ old('payment_method') === 'card' ? 'checked' : '' }}>

                            <i class="bi bi-credit-card fs-3"></i>

                            <div>
                                <strong>Credit / Debit Card</strong>

                                <div class="text-muted small">
                                    Pay securely through Paymob.
                                </div>
                            </div>

                        </label>

                        {{-- Wallet --}}
                        <label class="payment-option d-flex align-items-center gap-3 p-3 mb-4 border rounded">

                            <input
                                type="radio"
                                name="payment_method"
                                value="wallet"
                                class="form-check-input"
                                {{ old('payment_method') === 'wallet' ? 'checked' : '' }}>

                            <i class="bi bi-wallet2 fs-3"></i>

                            <div>
                                <strong>Mobile Wallet</strong>

                                <div class="text-muted small">
                                    Pay through an available Paymob wallet method.
                                </div>
                            </div>

                        </label>

                    </div>

                    <button
                        type="submit"
                        id="checkoutSubmit"
                        class="btn btn-dark btn-lg w-100">

                        <span id="checkoutButtonText">
                            Place Order
                        </span>

                        <i class="bi bi-arrow-right ms-2"></i>

                    </button>

                </form>

            </div>

        </div>


        {{-- Order Summary --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm p-4">

                <h4 class="fw-bold mb-4">Order Summary</h4>

                @foreach($items as $item)

                    <div class="d-flex gap-3 mb-4">

                        {{-- Product Image --}}
                        <div style="width:75px;height:85px;flex-shrink:0;border-radius:8px;overflow:hidden;background:#f3f3f3;">

                            @if($item->product->getFirstMediaUrl('product-images'))

                                <img
                                    src="{{ $item->product->getFirstMediaUrl('product-images') }}"
                                    alt="{{ $item->product->name }}"
                                    style="width:100%;height:100%;object-fit:cover;">

                            @else

                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted fs-3"></i>
                                </div>

                            @endif

                        </div>


                        {{-- Product Details --}}
                        <div class="flex-grow-1">

                            <strong>{{ $item->product->name }}</strong>

                            @if($item->color)
                                <p class="text-muted mb-0 small">
                                    Color:

                                    <span
                                        style="display:inline-block;width:10px;height:10px;border-radius:50%;border:1px solid #ccc;background-color:{{ $item->color->hex_code ?? '#ccc' }}">
                                    </span>

                                    {{ $item->color->name }}
                                </p>
                            @endif

                            @if($item->size)
                                <p class="text-muted mb-0 small">
                                    Size: {{ $item->size->name }}
                                </p>
                            @endif

                            <p class="text-muted mb-0 small">
                                Quantity: {{ $item->quantity }}
                            </p>

                            <p class="text-muted mb-0 small">
                                Unit Price:
                                {{ number_format($item->product->price, 2) }} EGP
                            </p>

                        </div>


                        {{-- Subtotal --}}
                        <div class="text-end">

                            <strong>
                                {{ number_format($item->product->price * $item->quantity, 2) }}
                            </strong>

                            <small class="d-block text-muted">
                                EGP
                            </small>

                        </div>

                    </div>

                @endforeach

                <a href="{{ url('/store/cart') }}" class="small text-muted mb-3">
                    <i class="bi bi-pencil"></i>
                    Edit Cart
                </a>

                <hr>

                <div class="d-flex justify-content-between align-items-center">

                    <span class="fw-bold">Total</span>

                    <h4 class="fw-bold mb-0">
                        {{ number_format($total, 2) }} EGP
                    </h4>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

    .payment-option {
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }

    .payment-option:hover {
        border-color: #212529 !important;
        background: #f8f9fa;
    }

    .payment-option:has(input:checked) {
        border: 2px solid #212529 !important;
        background: #f8f9fa;
    }

    .payment-option input {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

</style>

@endpush


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('checkoutForm');

    const button = document.getElementById('checkoutSubmit');

    const buttonText = document.getElementById('checkoutButtonText');

    if (!form) return;

    form.addEventListener('submit', function (event) {

        const selectedPayment = form.querySelector(
            'input[name="payment_method"]:checked'
        );

        if (!selectedPayment) {
            event.preventDefault();
            alert('Please select a payment method.');
            return;
        }

        const method = selectedPayment.value;

        // COD: Keep the original checkout route.
        if (method === 'cod') {

            form.action = form.dataset.codUrl;

            buttonText.textContent = 'Place Order';

        }

        // Card and Wallet: Use Paymob.
        else if (method === 'card' || method === 'wallet') {

            form.action = form.dataset.onlineUrl;

            buttonText.textContent = 'Continue to Secure Payment';

        }

        button.disabled = true;

        // Prevent accidental duplicate submissions.
        button.classList.add('disabled');

    });

});

</script>

@endpush
