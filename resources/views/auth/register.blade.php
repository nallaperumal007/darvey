@extends('layouts.app')

@section('title', 'Register - Medical Store')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div class="page-title"><h1>Create an Account</h1></div>
                <div class="breadcrumbs">
                    <a href="{{ url('/') }}">Home</a>
                    <span class="title"><i class="icon anm anm-angle-right-l"></i>My Account</span>
                    <span class="main-title fw-bold"><i class="icon anm anm-angle-right-l"></i>Register</span>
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

                    <form method="POST" action="{{ route('register.store') }}" class="customer-form">
                        @csrf

                        <h2 class="text-center fs-4 mb-4">Register here if you are a new customer</h2>

                        {{-- Global Error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger rounded-5 mb-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Success --}}
                        @if (session('success'))
                            <div class="alert alert-success rounded-5 mb-3">{{ session('success') }}</div>
                        @endif

                        <div class="form-row">

                            {{-- Name --}}
                            <div class="form-group col-12">
                                <label for="CustomerName" class="d-none">Full Name <span class="required">*</span></label>
                                <input type="text"
                                       name="name"
                                       id="CustomerName"
                                       placeholder="Full Name"
                                       value="{{ old('name') }}"
                                       required
                                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}" />
                                @error('name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="form-group col-12">
                                <label for="CustomerEmail" class="d-none">Email <span class="required">*</span></label>
                                <input type="email"
                                       name="email"
                                       id="CustomerEmail"
                                       placeholder="Email"
                                       value="{{ old('email') }}"
                                       required
                                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" />
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="form-group col-12">
                                <label for="CustomerPassword" class="d-none">Password <span class="required">*</span></label>
                                <input type="password"
                                       name="password"
                                       id="CustomerPassword"
                                       placeholder="Password (min 8 characters)"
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
                                       placeholder="Confirm Password"
                                       required />
                            </div>

                            {{-- Agree Checkbox --}}
                            <div class="form-group col-12">
                                <div class="customCheckbox clearfix">
                                    <input id="agree" name="agree" type="checkbox" value="1" {{ old('agree') ? 'checked' : '' }} required />
                                    <label for="agree"> I agree to <a href="#" class="text-link">Terms &amp; Policy</a>.</label>
                                </div>
                                @error('agree')
                                    <span class="text-danger small d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="form-group col-12 mb-0">
                                <input type="submit" class="btn btn-primary btn-lg w-100" value="Register" />
                            </div>
                        </div>

                        <div class="login-divide"><span class="login-divide-text">OR</span></div>

                        <p class="text-center fs-6 text-muted mb-3">Or Sign up with</p>
                        <div class="login-social d-flex-justify-center">
                            <a class="social-link facebook rounded-5 d-flex-justify-center" href="#">
                                <i class="icon anm anm-facebook-f me-2"></i> Facebook
                            </a>
                            <a class="social-link google rounded-5 d-flex-justify-center" href="#">
                                <i class="icon anm anm-google-plus-g me-2"></i> Google
                            </a>
                        </div>

                        <div class="login-signup-text mt-4 mb-2 fs-6 text-center text-muted">
                            Already have an account?
                            <a href="{{ route('login') }}" class="btn-link">Login now</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Main Content --}}

@endsection