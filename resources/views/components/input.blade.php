
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'placeholder' => '',
    'required' => false,
])

<div>
    {{-- Input Label --}}
    @if($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}

            @if($required)
                <span class="required">*</span>
            @endif
        </label>
    @endif

    {{-- Input Field --}}
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        value="{{ old($name) }}"
        @required($required)
        {{ $attributes->class([
            'form-control',
            'is-invalid' => $errors->has($name),
        ]) }}
    >

    {{-- Validation Error --}}
    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
