<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="@yield('description', 'Medical eCommerce Store')">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home - Medical Store')</title>

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />

    {{-- Plugins CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.css') }}">

    {{-- Main Style CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

    @stack('styles')
</head>

<body class="template-index @yield('body_class', 'index-demo11')">

    {{-- Page Wrapper --}}
    <div class="page-wrapper">

        {{-- Top Header --}}
    

        {{-- Main Header --}}
        @include('partials.header')

        {{-- Mobile Menu --}}
        @include('partials.mobile-menu')

        {{-- Page Content --}}
        <div id="page-content" class="mb-0">
            @yield('content')
        </div>

        {{-- Footer --}}
        @include('partials.footer')

        {{-- Scroll Top --}}
        <div id="site-scroll" class="rounded-5">
            <i class="icon anm anm-arw-up"></i>
        </div>

        {{-- MiniCart Drawer --}}
        @include('partials.minicart')

        {{-- Modals --}}
        @include('partials.modals')

    </div>
    {{-- End Page Wrapper --}}

    {{-- Plugins JS --}}
    <script src="{{ asset('assets/js/plugins.js') }}"></script>

    {{-- Main JS --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- Newsletter Modal --}}
    <script>
        $(window).ready(function () {
            setTimeout(function () {
                $('#newsletter_modal').modal("show");
            }, 7000);
        });
    </script>

    @stack('scripts')
</body>
</html>