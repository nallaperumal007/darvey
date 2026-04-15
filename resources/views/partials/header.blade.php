<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Header</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons (Font Awesome as fallback) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family: Arial, sans-serif; }

        .top-header {
            background: #f5f5f5;
            font-size: 14px;
        }

        .top-header a {
            color: #000;
            text-decoration: none;
            margin-right: 10px;
        }

        .header-main {
            background: #fff;
        }

        .search-box {
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }

        .search-box select {
            border: none;
            padding: 10px;
            background: #f7f7f7;
        }

        .search-box input {
            border: none;
            padding: 10px;
            width: 100%;
        }

        .search-box button {
            border: none;
            background: white;
            padding: 10px 15px;
        }

        .main-menu {
            border-top: 1px solid #eee;
            background: #fff;
        }

        .category-btn {
            background: #fcb800;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .nav-links a {
            margin: 0 15px;
            color: #000;
            text-decoration: none;
        }

        .icon-box i {
            font-size: 18px;
        }

        .badge-custom {
            background: #fcb800;
            font-size: 10px;
            margin-left: -5px;
        }
    </style>
</head>
<body>

<header>

    {{-- TOP BAR --}}
    <div class="top-header py-2">
        <div class="container d-flex justify-content-between">

            <div>
                <a href="#">About Us</a> |
                <a href="#">Wishlist</a> |
                <a href="#">Order Tracking</a>
            </div>

            <div>
                @guest
                    <a href="{{ route('login') }}">Login</a> |
                    <a href="{{ route('register') }}">Register</a>
                @endguest

                @auth
                    {{ Auth::user()->name }} |
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button style="border:none;background:none;">Logout</button>
                    </form>
                @endauth
            </div>

        </div>
    </div>

    {{-- MAIN HEADER --}}
    <div class="header-main py-3">
        <div class="container">
            <div class="row align-items-center">

                {{-- LOGO --}}
                <div class="col-lg-2">
                    <h2 style="font-weight:bold;">DARVEYS</h2>
                    <small>INDIA</small>
                </div>

                {{-- SEARCH --}}
                <div class="col-lg-6">
                    <form action="#" method="GET">
                        <div class="d-flex search-box">

                            <select>
                                <option>ALL CATEGORIES</option>
                            </select>

                            <input type="text" placeholder="Search for Products...">

                            <button><i class="fa fa-search"></i></button>

                        </div>
                    </form>
                </div>

                {{-- RIGHT SIDE --}}
                <div class="col-lg-4 d-flex justify-content-end align-items-center gap-4">

                    {{-- PHONE --}}
                    <div class="text-center">
                        <strong>9876543210</strong><br>
                        <small>Support 24/7</small>
                    </div>

                    {{-- ICONS --}}
                    <div class="icon-box d-flex gap-3">

                        <a href="#"><i class="fa fa-exchange-alt"></i><span class="badge badge-custom">0</span></a>

                        <a href="#"><i class="fa fa-heart"></i><span class="badge badge-custom">0</span></a>

                        <a href="#"><i class="fa fa-shopping-cart"></i><span class="badge badge-custom">0</span></a>

                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- MENU --}}
    <div class="main-menu py-2">
        <div class="container d-flex justify-content-between align-items-center">

            <div class="category-btn">
                ☰ SHOP BY CATEGORY
            </div>

            <div class="nav-links">
                <a href="#">Special Prices</a>
                <a href="#">Pages</a>
                <a href="#">Shop</a>
                <a href="#">Blog</a>
                <a href="#">FAQs</a>
                <a href="#">Contact</a>
            </div>

            <div>
                🔄 Recently Viewed
            </div>

        </div>
    </div>

</header>

</body>
</html>