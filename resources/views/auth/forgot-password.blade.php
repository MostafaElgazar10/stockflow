
@extends('layouts.auth')

@section('title', 'Forgot Password - StockFlow')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- Brand Panel --}}
        <div class="auth-brand-panel">

            <div class="auth-brand">
                <i class="bi bi-box-seam"></i>
                StockFlow
            </div>

            <h2>Forgot Your Password?</h2>

            <p>
                Don't worry! It happens to everyone.
                Enter your registered email address and
                we'll help you get back into your account.
            </p>

            <div class="auth-brand-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

        </div>

        {{-- Forgot Password Form --}}
        <div class="auth-form-panel">

            <a href="{{ route('login') }}" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Login
            </a>

            <h2>Reset Password</h2>

            <p class="auth-subtitle">
                Enter your email address to receive a password reset link.
            </p>

            {{-- Success Message --}}
            <!-- @if(session('status'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('status') }}
                </div>
            @endif -->

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                action="{{ route('password.email') }}"
                method="POST"
                class="auth-form"
            >

                @csrf

                {{-- Email --}}
                <div class="mb-4">

                    <label for="email" class="form-label">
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

                {{-- Submit --}}
                <button type="submit" class="auth-submit">

                    Send Reset Link

                    <i class="bi bi-send ms-2"></i>

                </button>

            </form>

            <div class="auth-footer">
                Remember your password?

                <a href="{{ route('login') }}" class="auth-link">
                    Login Now
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
