<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'StockFlow Fashion Store')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- Store CSS --}}
<link rel="stylesheet" href="{{ asset('css/store/store.css') }}">

@stack('styles')

{{-- Toast CSS - Load Last --}}
<link rel="stylesheet" href="{{ asset('css/store/toast.css') }}?v=3">
    @stack('styles')
</head>

<body>

{{-- Toast Notifications --}}
<div class="toast-container" id="toast-container"
     aria-live="polite" aria-atomic="false">

    {{-- Success Toast --}}
    @if(session('success'))
        <div class="store-toast toast-success" data-toast role="status">

            <div class="toast-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <div class="toast-content">
                <strong>Success</strong>
                <span>{{ session('success') }}</span>
            </div>

            <button type="button" class="toast-close" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="toast-progress"></div>
        </div>
    @endif

    {{-- Error Toast --}}
    @if(session('error'))
        <div class="store-toast toast-error" data-toast role="alert">

            <div class="toast-icon">
                <i class="bi bi-exclamation-lg"></i>
            </div>

            <div class="toast-content">
                <strong>Error</strong>
                <span>{{ session('error') }}</span>
            </div>

            <button type="button" class="toast-close" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="toast-progress"></div>
        </div>
    @endif

    {{-- Validation Toast --}}
    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="store-toast toast-error" data-toast role="alert">

                <div class="toast-icon">
                    <i class="bi bi-exclamation-lg"></i>
                </div>

                <div class="toast-content">
                    <strong>Validation Error</strong>
                    <span>{{ $error }}</span>
                </div>

                <button type="button" class="toast-close" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="toast-progress"></div>
            </div>
        @endforeach
    @endif

</div>



    {{-- Navbar --}}
    <nav class="store-navbar">
        <div class="container">

            <div class="store-navbar-content">

                <a href="{{ url('/store') }}" class="store-logo">
                    <i class="bi bi-bag-heart"></i>
                    StockFlow
                </a>

                <form action="{{ url('/store/products') }}" method="GET"
                    class="store-search">

                    <input type="text"
                        name="search"
                        placeholder="Search for products..."
                        value="{{ request('search') }}">

                    <button type="submit">
                        <i class="bi bi-search"></i>
                    </button>

                </form>

                <div class="store-actions">

                    <a href="{{ url('/store') }}" class="store-nav-link">
                        Home
                    </a>

                    <a href="{{ url('/store/products') }}" class="store-nav-link">
                        Shop
                    </a>

                    <a href="{{ url('/store#categories') }}" class="store-nav-link">
                        Categories
                    </a>
<a href="{{ url('/store/cart') }}" class="store-cart">
    <i class="bi bi-bag"></i>
    <span>Cart</span>

    <span class="cart-count" id="cart-count">
        {{ auth()->check() && auth()->user()->cart
            ? auth()->user()->cart->items()->sum('quantity')
            : 0 }}
    </span>
</a>

                    @auth

                        <div class="store-user">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="store-logout">
                                Logout
                            </button>
                        </form>

                    @else

                        <a href="{{ route('login') }}" class="store-login">
                            Login
                        </a>

                        <a href="{{ route('register') }}" class="store-register">
                            Register
                        </a>

                    @endauth

                </div>

            </div>

        </div>
    </nav>


    {{-- Main Content --}}
    <main class="store-main">

        @yield('content')

    </main>


    {{-- Footer --}}
    <footer class="store-footer">

        <div class="container">

            <div class="row">

                <div class="col-md-4">

                    <h4>
                        <i class="bi bi-bag-heart"></i>
                        StockFlow
                    </h4>

                    <p>
                        Discover your style with our latest fashion collections.
                    </p>

                </div>

                <div class="col-md-4">

                    <h5>Quick Links</h5>

                    <ul>
                        <li>
                            <a href="{{ url('/store') }}">Home</a>
                        </li>

                        <li>
                            <a href="{{ url('/store/products') }}">Shop</a>
                        </li>

                        <li>
                            <a href="{{ url('/store#categories') }}">Categories</a>
                        </li>
                    </ul>

                </div>

                <div class="col-md-4">

                    <h5>Follow Us</h5>

                    <div class="store-social">

                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>

                    </div>

                </div>

            </div>

            <hr>

            <p class="text-center mb-0">
                © {{ date('Y') }} StockFlow. All Rights Reserved.
            </p>

        </div>

    </footer>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Toast JS --}}
    <script src="{{ asset('js/store/toast.js') }}"></script>

    @stack('scripts')

</body>
</html>