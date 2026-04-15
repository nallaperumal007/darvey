@extends('layouts.app')

@section('title', 'Home - Medical Store')
@section('body_class', 'template-index index-demo11')

@section('content')

    {{-- Slideshow --}}
    <section class="slideshow slideshow-wrapper">
        <div class="container">
            <div class="row">

                {{-- Sidebar Category --}}
                <div class="col-12 col-lg-3 d-none d-lg-block">
                    <div class="header-vertical-menu">
                        <div class="vertical-menu-content rounded-5 rounded-top-0">
                            <ul class="menuList">
                                <li><a href="{{ url('/shop') }}" class="nav-link">Accessories</a></li>
                                <li><a href="{{ url('/shop') }}" class="nav-link">Pharmacy</a></li>
                                <li><a href="{{ url('/shop') }}" class="nav-link">Health &amp; Nutrition</a></li>
                                <li><a href="{{ url('/shop') }}" class="nav-link">Blood Pressure</a></li>
                                <li><a href="{{ url('/shop') }}" class="nav-link">First Aid</a></li>
                            </ul>
                            <div class="moreCategories border-0">View All Categories</div>
                        </div>
                    </div>
                </div>

                {{-- Slider --}}
                <div class="col-12 col-lg-9">
                    <div class="home-slideshow slideshow-medium slick-arrow-dots rounded-pill-dots">
                        <div class="slide">
                            <div class="slideshow-wrap rounded-5">
                                <img class="rounded-5 blur-up lazyload"
                                     src="{{ asset('assets/images/slideshow/demo11-banner1.jpg') }}"
                                     alt="slideshow" width="1000" height="554" />
                                <div class="slideshow-content slideshow-overlay middle-left">
                                    <div class="slideshow-content-in">
                                        <div class="wrap-caption animation style2">
                                            <p class="ss-small-title text-muted">Flat 25% Off Medicine</p>
                                            <h2 class="ss-mega-title text-transform-none">
                                                Best Online Medical <br/>Shopping now
                                            </h2>
                                            <p class="ss-sub-title xs-hide">It is a long established fact</p>
                                            <div class="ss-btnWrap">
                                                <a class="btn btn-primary rounded-5" href="{{ url('/shop') }}">
                                                    Discover Now!
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="slide">
                            <div class="slideshow-wrap rounded-5">
                                <img class="rounded-5 blur-up lazyload"
                                     src="{{ asset('assets/images/slideshow/demo11-banner1.jpg') }}"
                                     alt="slideshow" width="1000" height="554" />
                                <div class="slideshow-content slideshow-overlay middle-left">
                                    <div class="slideshow-content-in">
                                        <div class="wrap-caption animation style2">
                                            <p class="ss-small-title text-muted">Save 50% In The Week</p>
                                            <h2 class="ss-mega-title text-transform-none">
                                                Top Medicine <br/>Online Exclusive
                                            </h2>
                                            <div class="ss-btnWrap">
                                                <a class="btn btn-primary rounded-5" href="{{ url('/shop') }}">
                                                    Shop Collection
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    {{-- End Slideshow --}}

    {{-- Popular Categories --}}
    <section class="section collection-slider pb-0">
        <div class="container">
            <div class="section-header">
                <p class="mb-2 mt-0">Shop by category</p>
                <h2>Popular Collections</h2>
            </div>
            <div class="collection-slider-5items gp15 arwOut5 hov-arrow">
                @foreach([
                    ["Men's Jackets", 20],
                    ["Tops", 13],
                    ["T-Shirts", 18],
                    ["Shoes", 11],
                    ["Shorts", 28],
                    ["Sunglasses", 24],
                ] as [$name, $count])
                <div class="category-item zoomscal-hov">
                    <a href="{{ url('/shop') }}" class="category-link clr-none">
                        <div class="zoom-scal zoom-scal-nopb rounded-3">
                            <img class="blur-up lazyload"
                                 src="{{ asset('assets/images/collection/sub-collection1.jpg') }}"
                                 alt="{{ $name }}" width="365" height="365" />
                        </div>
                        <div class="details mt-3 text-center">
                            <h4 class="category-title mb-0">{{ $name }}</h4>
                            <p class="counts">{{ $count }} Products</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- End Popular Categories --}}

    {{-- Products With Tabs --}}
    <section class="section product-slider tab-slider-product pb-0">
        <div class="container">
            <div class="tabs-listing">
                <div class="section-header style2 d-flex-center justify-content-sm-between">
                    <div class="section-header-left text-start">
                        <h2 class="mb-0">Trending This Week</h2>
                    </div>
                    <div class="section-header-right text-start text-sm-end mt-3 mt-sm-0">
                        <ul class="nav nav-tabs style1 mb-0" id="productTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#bestsellers" type="button">Bestseller</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#newarrivals" type="button">New Arrivals</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#toprated" type="button">Top Rated</button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="tab-content" id="productTabsContent">

                    {{-- Bestsellers --}}
                    <div class="tab-pane show active" id="bestsellers" role="tabpanel">
                        <div class="product-slider-5items gp10 arwOut5 hov-arrow grid-products">
                            @for($i = 1; $i <= 6; $i++)
                            <div class="item col-item">
                                <div class="product-box border bg-white rounded-5">
                                    <div class="product-image m-0">
                                        <a href="{{ url('/product/'.$i) }}" class="product-img rounded-5 rounded-bottom-0">
                                            <img class="blur-up lazyload"
                                                 src="{{ asset('assets/images/products/md-pro1.jpg') }}"
                                                 alt="Product" width="600" height="600" />
                                        </a>
                                        <div class="product-labels radius"><span class="lbl on-sale">Sale</span></div>
                                    </div>
                                    <div class="product-details text-center">
                                        <div class="product-vendor">Syrup</div>
                                        <div class="product-name">
                                            <a href="{{ url('/product/'.$i) }}">Medical Product {{ $i }}</a>
                                        </div>
                                        <div class="product-price">
                                            <span class="price old-price">$114.00</span>
                                            <span class="price">$99.00</span>
                                        </div>
                                        <div class="product-review">
                                            <i class="icon anm anm-star"></i><i class="icon anm anm-star"></i>
                                            <i class="icon anm anm-star"></i><i class="icon anm anm-star"></i>
                                            <i class="icon anm anm-star-o"></i>
                                            <span class="caption hidden ms-1">3 Reviews</span>
                                        </div>
                                        <div class="product-delivery-time">Shipping within 3 days</div>
                                        <div class="button-bottom-action style11">
                                            <a href="{{ url('/wishlist') }}" class="btn btn-icon wishlist rounded-5">
                                                <i class="icon anm anm-heart-l"></i>
                                            </a>
                                            <a href="#addtocart_modal" class="btn btn-primary addtocart rounded-5"
                                               data-bs-toggle="modal" data-bs-target="#addtocart_modal">
                                                <i class="icon anm anm-bag-l me-2"></i>
                                                <span class="text">Add to Cart</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>

                    {{-- New Arrivals --}}
                    <div class="tab-pane" id="newarrivals" role="tabpanel">
                        <div class="product-slider-5items gp10 arwOut5 hov-arrow grid-products">
                            @for($i = 1; $i <= 6; $i++)
                            <div class="item col-item">
                                <div class="product-box border bg-white rounded-5">
                                    <div class="product-image m-0">
                                        <a href="{{ url('/product/'.$i) }}" class="product-img rounded-5 rounded-bottom-0">
                                            <img class="blur-up lazyload"
                                                 src="{{ asset('assets/images/products/md-pro1.jpg') }}"
                                                 alt="Product" width="600" height="600" />
                                        </a>
                                        <div class="product-labels radius"><span class="lbl pr-label3">New</span></div>
                                    </div>
                                    <div class="product-details text-center">
                                        <div class="product-vendor">Capsule</div>
                                        <div class="product-name">
                                            <a href="{{ url('/product/'.$i) }}">New Arrival Product {{ $i }}</a>
                                        </div>
                                        <div class="product-price"><span class="price">$128.00</span></div>
                                        <div class="button-bottom-action style11">
                                            <a href="#addtocart_modal" class="btn btn-primary addtocart rounded-5"
                                               data-bs-toggle="modal" data-bs-target="#addtocart_modal">
                                                <i class="icon anm anm-bag-l me-2"></i>
                                                <span>Add to Cart</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>

                    {{-- Top Rated --}}
                    <div class="tab-pane" id="toprated" role="tabpanel">
                        <div class="product-slider-5items gp10 arwOut5 hov-arrow grid-products">
                            @for($i = 1; $i <= 6; $i++)
                            <div class="item col-item">
                                <div class="product-box border bg-white rounded-5">
                                    <div class="product-image m-0">
                                        <a href="{{ url('/product/'.$i) }}" class="product-img rounded-5 rounded-bottom-0">
                                            <img class="blur-up lazyload"
                                                 src="{{ asset('assets/images/products/md-pro1.jpg') }}"
                                                 alt="Product" width="600" height="600" />
                                        </a>
                                    </div>
                                    <div class="product-details text-center">
                                        <div class="product-vendor">Medicines</div>
                                        <div class="product-name">
                                            <a href="{{ url('/product/'.$i) }}">Top Rated Product {{ $i }}</a>
                                        </div>
                                        <div class="product-price"><span class="price">$99.00</span></div>
                                        <div class="button-bottom-action style11">
                                            <a href="#addtocart_modal" class="btn btn-primary addtocart rounded-5"
                                               data-bs-toggle="modal" data-bs-target="#addtocart_modal">
                                                <i class="icon anm anm-bag-l me-2"></i>
                                                <span>Add to Cart</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    {{-- End Products With Tabs --}}

    {{-- Blog Post --}}
    <section class="section home-blog-post pb-0">
        <div class="container">
            <div class="section-header style2 d-flex-center justify-content-sm-between">
                <div class="section-header-left text-start">
                    <h2 class="mb-0">Latest from our Blog</h2>
                </div>
                <div class="section-header-right text-sm-end mt-2 mt-sm-0">
                    <a href="{{ url('/blog') }}" class="btn btn-primary rounded-5">
                        View Blog <i class="icon anm anm-angle-right ms-2"></i>
                    </a>
                </div>
            </div>
            <div class="blog-slider-3items gp15 arwOut5 hov-arrow">
                @foreach([
                    ['New shop collection our shop', 'Medical', 'Jan 02, 2023'],
                    ['Gift ideas for everyone', 'Accessories', 'Jan 24, 2023'],
                    ['Sales with best collection', 'Life Style', 'Feb 14, 2023'],
                ] as [$title, $tag, $date])
                <div class="blog-item">
                    <div class="blog-article zoomscal-hov bg-white rounded-5">
                        <div class="blog-img">
                            <a class="featured-image rounded-5 rounded-bottom-0 zoom-scal m-0"
                               href="{{ url('/blog/1') }}">
                                <img class="blur-up lazyload"
                                     src="{{ asset('assets/images/blog/post-mdl1.jpg') }}"
                                     alt="{{ $title }}" width="740" height="410" />
                            </a>
                        </div>
                        <div class="blog-content text-center p-4">
                            <div class="blog-tag text-transform-none">
                                <a class="opacity-50" href="#">{{ $tag }}</a>
                            </div>
                            <h2 class="h3 text-none">
                                <a href="{{ url('/blog/1') }}">{{ $title }}</a>
                            </h2>
                            <ul class="publish-detail d-flex-wrap justify-content-center">
                                <li>Posted by: User</li>
                                <li><time>{{ $date }}</time></li>
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- End Blog Post --}}

    {{-- Brand Logo --}}
    <section class="section logo-section">
        <div class="container container-1330">
            <div class="brands-list">
                <div class="brands-row logo-bar logo-slider-6items gp10 arwOut5 hov-arrow">
                    @for($i = 1; $i <= 7; $i++)
                    <div class="brands-logo">
                        <a href="{{ url('/shop') }}" class="zoom-scal zoom-scal-nopb rounded-5">
                            <img class="rounded-5 blur-up lazyload"
                                 src="{{ asset('assets/images/logo/brandlogo1.png') }}"
                                 alt="Brand Logo" width="194" height="97" />
                        </a>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
    {{-- End Brand Logo --}}

@endsection