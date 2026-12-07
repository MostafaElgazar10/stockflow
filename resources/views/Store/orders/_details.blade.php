{{-- Shared order details (used by the success page and the order page) --}}
{{-- Usage: @include('store.orders._details', ['order' => $order]) --}}

<h5 class="mb-3">Customer Information</h5>

<p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
<p class="mb-1"><strong>Phone:</strong> {{ $order->phone }}</p>
<p class="mb-0"><strong>Address:</strong> {{ $order->address }}</p>

<hr>

<h5 class="mb-3">Order Details</h5>

@foreach($order->items as $item)

    <div class="d-flex justify-content-between border-bottom py-2">

        <div>

            <strong>{{ $item->product_name }}</strong>

            @if($item->color_name)
                <div class="text-muted small">
                    Color: {{ $item->color_name }}
                </div>
            @endif

            @if($item->size_name)
                <div class="text-muted small">
                    Size: {{ $item->size_name }}
                </div>
            @endif

            <div class="text-muted small">
                Quantity: {{ $item->quantity }}
            </div>

        </div>

        <div>
            {{ number_format($item->subtotal, 2) }}
        </div>

    </div>

@endforeach

<div class="d-flex justify-content-between align-items-center mt-3">
    <h5 class="mb-0">Total</h5>
    <h5 class="text-success mb-0">{{ number_format($order->total, 2) }}</h5>
</div>

<hr>

<p class="mb-1">
    <strong>Payment:</strong>
    {{ strtoupper($order->payment_method) }}
</p>

<p class="mb-0">
    <strong>Status:</strong>
    @include('store.orders._status', ['status' => $order->status])
</p>