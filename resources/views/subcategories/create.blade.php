
@extends('layout.main')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/categories/create.css') }}">
@endpush

@section('content')

<div class="container-fluid category-create-page">

    {{-- Page Header --}}
    <div class="category-header">
        <div>
            <div class="page-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('subcategories.index') }}">Subcategories</a>
                <span>/</span>
                <span>Add Subcategory</span>
            </div>

            <h2>Add New Subcategory</h2>
            <p>Create a subcategory and assign it to a parent category.</p>
        </div>

        <a href="{{ route('subcategories.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left"></i>
            Back to Subcategories
        </a>
    </div>

    <form
        action="{{ route('subcategories.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="row g-4">

            {{-- Subcategory Information --}}
            <div class="col-lg-8">

                <div class="card category-form-card">

                    <div class="card-header">
                        <div class="section-icon">
                            <i class="bi bi-diagram-3"></i>
                        </div>

                        <div>
                            <h5>Subcategory Information</h5>
                            <p>Enter the basic details of your subcategory.</p>
                        </div>
                    </div>

                    <div class="card-body">

                        {{-- Parent Category --}}
                        <div class="mb-4">
                            <label for="parent_id" class="form-label">
                                Parent Category <span class="required">*</span>
                            </label>

                            <select
                                name="parent_id"
                                id="parent_id"
                                class="form-select @error('parent_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Select Parent Category</option>

                               @forelse($parentCategories as $parent)
    <option
        value="{{ $parent->id }}"
        {{ old('parent_id') == $parent->id ? 'selected' : '' }}
    >
        {{ $parent->name }}
    </option>
@empty
    <option value="" disabled>No parent categories available</option>
@endforelse
                            </select>

                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Subcategory Name --}}
                        <div class="mb-4">
                            <label for="name" class="form-label">
                                Subcategory Name <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="e.g. Mobile Phones, Laptops..."
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                placeholder="Write a short description about this subcategory..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Subcategory Images --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Subcategory Images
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
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            @error('images.*')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            <div id="image-preview" class="image-preview"></div>
                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="card-footer">
                        <a href="{{ route('subcategories.index') }}" class="btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-save">
                            <i class="bi bi-check2-circle"></i>
                            Save Subcategory
                        </button>
                    </div>

                </div>

            </div>

            {{-- Right Side --}}
            <div class="col-lg-4">

                {{-- Preview Card --}}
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

                        <div id="side-image-preview" class="side-image-preview"></div>
                    </div>

                </div>

                {{-- Tips Card --}}
                <div class="card side-card tips-card">

                    <div class="side-card-header">
                        <div>
                            <h5>Helpful Tips</h5>
                            <p>Keep your subcategories organized.</p>
                        </div>

                        <i class="bi bi-lightbulb"></i>
                    </div>

                    <div class="side-card-body">
                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Select the correct parent category.</span>
                        </div>

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Use a clear and meaningful subcategory name.</span>
                        </div>

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Add a short description when needed.</span>
                        </div>

                        <div class="tip-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Use images that represent your subcategory.</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('images');
    const preview = document.getElementById('image-preview');
    const sidePreview = document.getElementById('side-image-preview');
    const emptyPreview = document.getElementById('empty-preview');

    imageInput.addEventListener('change', function () {

        preview.innerHTML = '';
        sidePreview.innerHTML = '';

        const files = Array.from(this.files);

        if (files.length > 10) {
            alert('You can upload a maximum of 10 images.');
            this.value = '';
            emptyPreview.style.display = 'flex';
            return;
        }

        if (files.length === 0) {
            emptyPreview.style.display = 'flex';
            return;
        }

        emptyPreview.style.display = 'none';

        files.forEach(function (file) {

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                // Main preview
                const wrapper = document.createElement('div');
                wrapper.className = 'preview-item';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Subcategory image preview';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);

                // Side preview
                const sideWrapper = document.createElement('div');
                sideWrapper.className = 'side-preview-item';

                const sideImg = document.createElement('img');
                sideImg.src = e.target.result;
                sideImg.alt = 'Subcategory image preview';

                sideWrapper.appendChild(sideImg);
                sidePreview.appendChild(sideWrapper);
            };

            reader.readAsDataURL(file);
        });

    });

});
</script>
@endpush
