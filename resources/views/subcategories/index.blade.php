
@extends('layout.main')

@section('page-title', 'Subcategories')

@section('page-description', 'Manage your store subcategories')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/subcategories/index.css') }}">
@endpush

@section('content')

<div class="container-fluid categories-page">

    {{-- Header --}}
    <div class="categories-header">
        <div>
            <h2>Subcategories List</h2>
            <p>Manage your store subcategories</p>
        </div>

        <a href="{{ route('subcategories.create') }}" class="btn btn-primary">
            + Add Subcategory
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Subcategories Table --}}
    <div class="card categories-card">

        <div class="card-header d-flex justify-content-between">
            <h5>Subcategories</h5>

            <span class="badge bg-primary">
                {{ $subcategories->total() }} Subcategories
            </span>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-hover align-middle categories-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Images</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Parent Category</th>
                        <th>Products</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($subcategories as $subcategory)

                        <tr>

                            <td>{{ $subcategory->id }}</td>

                          {{-- Subcategory Images --}}
<td>
    <div class="category-images">

        @forelse($subcategory->getMedia('category-images') as $image)

            <img
                src="{{ $image->getUrl() }}"
                class="category-image"
                alt="{{ $subcategory->name }}"
            >

        @empty

            <div class="no-image">
                No Image
            </div>

        @endforelse

    </div>
</td>

                            <td class="category-name">
                                {{ $subcategory->name }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($subcategory->description ?? '-', 35) }}
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $subcategory->parent?->name ?? 'Unknown' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $subcategory->products_count }}
                                </span>
                            </td>

                            <td>
                                {{ $subcategory->created_at?->format('Y-m-d') }}
                            </td>

                            {{-- Actions --}}
                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="{{ route('subcategories.edit', $subcategory->id) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('subcategories.destroy', $subcategory->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this subcategory?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No subcategories found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{-- Pagination --}}
            <div class="categories-pagination">
                {{ $subcategories->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection
