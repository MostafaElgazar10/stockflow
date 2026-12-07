@extends('layouts.store')

@section('title', 'Order Placed - StockFlow')

@section('content')

<div class="container py-5" style="max-width: 900px;">

    <div class="card shadow-sm border-0 p-4">

        <div class="text-center mb-4">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>

            <h2 class="text-success mt-2">Order Placed Successfully!</h2>
            <p class="text-muted mb-2">Thank you for your order.</p>
            <h5>Order #{{ $order->id }}</h5>
        </div>

        <hr>

        @include('store.orders._details', ['order' => $order])

        <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">

            <a href="{{ route('store.orders.index') }}" class="btn btn-outline-dark">
                <i class="bi bi-receipt me-1"></i>
                My Orders
            </a>

            <a href="{{ route('store.home') }}" class="btn btn-dark">
                Continue Shopping
            </a>

        </div>

    </div>

</div>

@endsection