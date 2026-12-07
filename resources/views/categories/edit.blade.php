
@extends('layout.main')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/categories/edit.css') }}">
@endpush

@section('content')

<div class="container-fluid category-edit-page">

    {{-- Header --}}
    <div class="category-header">
        <div>
            <h2>Edit Category</h2>
            <p>Update category information and images</p>
        </div>

        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            Back to Categories
        </a>
    </div>

    {{-- Form --}}
    <div class="card category-form-card">

        <div class="card-header">
            <h5>Category Information</h5>
        </div>

        <div class="card-body">

            <form
                action="{{ route('categories.update', $category->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Category Name --}}
                    <div class="col-md-6">

                        <label class="form-label">Category Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name) }}"
                            placeholder="Enter category name"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Description --}}
                    <div class="col-12">

                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Enter category description"
                        >{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Existing Spatie Images --}}
                    <div class="col-12">

                        <label class="form-label">Current Images</label>

                        <div class="existing-images">

                            @forelse($category->getMedia('category-images') as $image)

                                <div class="existing-image-item">

                                    <img
                                        src="{{ $image->getUrl() }}"
                                        alt="{{ $category->name }}"
                                    >

                                    <label class="delete-image-label">

                                        <input
                                            type="checkbox"
                                            name="delete_images[]"
                                            value="{{ $image->id }}"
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
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror

                        @error('delete_images.*')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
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
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        @error('images.*')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        {{-- New Images Preview --}}
                        <div id="image-preview" class="image-preview"></div>

                    </div>

                    {{-- Actions --}}
                    <div class="col-12 form-actions">

                        <button type="submit" class="btn btn-primary">
                            Update Category
                        </button>

                        <a
                            href="{{ route('categories.index') }}"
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
    <script src="{{ asset('js/categories/edit.js') }}"></script>
@endpush
