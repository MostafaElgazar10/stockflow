@extends('layouts.store')

@section('title', 'Order Details - StockFlow')

@section('content')

<div class="container py-5" style="max-width: 900px;">

    <div class="card shadow-sm border-0 p-4">

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info" role="alert">
                {{ session('info') }}
            </div>
        @endif

        <div class="text-center mb-4">
            @if ($order->payment_method === 'cod')
                <i class="bi bi-receipt text-success" style="font-size: 3rem;"></i>
                <h2 class="text-success mt-2">Order Placed Successfully</h2>
                <p class="text-muted mb-2">Your order has been received.</p>
            @elseif ($order->payment_status === 'paid' && $order->stock_deducted_at)
                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                <h2 class="text-success mt-2">Payment Confirmed</h2>
                <p class="text-muted mb-2">Your payment was confirmed and your order is being processed.</p>
            @elseif ($order->payment_status === 'paid')
                <i class="bi bi-exclamation-circle-fill text-warning" style="font-size: 3rem;"></i>
                <h2 class="text-warning mt-2">Payment Received - Order Under Review</h2>
                <p class="text-muted mb-2">Your payment was received. We are checking order fulfillment.</p>
            @else
                <i class="bi bi-hourglass-split text-warning" style="font-size: 3rem;"></i>
                <h2 class="text-warning mt-2">Payment Not Confirmed Yet</h2>
                <p class="text-muted mb-2">Do not make another payment until you check the latest order status.</p>
            @endif

            <h5>Order #{{ $order->id }}</h5>
        </div>

        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <span><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</span>
                <span>
                    <strong>Payment Status:</strong>
                    @if ($order->payment_status === 'paid')
                        <span class="badge bg-success">Paid</span>
                    @else
                        <span class="badge bg-warning text-dark">Unpaid / Pending</span>
                    @endif
                </span>
            </div>

            @if ($order->payment_method !== 'cod' && $order->payment_status !== 'paid')
                <p class="small text-muted mt-2 mb-0">
                    Payment status is updated only after StockFlow receives and verifies Paymob's server notification.
                </p>
            @endif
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
