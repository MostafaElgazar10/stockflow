
@extends('layout.main')

@section('page-title', 'Dashboard')

@section('page-description', 'Overview of your inventory')

@section('content')

<div class="dashboard-page">

    {{-- Welcome --}}
    <div class="dashboard-welcome">
        <div>
            <h2>Dashboard Overview</h2>
            <p>Here's what's happening with your inventory today.</p>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="stats-grid">

        {{-- Products --}}
        <div class="stat-card">
            <div class="stat-icon products-icon">📦</div>

            <div class="stat-info">
                <span>Total Products</span>
                <h3>{{ number_format($totalProducts) }}</h3>
            </div>
        </div>

        {{-- Categories --}}
        <div class="stat-card">
            <div class="stat-icon categories-icon">🗂️</div>

            <div class="stat-info">
                <span>Total Categories</span>
                <h3>{{ number_format($totalCategories) }}</h3>
            </div>
        </div>

        {{-- Stock --}}
        <div class="stat-card">
            <div class="stat-icon stock-icon">📊</div>

            <div class="stat-info">
                <span>Total Stock</span>
                <h3>{{ number_format($totalStock) }}</h3>
            </div>
        </div>

        {{-- Low Stock --}}
        <div class="stat-card">
            <div class="stat-icon low-stock-icon">⚠️</div>

            <div class="stat-info">
                <span>Low Stock</span>
                <h3>{{ number_format($lowStock) }}</h3>
            </div>
        </div>

    </div>




{{-- Dashboard Tables --}}

<div class="dashboard-tables">

    {{-- Recent Products --}}
    <div class="dashboard-table-card">

        <div class="table-card-header">
            <div>
                <h4>Recent Products</h4>
                <p>Latest products added to your inventory</p>
            </div>

            <a href="{{ route('products.index') }}">View All</a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>

                            <td>{{ number_format($product->price, 2) }}</td>

                            <td>{{ $product->quantity }}</td>

                            <td>
                                {{ $product->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>


    {{-- Low Stock Products --}}
    <div class="dashboard-table-card">

        <div class="table-card-header">
            <div>
                <h4>Low Stock Products</h4>
                <p>Products that need restocking</p>
            </div>

            <span class="low-stock-label">Attention</span>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lowStockProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>

                            <td>{{ $product->quantity }}</td>

                            <td>
                                @if($product->quantity == 0)
                                    <span class="stock-status out">
                                        Out of Stock
                                    </span>
                                @else
                                    <span class="stock-status low">
                                        Low Stock
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">
                                All products are well stocked.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

</div>

@endsection
