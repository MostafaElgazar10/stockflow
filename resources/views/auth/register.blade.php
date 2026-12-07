
@extends('layouts.auth')

@section('title', 'Create Account - StockFlow')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- Brand Panel --}}
        <div class="auth-brand-panel">

            <div class="auth-brand">
                <i class="bi bi-box-seam"></i>
                StockFlow
            </div>

            <h2>Start Managing Your Inventory!</h2>

            <p>
                Create your account and take control of your products,
                categories and inventory operations.
            </p>

            <div class="auth-brand-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

        </div>

        {{-- Register Form --}}
        <div class="auth-form-panel">

            <a href="{{ route('home') }}" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Home
            </a>

            <h2>Create Account</h2>

            <p class="auth-subtitle">
                Fill in your details to get started.
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    Please check your information and try again.
                </div>
            @endif

            <form action="{{ route('register.store') }}"
                  method="POST"
                  class="auth-form">

                @csrf

                {{-- Name --}}
                <div class="mb-3">

                    <label class="form-label">Full Name</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Enter your full name"
                        autocomplete="name"
                        required
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                {{-- Email --}}
                <div class="mb-3">

                    <label class="form-label">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="name@example.com"
                        autocomplete="email"
                        required
                    >

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="mb-3">

                    <label class="form-label">Password</label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="registerPassword"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimum 8 characters"
                            autocomplete="new-password"
                            required
                        >

                        <button type="button"
                                class="password-toggle"
                                onclick="togglePassword('registerPassword', this)"
                                aria-label="Show password">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    @error('password')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Confirm Password --}}
                <div class="mb-4">

                    <label class="form-label">Confirm Password</label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password_confirmation"
                            id="confirmPassword"
                            class="form-control"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            required
                        >

                        <button type="button"
                                class="password-toggle"
                                onclick="togglePassword('confirmPassword', this)"
                                aria-label="Show password">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>

                <button type="submit" class="auth-submit">
                    Create Account
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div class="auth-footer">

                Already have an account?

                <a href="{{ route('login') }}" class="auth-link">
                    Login
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
@push('scripts')
    <script src="{{ asset('js/auth/password-toggle.js') }}"></script>
@endpush