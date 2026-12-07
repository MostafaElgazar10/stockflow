{{-- Colors and sizes preview for product cards --}}

@if($product->colors->isNotEmpty())
    <div class="product-card-colors d-flex flex-wrap gap-1 mb-2">
        @foreach($product->colors as $color)
            <span
                title="{{ $color->name }}"
                style="display:inline-block;width:14px;height:14px;border-radius:50%;border:1px solid #ccc;background-color: {{ $color->hex_code ?? '#cccccc' }}"></span>
        @endforeach
    </div>
@endif

@if($product->sizes->isNotEmpty())
    <div class="product-card-sizes d-flex flex-wrap gap-1 mb-2">
        @foreach($product->sizes as $size)
            <span class="badge bg-light text-dark border">{{ $size->name }}</span>
        @endforeach
    </div>
@endif