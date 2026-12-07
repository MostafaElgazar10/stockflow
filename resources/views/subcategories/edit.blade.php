
@extends('layout.main')

@section('page-title', 'Edit Subcategory')

@section('page-description', 'Update subcategory information and images')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/subcategories/edit.css') }}">
@endpush

@section('content')

<div class="container-fluid category-edit-page">

    {{-- Header --}}
    <div class="category-header">
        <div>
            <h2>Edit Subcategory</h2>
            <p>Update subcategory information and images</p>
        </div>

        <a href="{{ route('subcategories.index') }}" class="btn btn-outline-secondary">
            Back to Subcategories
        </a>
    </div>

    {{-- Form --}}
    <div class="card category-form-card">

        <div class="card-header">
            <h5>Subcategory Information</h5>
        </div>

        <div class="card-body">

            <form
                action="{{ route('subcategories.update', $subcategory->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Subcategory Name --}}
                    <div class="col-md-6">

                        <label class="form-label">Subcategory Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $subcategory->name) }}"
                            placeholder="Enter subcategory name"
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Parent Category --}}
                    <div class="col-md-6">

                        <label class="form-label">Parent Category</label>

                        <select
                            name="parent_id"
                            class="form-select @error('parent_id') is-invalid @enderror"
                            required
                        >

                            <option value="">Select Main Category</option>

                            @foreach($parentCategories as $parent)

                                <option
                                    value="{{ $parent->id }}"
                                    @selected(old('parent_id', $subcategory->parent_id) == $parent->id)
                                >
                                    {{ $parent->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('parent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Description --}}
                    <div class="col-12">

                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Enter subcategory description"
                        >{{ old('description', $subcategory->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Existing Images --}}
                    <div class="col-12">

                        <label class="form-label">Current Images</label>

                        <div class="existing-images">

                            @forelse($subcategory->getMedia('category-images') as $image)

                                <div class="existing-image-item">

                                    <img
                                        src="{{ $image->getUrl() }}"
                                        alt="{{ $subcategory->name }}"
                                    >

                                    <label class="delete-image-label">

                                        <input
                                            type="checkbox"
                                            name="delete_images[]"
                                            value="{{ $image->id }}"
                                            @checked(in_array($image->id, old('delete_images', [])))
                                        >

                                        Delete Image

                                    </label>

                                </div>

                            @empty

                                <p class="text-muted">
                                    No images available.
                                </p>

                            @endforelse

                        </div>

                        @error('delete_images')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror

                        @error('delete_images.*')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- New Images --}}
                    <div class="col-12">

                        <label class="form-label">Add New Images</label>

                        <input
                            type="file"
                            name="images[]"
                            id="images"
                            class="form-control @error('images') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >

                        <small class="text-muted">
                            Maximum 10 new images, 2MB per image.
                        </small>

                        @error('images')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @error('images.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        {{-- New Images Preview --}}
                        <div id="image-preview" class="image-preview"></div>

                    </div>

                    {{-- Actions --}}
                    <div class="col-12 form-actions">

                        <button type="submit" class="btn btn-primary">
                            Update Subcategory
                        </button>

                        <a
                            href="{{ route('subcategories.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Cancel
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('images');
    const preview = document.getElementById('image-preview');

    if (!imageInput || !preview) {
        return;
    }

    imageInput.addEventListener('change', function () {

        preview.innerHTML = '';

        const files = Array.from(this.files);

        if (files.length > 10) {
            alert('You can upload a maximum of 10 new images.');
            this.value = '';
            return;
        }

        files.forEach(function (file) {

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                const wrapper = document.createElement('div');
                wrapper.className = 'preview-item';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = file.name;

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            };

            reader.readAsDataURL(file);

        });

    });

});
</script>
@endpush
