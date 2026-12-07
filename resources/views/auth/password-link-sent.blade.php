
@extends('layouts.auth')

@section('title', 'Check Your Email - StockFlow')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- Brand Panel --}}
        <div class="auth-brand-panel">

            <div class="auth-brand">
                <i class="bi bi-box-seam"></i>
                StockFlow
            </div>

            <h2>Almost There!</h2>

            <p>
                We've sent you a password reset link.
                Follow the instructions in your email
                to securely recover your account.
            </p>

            <div class="auth-brand-icon">
                <i class="bi bi-envelope-check"></i>
            </div>

        </div>

        {{-- Confirmation Panel --}}
        <div class="auth-form-panel">

            <div class="text-center mb-4">

                <div class="mb-4">
                    <i class="bi bi-envelope-check"
                       style="font-size: 65px; color: #4f46e5;">
                    </i>
                </div>

                <h2>Check Your Email</h2>

                <p class="auth-subtitle">
                    We've sent a password reset link to:
                </p>

                <strong>
                    {{ session('email') }}
                </strong>

            </div>

            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                Password reset link sent successfully!
            </div>

            <p class="text-center text-muted">
                Please check your inbox and click the
                reset password link to create a new password.
            </p>

            <a href="{{ route('login') }}" class="auth-submit d-block text-center text-decoration-none">
                Back to Login
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

            <div class="auth-footer">
                Didn't receive the email?

                <a href="{{ route('password.request') }}" class="auth-link">
                    Try Again
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
