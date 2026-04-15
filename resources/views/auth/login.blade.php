@extends('layouts.app')

@section('title', 'Login - Medical Store')
@section('body_class', 'template-index index-demo11')

@section('content')

<!--Page Content-->
<div id="page-content">

    <!--Breadcrumb-->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title text-center">
                        <h1>Login</h1>
                        <ul class="breadcrumb d-flex justify-content-center list-inline mb-0 mt-2">
                            <li class="list-inline-item">
                                <a href="{{ url('/') }}">Home</a>
                            </li>
                            <li class="list-inline-item">
                                <span><i class="icon anm anm-angle-right-l"></i></span>
                            </li>
                            <li class="list-inline-item active">Login</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End Breadcrumb-->

    <!--Login Section-->
    <section class="section login-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-5">

                    <div class="login-register-box border rounded-5 p-4 p-md-5">

                        <!--Login Title-->
                        <div class="section-header text-center mb-4">
                            <h2 class="mb-2">Welcome Back</h2>
                            <p class="text-muted mb-0">Sign in to your account to continue</p>
                        </div>
                        <!--End Login Title-->

                        <!--Session Status-->
                        @if (session('status'))
                            <div class="alert alert-success rounded-5 mb-3">
                                {{ session('status') }}
                            </div>
                        @endif
                        <!--End Session Status-->

                        <!--Validation Errors-->
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-5 mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <!--End Validation Errors-->

                        <!--Login Form-->
                        <form method="POST" action="{{ route('login') }}" class="login-form">
                            @csrf

                            <!--Email-->
                            <div class="form-group mb-3">
                                <label for="email" class="form-label fw-500 mb-1">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text rounded-5 rounded-end-0 bg-light border-end-0">
                                        <i class="icon anm anm-envelope-l text-muted"></i>
                                    </span>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control input-text rounded-5 rounded-start-0 border-start-0 @error('email') is-invalid @enderror"
                                        placeholder="Enter your email address"
                                        required
                                        autofocus
                                        autocomplete="username"
                                    />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <!--End Email-->

                            <!--Password-->
                            <div class="form-group mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-500 mb-0">
                                        Password <span class="text-danger">*</span>
                                    </label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-link text-primary small">
                                            Forgot Password?
                                        </a>
                                    @endif
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text rounded-5 rounded-end-0 bg-light border-end-0">
                                        <i class="icon anm anm-lock-r text-muted"></i>
                                    </span>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control input-text rounded-5 rounded-start-0 border-start-0 @error('password') is-invalid @enderror"
                                        placeholder="Enter your password"
                                        required
                                        autocomplete="current-password"
                                    />
                                    <button
                                        type="button"
                                        class="input-group-text rounded-5 rounded-start-0 bg-light border-start-0 toggle-password"
                                        data-target="password"
                                        style="cursor:pointer;"
                                    >
                                        <i class="icon anm anm-eye-l text-muted" id="eye-password"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <!--End Password-->

                            <!--Remember Me-->
                            <div class="form-group mb-4 d-flex align-items-center justify-content-between">
                                <div class="customCheckbox">
                                    <input
                                        type="checkbox"
                                        id="remember_me"
                                        name="remember"
                                    />
                                    <label for="remember_me" class="mb-0 text-muted">
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            <!--End Remember Me-->

                            <!--Submit Button-->
                            <div class="form-group mb-3">
                                <button type="submit" class="btn btn-primary rounded-5 w-100">
                                    <i class="icon anm anm-sign-in-al me-2"></i>
                                    Sign In
                                </button>
                            </div>
                            <!--End Submit Button-->

                            <!--Divider-->
                            <div class="login-divider text-center my-3 position-relative">
                                <span class="bg-white px-3 text-muted small position-relative" style="z-index:1;">
                                    OR
                                </span>
                                <hr class="position-absolute w-100 top-50 start-0 m-0" style="z-index:0;">
                            </div>
                            <!--End Divider-->

                            <!--Social Login-->
                            <div class="social-login mb-3">
                                <a href="#" class="btn btn-outline-secondary rounded-5 w-100 mb-2 d-flex align-items-center justify-content-center gap-2">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844a4.14 4.14 0 01-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z" fill="#4285F4"/>
                                        <path d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 009 18z" fill="#34A853"/>
                                        <path d="M3.964 10.706A5.41 5.41 0 013.682 9c0-.593.102-1.17.282-1.706V4.962H.957A8.996 8.996 0 000 9c0 1.452.348 2.827.957 4.038l3.007-2.332z" fill="#FBBC05"/>
                                        <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 00.957 4.962L3.964 7.294C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
                                    </svg>
                                    Continue with Google
                                </a>
                            </div>
                            <!--End Social Login-->

                            <!--Register Link-->
                            <div class="text-center">
                                <p class="text-muted mb-0">
                                    Don't have an account?
                                    <a href="{{ route('register') }}" class="text-link text-primary fw-500 ms-1">
                                        Create Account
                                    </a>
                                </p>
                            </div>
                            <!--End Register Link-->

                        </form>
                        <!--End Login Form-->

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Login Section-->

</div>
<!--End Page Content-->

@endsection

@push('styles')
<style>
    /* ── Login Page Styles ─────────────────────────── */
    .login-page {
        padding: 60px 0;
        background: #f8f9fa;
    }

    .login-register-box {
        background: #ffffff;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
    }

    /* Input group icons */
    .input-group-text {
        border-color: #dee2e6;
    }

    .form-control:focus {
        border-color: var(--color-primary, #0d6efd);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }

    /* Divider line */
    .login-divider hr {
        border-color: #dee2e6;
    }

    .login-divider span {
        background: #ffffff;
    }

    /* Password toggle */
    .toggle-password:focus {
        outline: none;
        box-shadow: none;
    }

    /* Remember checkbox */
    .customCheckbox {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .customCheckbox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--color-primary, #0d6efd);
        cursor: pointer;
    }

    /* Breadcrumb */
    .breadcrumb-section {
        background: #f1f5f9;
        padding: 20px 0;
        border-bottom: 1px solid #e5e9f0;
    }

    .breadcrumb-section .page-title h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 0;
    }

    .breadcrumb li a {
        color: var(--color-primary, #0d6efd);
        text-decoration: none;
    }

    .breadcrumb li a:hover {
        text-decoration: underline;
    }

    /* Button hover */
    .btn-primary.w-100 {
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    /* Social button */
    .social-login .btn-outline-secondary {
        padding: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #555;
        border-color: #dee2e6;
    }

    .social-login .btn-outline-secondary:hover {
        background: #f8f9fa;
        border-color: #adb5bd;
    }

    /* Alert styling */
    .alert {
        font-size: 14px;
    }

    @media (max-width: 576px) {
        .login-page { padding: 30px 0; }
        .login-register-box { padding: 24px !important; }
    }
</style>
@endpush

@push('scripts')
<script>
    // ── Show / Hide Password Toggle ──────────────────
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input    = document.getElementById(targetId);
            const icon     = document.getElementById('eye-' + targetId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('anm-eye-l');
                icon.classList.add('anm-eye-slash-l');
            } else {
                input.type = 'password';
                icon.classList.remove('anm-eye-slash-l');
                icon.classList.add('anm-eye-l');
            }
        });
    });
</script>
@endpush