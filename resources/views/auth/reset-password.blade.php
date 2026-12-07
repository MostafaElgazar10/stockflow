
@extends('layouts.auth')

@section('title', 'Reset Password - StockFlow')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- Brand Panel --}}
        <div class="auth-brand-panel">

            <div class="auth-brand">
                <i class="bi bi-box-seam"></i>
                StockFlow
            </div>

            <h2>Create a New Password</h2>

            <p>
                Secure your account with a strong password.
                Choose a password that you haven't used before.
            </p>

            <div class="auth-brand-icon">
                <i class="bi bi-shield-check"></i>
            </div>

        </div>

        {{-- Reset Password Form --}}
        <div class="auth-form-panel">

            <a href="{{ route('login') }}" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Login
            </a>

            <h2>Reset Password</h2>

            <p class="auth-subtitle">
                Enter your new password below.
            </p>

            {{-- Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                action="{{ route('password.update') }}"
                method="POST"
                class="auth-form"
            >

                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                {{-- Email --}}
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $email) }}"
                        class="form-control @error('email') is-invalid @enderror"
                        autocomplete="email"
                        required
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- New Password --}}
                <div class="mb-3">

                    <label for="newPassword" class="form-label">
                        New Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="newPassword"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter new password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('newPassword', this)"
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

                {{-- Confirm Password --}}
                <div class="mb-4">

                    <label for="confirmPassword" class="form-label">
                        Confirm New Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password_confirmation"
                            id="confirmPassword"
                            class="form-control"
                            placeholder="Confirm new password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('confirmPassword', this)"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                </div>

                {{-- Submit --}}
                <button type="submit" class="auth-submit">

                    Update Password

                    <i class="bi bi-arrow-right ms-2"></i>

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

@push('scripts')

<script>
    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {

            input.type = 'text';

            icon.classList.replace('bi-eye', 'bi-eye-slash');

            button.setAttribute('aria-label', 'Hide password');
            button.setAttribute('aria-pressed', 'true');

        } else {

            input.type = 'password';

            icon.classList.replace('bi-eye-slash', 'bi-eye');

            button.setAttribute('aria-label', 'Show password');
            button.setAttribute('aria-pressed', 'false');

        }
    }
</script>

@endpush
