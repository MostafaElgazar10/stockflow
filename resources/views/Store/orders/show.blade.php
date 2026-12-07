@extends('layouts.store')

@section('title', 'Order #' . $order->id . ' - StockFlow')

@section('content')

<div class="container py-5" style="max-width: 900px;">

    <a href="{{ route('store.orders.index') }}" class="text-muted text-decoration-none d-inline-block mb-3">
        <i class="bi bi-arrow-left"></i>
        Back to My Orders
    </a>

    <div class="card shadow-sm border-0 p-4">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">

            <div>
                <h3 class="mb-1">Order #{{ $order->id }}</h3>
                <p class="text-muted mb-0">
                    Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

            @include('store.orders._status', ['status' => $order->status])

        </div>

        <hr>

        @include('store.orders._details', ['order' => $order])

    </div>

</div>

@endsection