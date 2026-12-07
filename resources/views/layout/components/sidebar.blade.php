
<aside class="sidebar">

    {{-- Logo --}}
    <div class="sidebar-logo">
        <div class="logo-icon">S</div>
        <span>StockFlow</span>
    </div>

    <div class="sidebar-menu">

        @auth

            {{-- Admin Menu --}}
            @if(auth()->user()->hasRole('admin'))

                <p class="menu-title">MAIN MENU</p>

                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">▦</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('products.index') }}"
                   class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <span class="menu-icon">📦</span>
                    <span>Products</span>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <span class="menu-icon">🗂️</span>
                    <span>Categories</span>
                </a>

                <a href="{{ route('subcategories.index') }}"
                   class="sidebar-link {{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                    <span class="menu-icon">📁</span>
                    <span>Subcategories</span>
                </a>

                <p class="menu-title mt-4">MANAGEMENT</p>

                <a href="#" class="sidebar-link">
                    <span class="menu-icon">📊</span>
                    <span>Reports</span>
                </a>

                <a href="#" class="sidebar-link">
                    <span class="menu-icon">⚙️</span>
                    <span>Settings</span>
                </a>

            {{-- Customer Menu --}}
            @elseif(auth()->user()->hasRole('customer'))

                <p class="menu-title">MY STORE</p>

                <a href="{{ route('store.home') }}"
                   class="sidebar-link {{ request()->routeIs('store.home') || request()->routeIs('store.products.*') ? 'active' : '' }}">
                    <span class="menu-icon">🏪</span>
                    <span>Store</span>
                </a>

                <a href="{{ route('cart.index') }}"
                   class="sidebar-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <span class="menu-icon">🛒</span>
                    <span>My Cart</span>
                </a>

                <p class="menu-title mt-4">ACCOUNT</p>

                {{-- My Orders will be added after creating its routes --}}

            @endif

        @else

            <p class="menu-title">STORE</p>

            <a href="{{ route('store.home') }}"
               class="sidebar-link {{ request()->routeIs('store.*') ? 'active' : '' }}">
                <span class="menu-icon">🏪</span>
                <span>Visit Store</span>
            </a>

            <a href="{{ route('login') }}" class="sidebar-link">
                <span class="menu-icon">🔑</span>
                <span>Login</span>
            </a>

        @endauth

    </div>

    {{-- Footer --}}
    <div class="sidebar-footer">
        <span>StockFlow</span>
        <small>Inventory Management System</small>
        <small>Version 1.0</small>
    </div>

</aside>
