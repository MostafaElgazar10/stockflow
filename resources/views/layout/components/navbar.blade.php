
<header class="top-navbar">

    <div class="navbar-left">

        <button type="button" class="sidebar-toggle">
            ☰
        </button>

        <div class="page-heading">
            <h5>@yield('page-title', 'Dashboard')</h5>

            <small>
                @yield('page-description', 'Manage your inventory efficiently')
            </small>
        </div>

    </div>

    <div class="navbar-right">

        @auth
            @if(auth()->user()->hasRole('customer'))

                {{-- Cart Icon --}}
                <a href="{{ route('cart.index') }}"
                   class="notification-btn"
                   title="My Cart"
                   style="text-decoration: none;">

                    🛒

                </a>

            @endif
        @endauth

        <button class="notification-btn" type="button">
            🔔
            <span class="notification-dot"></span>
        </button>

        <div class="user-profile">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name ?? 'Guest' }}</strong>

                <small>
                    {{ auth()->user()?->getRoleNames()->first() ? ucfirst(auth()->user()->getRoleNames()->first()) : 'Guest' }}
                </small>
            </div>

        </div>

    </div>

</header>
