
@extends('layouts.auth')

@section('title', 'Login - StockFlow')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- Brand Panel --}}
        <div class="auth-brand-panel">

            <div class="auth-brand">
                <i class="bi bi-box-seam"></i>
                StockFlow
            </div>

            <h2>Welcome Back!</h2>

            <p>
                Manage your inventory smarter, track your products
                and keep your business organized with StockFlow.
            </p>

            <div class="auth-brand-icon">
                <i class="bi bi-boxes"></i>
            </div>

        </div>

        {{-- Login Form --}}
        <div class="auth-form-panel">

            <a href="{{ route('home') }}" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Home
            </a>

            <h2>Login</h2>

            <p class="auth-subtitle">
                Enter your account details to continue.
            </p>

            {{-- Success Message --}}
            @if(session('status'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Please check your information and try again.
                </div>
            @endif

            <form action="{{ route('login.store') }}"
                  method="POST"
                  class="auth-form">

                @csrf

                {{-- Email --}}
                <div class="mb-3">

                    <label class="form-label" for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="name@example.com"
                        autocomplete="email"
                        required
                        autofocus
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="mb-3">

                    <label class="form-label" for="loginPassword">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="loginPassword"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('loginPassword', this)"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                    @error('password')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="form-check-input"
                            id="remember"
                            @checked(old('remember'))
                        >

                        <label class="form-check-label small"
                               for="remember">
                            Remember Me
                        </label>

                    </div>

                    <a href="{{ route('password.request') }}"
                       class="auth-link small">
                        Forgot Password?
                    </a>

                </div>

                {{-- Submit --}}
                <button type="submit" class="auth-submit">

                    Login

                    <i class="bi bi-arrow-right ms-2"></i>

                </button>

            </form>

            {{-- Register Link --}}
            <div class="auth-footer">

                Don't have an account?

                <a href="{{ route('register') }}" class="auth-link">
                    Create Account
                </a>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/auth/password-toggle.js') }}"></script>
@endpush