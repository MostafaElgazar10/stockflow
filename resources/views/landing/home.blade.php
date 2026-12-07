
@extends('layouts.landing')

@section('title', 'StockFlow - Smart Inventory Management')

@section('content')

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg landing-navbar">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            <span class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </span>
            StockFlow
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#landingNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="landingNavbar">

            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>
            </ul>

            {{-- Authentication Actions --}}
            <div class="navbar-actions d-flex align-items-center gap-3">

                @auth

                    @if(auth()->user()->hasRole('admin'))

                        <a href="{{ route('dashboard') }}" class="btn-register">
                            Dashboard
                            <i class="bi bi-speedometer2"></i>
                        </a>

                    @else

                        <span class="fw-semibold">
                            Welcome, {{ auth()->user()->name }}
                        </span>

                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn-login border-0 bg-transparent">
                            Logout
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>

                @else

                    <a href="{{ route('login') }}" class="btn-login">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn-register">
                        Get Started
                    </a>

                @endauth

            </div>

        </div>
    </div>
</nav>


{{-- Hero Section --}}
<section class="hero-section" id="home">

    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="hero-badge">
                    <i class="bi bi-stars"></i>
                    Smart Inventory Management
                </span>

                <h1>
                    Manage Your Inventory
                    <span>Smarter & Faster</span>
                </h1>

                <p>
                    Take control of your business with StockFlow.
                    Manage products, track stock levels, organize categories
                    and simplify your inventory operations.
                </p>

                <div class="hero-actions">

                    @auth

                        @if(auth()->user()->hasRole('admin'))

                            <a href="{{ route('dashboard') }}" class="btn-primary-custom">
                                Go to Dashboard
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        @else

                            <a href="#features" class="btn-primary-custom">
                                Explore Features
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        @endif

                    @else

                        <a href="{{ route('register') }}" class="btn-primary-custom">
                            Get Started
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    @endauth

                    <a href="#features" class="btn-outline-custom">
                        Explore Features
                    </a>

                </div>

                <div class="hero-trust">
                    <i class="bi bi-check-circle-fill"></i>
                    Simple, Smart and Efficient Inventory Management
                </div>

            </div>


            <div class="col-lg-6">

                <div class="hero-visual">

                    <div class="dashboard-preview">

                        <div class="preview-header">
                            <div>
                                <small>Overview</small>
                                <h5>Inventory Dashboard</h5>
                            </div>

                            <span class="preview-icon">
                                <i class="bi bi-grid"></i>
                            </span>
                        </div>

                        <div class="preview-stats">

                            <div class="preview-card">
                                <i class="bi bi-box-seam"></i>
                                <small>Total Products</small>
                                <h3>1,250</h3>
                            </div>

                            <div class="preview-card">
                                <i class="bi bi-tags"></i>
                                <small>Categories</small>
                                <h3>48</h3>
                            </div>

                        </div>

                        <div class="preview-chart">
                            <div class="d-flex justify-content-between">
                                <strong>Stock Overview</strong>
                                <span>This Month</span>
                            </div>

                            <div class="chart-bars">
                                <span style="height: 45%"></span>
                                <span style="height: 70%"></span>
                                <span style="height: 55%"></span>
                                <span style="height: 90%"></span>
                                <span style="height: 65%"></span>
                                <span style="height: 80%"></span>
                                <span style="height: 100%"></span>
                            </div>
                        </div>

                    </div>

                    <div class="floating-card">
                        <i class="bi bi-check-circle-fill"></i>
                        Inventory Organized
                    </div>

                </div>

            </div>

        </div>
    </div>

</section>


{{-- Features Section --}}
<section class="features-section" id="features">

    <div class="container">

        <div class="section-heading text-center">

            <span>OUR FEATURES</span>

            <h2>
                Everything You Need to
                <span>Manage Your Stock</span>
            </h2>

            <p>
                Powerful tools designed to make inventory management
                easier and more efficient.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon blue">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h4>Product Management</h4>
                    <p>
                        Add, edit, delete and organize all your products
                        from one simple dashboard.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <h4>Category Management</h4>
                    <p>
                        Organize products into categories and subcategories
                        for better inventory structure.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon green">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4>Stock Tracking</h4>
                    <p>
                        Monitor product quantities and keep track
                        of your inventory levels.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon orange">
                        <i class="bi bi-search"></i>
                    </div>
                    <h4>Smart Search</h4>
                    <p>
                        Find products quickly using search and
                        category filtering.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon red">
                        <i class="bi bi-images"></i>
                    </div>
                    <h4>Product Images</h4>
                    <p>
                        Upload and manage product images to make
                        your inventory more organized.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon cyan">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h4>Dashboard Overview</h4>
                    <p>
                        Get a clear overview of your inventory
                        and important business information.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>


{{-- About Section --}}
<section class="about-section" id="about">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="about-visual">
                    <i class="bi bi-boxes"></i>

                    <div class="about-floating">
                        <strong>StockFlow</strong>
                        <span>Smart Inventory System</span>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">

                <span class="about-label">ABOUT STOCKFLOW</span>

                <h2>
                    Make Inventory Management
                    <span>Simple and Organized</span>
                </h2>

                <p>
                    StockFlow is designed to help businesses manage
                    their inventory efficiently.

                    From product management to category organization,
                    everything is available in one place.
                </p>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    Easy product and category management
                </div>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    Organized inventory structure
                </div>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    Simple and user-friendly interface
                </div>

            </div>

        </div>

    </div>

</section>


{{-- CTA Section --}}
<section class="cta-section">

    <div class="container">

        <h2>Ready to Take Control of Your Inventory?</h2>

        <p>
            Start managing your products and categories
            with StockFlow today.
        </p>

        @guest

            <a href="{{ route('register') }}" class="btn-cta">
                Create Your Account
                <i class="bi bi-arrow-right"></i>
            </a>

        @else

            @if(auth()->user()->hasRole('admin'))

                <a href="{{ route('dashboard') }}" class="btn-cta">
                    Go to Dashboard
                    <i class="bi bi-arrow-right"></i>
                </a>

            @else

                <a href="#features" class="btn-cta">
                    Explore Features
                    <i class="bi bi-arrow-right"></i>
                </a>

            @endif

        @endguest

    </div>

</section>


{{-- Footer --}}
<footer class="landing-footer">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <a href="/" class="footer-brand">
                    <i class="bi bi-box-seam"></i>
                    StockFlow
                </a>

                <p>
                    Smart inventory management.
                    Simple, organized and efficient.
                </p>

            </div>

            <div class="col-lg-3">

                <h5>Quick Links</h5>

                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#about">About</a>

            </div>

            <div class="col-lg-3">

                <h5>Account</h5>

                @guest

                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>

                @else

                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-link p-0 text-decoration-none">
                            Logout
                        </button>
                    </form>

                @endguest

            </div>

        </div>

        <hr>

        <div class="footer-bottom">
            © {{ date('Y') }} StockFlow. All rights reserved.
        </div>

    </div>

</footer>

@endsection
