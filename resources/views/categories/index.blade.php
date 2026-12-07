
@extends('layout.main')

@section('page-title', 'Categories')
@section('page-description', 'Manage your product categories')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/categories/index.css') }}">
@endpush

@section('content')

<div class="container-fluid categories-page">

    {{-- Header --}}
    <div class="categories-header">
        <div>
            <h2>Categories List</h2>
            <p>Manage your store categories</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Add Category
        </a>
    </div>

    {{-- Success Message --}}
    <x-alert
        type="success"
        :message="session('success')"
    />

    {{-- Error Message --}}
    <x-alert
        type="danger"
        :message="session('error')"
    />

    {{-- Categories Table --}}
    <div class="card categories-card">

        <div class="card-header d-flex justify-content-between">
            <h5>Categories</h5>

            <span class="badge bg-primary">
                {{ $categories->total() }} Categories
            </span>
        </div>

        <div class="card-body">

            <x-table
                :headers="[
                    'ID',
                    'Images',
                    'Name',
                    'Description',
                    'Subcategories',
                    'Products',
                    'Created At',
                    'Actions'
                ]"
                class="align-middle categories-table"
            >

                @forelse($categories as $category)

                    <tr>

                        {{-- ID --}}
                        <td>{{ $category->id }}</td>

                        {{-- Category Images - Spatie --}}
                        <td>
                            <div class="category-images">

                                @forelse($category->getMedia('category-images') as $image)

                                    <img
                                        src="{{ $image->getUrl() }}"
                                        class="category-image"
                                        alt="{{ $category->name }}"
                                    >

                                @empty

                                    <div class="no-image">
                                        No Image
                                    </div>

                                @endforelse

                            </div>
                        </td>

                        {{-- Category Name --}}
                        <td class="category-name">
                            <div>
                                <i class="bi bi-folder-fill text-warning me-2"></i>

                                <span class="fw-bold">
                                    {{ $category->name }}
                                </span>

                                <span class="badge bg-light text-dark ms-1">
                                    Main
                                </span>
                            </div>
                        </td>

                        {{-- Description --}}
                        <td>
                            {{ \Illuminate\Support\Str::limit($category->description ?? '-', 35) }}
                        </td>

                        {{-- Subcategories Count --}}
                        <td>
                            <span class="badge bg-info">
                                {{ $category->subcategories_count ?? 0 }}
                            </span>
                        </td>

                        {{-- Products Count --}}
                        <td>
                            <span class="badge bg-primary">
                                {{ $category->products_count ?? 0 }}
                            </span>
                        </td>

                        {{-- Created At --}}
                        <td>
                            {{ $category->created_at?->format('Y-m-d') }}
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="action-buttons">

                                {{-- Edit --}}
                                <a
                                    href="{{ route('categories.edit', $category->id) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form
                                    action="{{ route('categories.destroy', $category->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this category?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <x-button type="danger" size="sm">
                                        Delete
                                    </x-button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-4">
                            No categories found.
                        </td>
                    </tr>

                @endforelse

            </x-table>

            {{-- Pagination --}}
            <div class="categories-pagination">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection
