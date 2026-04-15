{{-- Mobile Menu --}}
<div class="mobile-nav-wrapper mobileMenu-bg-black" role="navigation">
    <div class="closemobileMenu">Close Menu <i class="icon anm anm-times-l"></i></div>
    <ul id="MobileNav" class="mobile-nav">

        <li class="lvl1 parent dropdown">
            <a href="{{ url('/') }}">Home <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li><a href="{{ url('/') }}" class="site-nav">Home - Medical</a></li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown">
            <a href="#">Browse Categories <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li><a href="{{ url('/shop') }}" class="site-nav">Accessories</a></li>
                <li><a href="{{ url('/shop') }}" class="site-nav">Pharmacy</a></li>
                <li><a href="{{ url('/shop') }}" class="site-nav">Health &amp; Nutrition</a></li>
                <li><a href="{{ url('/shop') }}" class="site-nav">Blood Pressure</a></li>
                <li><a href="{{ url('/shop') }}" class="site-nav">First Aid</a></li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown">
            <a href="#">Shop <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li><a href="{{ url('/shop/grid') }}" class="site-nav">Shop Grid View</a></li>
                <li><a href="{{ url('/shop/list') }}" class="site-nav">Shop List View</a></li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown">
            <a href="#">Pages <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li><a href="{{ url('/about') }}" class="site-nav">About Us</a></li>
                <li><a href="{{ url('/contact') }}" class="site-nav">Contact Us</a></li>
                <li><a href="{{ url('/faq') }}" class="site-nav">FAQs</a></li>
            </ul>
        </li>

        <li class="lvl1 parent dropdown">
            <a href="{{ url('/blog') }}">Blog <i class="icon anm anm-angle-down-l"></i></a>
            <ul class="lvl-2">
                <li><a href="{{ url('/blog') }}" class="site-nav">Blog Grid</a></li>
                <li><a href="{{ url('/blog/list') }}" class="site-nav">Blog List</a></li>
            </ul>
        </li>

        <li class="mobile-menu-bottom">
            <div class="mobile-links">
                <ul class="list-inline d-inline-flex flex-column w-100">

                    @guest
                        <li>
                            <a href="{{ route('login') }}" class="d-flex align-items-center">
                                <i class="icon anm anm-sign-in-al"></i> Sign In
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="d-flex align-items-center">
                                <i class="icon anm anm-user-al"></i> Register
                            </a>
                        </li>
                    @endguest

                    @auth
                        <li>
                            <a href="{{ url('/my-account') }}" class="d-flex align-items-center">
                                <i class="icon anm anm-user-cil"></i> {{ Auth::user()->name }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/wishlist') }}" class="d-flex align-items-center">
                                <i class="icon anm anm-heart-l"></i> Wishlist
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" id="mobile-logout-form">
                                @csrf
                            </form>
                            <a href="#"
                               onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();"
                               class="d-flex align-items-center">
                                <i class="icon anm anm-sign-out-al"></i> Sign Out
                            </a>
                        </li>
                    @endauth

                    <li class="title h5">Need Help?</li>
                    <li>
                        <a href="tel:801234564790" class="d-flex align-items-center">
                            <i class="icon anm anm-phone-l"></i> (+80) 123 456 4790
                        </a>
                    </li>
                    <li>
                        <a href="mailto:info@example.com" class="d-flex align-items-center">
                            <i class="icon anm anm-envelope-l"></i> info@example.com
                        </a>
                    </li>
                </ul>
            </div>
            <div class="mobile-follow mt-2">
                <h5 class="title">Follow Us</h5>
                <ul class="list-inline social-icons d-inline-flex mt-1">
                    <li class="list-inline-item"><a href="#" title="Facebook"><i class="icon anm anm-facebook-f"></i></a></li>
                    <li class="list-inline-item"><a href="#" title="Twitter"><i class="icon anm anm-twitter"></i></a></li>
                    <li class="list-inline-item"><a href="#" title="Instagram"><i class="icon anm anm-instagram"></i></a></li>
                    <li class="list-inline-item"><a href="#" title="Youtube"><i class="icon anm anm-youtube"></i></a></li>
                </ul>
            </div>
        </li>

    </ul>
</div>
{{-- End Mobile Menu --}}