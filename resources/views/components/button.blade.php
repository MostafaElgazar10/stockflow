@props([
    'type' => 'primary',
    'size' => 'md',
])

<button
    {{ $attributes->merge([
        'class' => "btn btn-{$type} btn-{$size}"
    ]) }}
>
    {{ $slot }}
</button>