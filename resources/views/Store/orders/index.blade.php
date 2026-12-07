@extends('layouts.store')

@section('title', 'My Orders - StockFlow')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="mb-1">My Orders</h2>
            <p class="text-muted mb-0">Track and review your previous orders</p>
        </div>

        <a href="{{ route('store.home') }}" class="btn btn-outline-dark">
            Continue Shopping
        </a>

    </div>

    @if($orders->isEmpty())

        <div class="card border-0 shadow-sm text-center p-5">

            <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>

            <h4 class="mt-3">No orders yet</h4>
            <p class="text-muted">When you place an order, it will show up here.</p>

            <div>
                <a href="{{ route('store.products.index') }}" class="btn btn-dark">
                    Start Shopping
                </a>
            </div>

        </div>

    @else

        <div class="card border-0 shadow-sm">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($orders as $order)

                            <tr>

                                <td><strong>#{{ $order->id }}</strong></td>

                                <td>
                                    {{ $order->created_at->format('d M Y') }}
                                    <div class="text-muted small">
                                        {{ $order->created_at->format('h:i A') }}
                                    </div>
                                </td>

                               <td>
    <strong>{{ $order->items_count }}</strong>

    <div class="mt-2">
        @foreach($order->items as $item)

            <div class="small text-muted mb-2">
                <strong>{{ $item->product_name }}</strong>

                @if($item->color_name)
                    <div>
                        Color: {{ $item->color_name }}
                    </div>
                @endif

                @if($item->size_name)
                    <div>
                        Size: {{ $item->size_name }}
                    </div>
                @endif
            </div>

        @endforeach
    </div>
</td>

                                <td><strong>{{ number_format($order->total, 2) }}</strong></td>

                                <td>
                                    @include('store.orders._status', ['status' => $order->status])
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('store.orders.show', $order->id) }}"
                                       class="btn btn-sm btn-outline-dark">
                                        View
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        @if($orders->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif

    @endif

</div>

@endsection