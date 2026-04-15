@extends('layouts.app')

@section('title', 'Reset Password - Medical Store')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div class="page-title"><h1>Reset Password</h1></div>
                <div class="breadcrumbs">
                    <a href="{{ url('/') }}">Home</a>
                    <span class="title"><i class="icon anm anm-angle-right-l"></i>My Account</span>
                    <span class="main-title fw-bold"><i class="icon anm anm-angle-right-l"></i>Reset Password</span>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Page Header --}}

{{-- Main Content --}}
<div class="container">
    <div class="login-register">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-8 offset-md-2 col-lg-6 offset-lg-3">
                <div class="inner h-100">

                    <form method="POST" action="{{ route('password.update') }}" class="customer-form">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}" />

                        <h2 class="text-center fs-4 mb-4">Set New Password</h2>

                        {{-- Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-5 mb-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-row">

                            {{-- Email --}}
                            <div class="form-group col-12">
                                <label for="CustomerEmail" class="d-none">Email <span class="required">*</span></label>
                                <input type="email"
                                       name="email"
                                       id="CustomerEmail"
                                       placeholder="Your email address"
                                       value="{{ old('email', $email ?? '') }}"
                                       required
                                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" />
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- New Password --}}
                            <div class="form-group col-12">
                                <label for="CustomerPassword" class="d-none">New Password <span class="required">*</span></label>
                                <input type="password"
                                       name="password"
                                       id="CustomerPassword"
                                       placeholder="New Password (min 8 characters)"
                                       required
                                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}" />
                                @error('password')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="form-group col-12">
                                <label for="CustomerConfirmPassword" class="d-none">Confirm Password <span class="required">*</span></label>
                                <input type="password"
                                       name="password_confirmation"
                                       id="CustomerConfirmPassword"
                                       placeholder="Confirm New Password"
                                       required />
                            </div>

                            {{-- Submit --}}
                            <div class="form-group col-12 mb-0">
                                <div class="login-remember-forgot d-flex justify-content-between align-items-center">
                                    <input type="submit" class="btn btn-primary btn-lg" value="Reset Password" />
                                    <a href="{{ route('login') }}" class="d-flex-justify-center btn-link">
                                        <i class="icon anm anm-angle-left-r me-2"></i> Back to Login
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Main Content --}}

@endsection