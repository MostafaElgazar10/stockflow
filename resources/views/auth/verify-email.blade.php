
@extends('layouts.auth')

@section('title', 'Verify Email - StockFlow')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- Brand Panel --}}
        <div class="auth-brand-panel">

            <div class="auth-brand">
                <i class="bi bi-box-seam"></i>
                StockFlow
            </div>

            <h2>One Last Step!</h2>

            <p>
                Verify your email address to activate your
                StockFlow account and access your inventory.
            </p>

            <div class="auth-brand-icon">
                <i class="bi bi-shield-check"></i>
            </div>

        </div>

        {{-- Verification Panel --}}
        <div class="auth-form-panel">

            <div class="text-center mb-4">

                <div class="mb-4">
                    <i class="bi bi-envelope-check"
                       style="font-size: 65px; color: #4f46e5;">
                    </i>
                </div>

                <h2>Verify Your Email</h2>

                <p class="auth-subtitle">
                    Thanks for creating a StockFlow account!
                    Please verify your email address by clicking
                    the link we just sent you.
                </p>

            </div>

            {{-- Success Message --}}
            @if(session('status') === 'verification-link-sent')
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    A new verification link has been sent to your email!
                </div>
            @endif

            {{-- Verification Button --}}
            <form
                action="{{ route('verification.send') }}"
                method="POST"
            >
                @csrf

                <button type="submit" class="auth-submit">
                    Resend Verification Email
                    <i class="bi bi-send ms-2"></i>
                </button>

            </form>

            {{-- Logout --}}
            <div class="auth-footer">

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="auth-link border-0 bg-transparent">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
