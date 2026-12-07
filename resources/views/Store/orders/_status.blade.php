{{-- Order status badge --}}
{{-- Usage: @include('store.orders._status', ['status' => $order->status]) --}}

@php
    $statusClass = match (strtolower($status)) {
        'pending'              => 'bg-warning text-dark',
        'processing'           => 'bg-info text-dark',
        'shipped'              => 'bg-primary',
        'completed', 'delivered' => 'bg-success',
        'cancelled', 'canceled'  => 'bg-danger',
        default                => 'bg-secondary',
    };
@endphp

<span class="badge {{ $statusClass }}">{{ ucfirst($status) }}</span>