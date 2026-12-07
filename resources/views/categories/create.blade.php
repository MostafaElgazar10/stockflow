
@extends('layout.main')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/categories/create.css') }}">
@endpush

@section('content')

<div class="container-fluid category-create-page">

    {{-- Flash Messages --}}
    <x-alert
        type="success"
        :message="session('success')"
    />

    <x-alert
        type="danger"
        :message="$errors->first()"
    />

    {{-- Page Header --}}
    <div class="category-header">

        <div>
            <div class="page-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('categories.index') }}">Categories</a>
                <span>/</span>
                <span>Add Category</span>
            </div>

            <h2>Add New Category</h2>
            <p>Create and organize a new category for your inventory.</p>
        </div>

        <x-button
            variant="secondary"
            class="btn-back"
            type="button"
            onclick="window.location='{{ route('categories.index') }}'"
        >
            <i class="bi bi-arrow-left"></i>
            Back to Categories
        </x-button>

    </div>

    {{-- Create Category Form --}}
    <form
        action="{{ route('categories.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="row g-4">

            {{-- Category Information --}}
            <div class="col-lg-8">

                <div class="card category-form-card">

                    <div class="card-header">

                        <div class="section-icon">
                            <i class="bi bi-grid"></i>
                        </div>

                        <div>
                            <h5>Category Information</h5>
                            <p>Enter the basic details of your category.</p>
                        </div>

                    </div>

                    <div class="card-body">

                        {{-- Category Name --}}
                        <div class="mb-4">

                            <x-input
                                name="name"
                                label="Category Name"
                                placeholder="e.g. Electronics, Clothing..."
                                required
                            />

                        </div>

                        {{-- Description --}}
                        <div class="mb-4">

                            <label for="description" class="form-label">
                                Description
                                <span class="optional-label">Optional</span>
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Write a short description about this category..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Category Images --}}
                        <div class="mb-3">

                            <label class="form-label">
                                Category Images
                                <span class="optional-label">Optional</span>
                            </label>

                            <label for="images" class="upload-area">

                                <div class="upload-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>

                                <h6>Click to upload images</h6>
                                <p>JPG, PNG or WEBP</p>
                                <span>Maximum 10 images · 2MB per image</span>

                            </label>

                            <input
                                type="file"
                                name="images[]"
                                id="images"
                                class="d-none @error('images') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                            >

                            @error('images')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                            @error('images.*')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div id="image-preview" class="image-preview"></div>

                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="card-footer">

                        <x-button
                            variant="secondary"
                            class="btn-cancel"
                            type="button"
                            onclick="window.location='{{ route('categories.index') }}'"
                        >
                            Cancel
                        </x-button>

                        <x-button
                            variant="primary"
                            type="submit"
                        >
                            Save Category
                        </x-button>

                    </div>

                </div>

            </div>

            {{-- Right Side --}}
            <div class="col-lg-4">

                {{-- Image Preview Card --}}
                <div class="card side-card preview-card">

                    <div class="side-card-header">

                        <div>
                            <h5>Image Preview</h5>
                            <p>Preview your uploaded images.</p>
                        </div>

                        <i class="bi bi-images"></i>

                    </div>

                    <div class="side-card-body">

                        <div class="empty-preview" id="empty-preview">
                            <i class="bi bi-image"></i>
                            <p>No images selected</p>
                            <span>Your images will appear here.</span>
                        </div>

                        <div
                            id="side-image-preview"
                            class="side-image-preview"
                        ></div>

                    </div>

                </div>

                {{-- Tips Card --}}
                <div class="card side-card tips-card">

                    <div class="side-card-header">

                        <div>
                            <h5>Helpful Tips</h5>
                            <p>Keep your categories organized.</p>
                        </div>

                        <i class="bi bi-lightbulb"></i>

                    </div>

                    <div class="side-card-body">

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Use a clear and meaningful category name.</span>
                        </div>

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Add a short description to explain the category.</span>
                        </div>

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Use high-quality images that represent your category.</span>
                        </div>

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Keep your categories organized and easy to find.</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/categories/create.js') }}"></script>
@endpush
