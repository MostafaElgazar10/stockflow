
@props([
    'headers' => [],
    'striped' => true,
    'hover' => true,
    'responsive' => true,
])

@if($responsive)
    <div class="table-responsive">
@endif

<table {{ $attributes->class([
    'table',
    'table-striped' => $striped,
    'table-hover' => $hover,
]) }}>

    {{-- Table Header --}}
    <thead>
        <tr>
            @foreach($headers as $header)
                <th scope="col">
                    {{ $header }}
                </th>
            @endforeach
        </tr>
    </thead>

    {{-- Table Body --}}
    <tbody>
        {{ $slot }}
    </tbody>

</table>

@if($responsive)
    </div>
@endif
