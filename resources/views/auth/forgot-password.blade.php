@extends('layouts.app')

@section('title', 'Forgot Password - Medical Store')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div class="page-title"><h1>Forgot Password</h1></div>
                <div class="breadcrumbs">
                    <a href="{{ url('/') }}">Home</a>
                    <span class="title"><i class="icon anm anm-angle-right-l"></i>My Account</span>
                    <span class="main-title fw-bold"><i class="icon anm anm-angle-right-l"></i>Forgot Password</span>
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

                    <form method="POST" action="{{ route('password.email') }}" class="customer-form">
                        @csrf

                        <h2 class="text-center fs-4 mb-3">Forgot Password</h2>
                        <p class="text-center mb-4">Please enter your email address below. You will receive a link to reset your password.</p>

                        {{-- Success Status --}}
                        @if (session('status'))
                            <div class="alert alert-success rounded-5 mb-3">
                                {{ session('status') }}
                            </div>
                        @endif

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
                            <div class="form-group col-12 mb-4">
                                <label for="CustomerEmail" class="d-none">Enter your email <span class="required">*</span></label>
                                <input type="email"
                                       name="email"
                                       id="CustomerEmail"
                                       placeholder="Enter your email address"
                                       value="{{ old('email') }}"
                                       required
                                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" />
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="form-group col-12 mb-0">
                                <div class="login-remember-forgot d-flex justify-content-between align-items-center">
                                    <input type="submit" class="btn btn-primary btn-lg" value="Send Reset Link" />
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