{{-- Top Header --}}
<div class="top-header header-11">
    <div class="container">
        <div class="row align-items-center">

            {{-- Left: User Links --}}
            <div class="col-2 col-sm-1 col-md-1 col-lg-4 text-left">
                <div class="links-dropdown position-relative">
                    <span class="user-menu d-block d-lg-none">
                        <i class="icon anm anm-user-l"></i>
                    </span>
                    <ul class="user-links list-inline d-inline-flex flex-column flex-lg-row">
                        <li class="list-inline-item"><a href="{{ url('compare') }}">Compare</a></li>
                        <li class="list-inline-item"><a href="{{ url('my-account') }}">My Orders</a></li>
                        <li class="list-inline-item"><a href="{{ url('my-account') }}">Order Tracking</a></li>
                        <li class="list-inline-item"><a href="{{ url('checkout') }}">Checkout</a></li>
                    </ul>
                </div>
            </div>

            {{-- Center: Promo Text --}}
            <div class="col-12 col-sm-7 col-md-7 col-lg-4 text-center d-none d-sm-block">
                <div class="promo-items promo-slider-1items">
                    <div class="item">20% Discount all New customers</div>
                </div>
            </div>

            {{-- Right: Language & Currency --}}
            <div class="col-10 col-sm-4 col-md-4 col-lg-4 text-right d-flex align-items-center justify-content-end">

                {{-- Language Picker --}}
                <div class="select-wrap language-picker float-start">
                    <ul class="default-option">
                        <li>
                            <div class="option english">
                                <div class="icon">
                                    <img src="{{ asset('assets/images/flag/english.png') }}" width="24" height="24" alt="english" />
                                </div>
                                <span>English</span>
                            </div>
                        </li>
                    </ul>
                    <ul class="select-ul rounded-5 overflow-hidden">
                        <li>
                            <div class="option english">
                                <div class="icon"><img src="{{ asset('assets/images/flag/english.png') }}" alt="english" width="24" height="24" /></div>
                                <span>English</span>
                            </div>
                        </li>
                        <li>
                            <div class="option arabic">
                                <div class="icon"><img src="{{ asset('assets/images/flag/arabic.png') }}" alt="arabic" width="24" height="24" /></div>
                                <span>Arabic</span>
                            </div>
                        </li>
                        <li>
                            <div class="option french">
                                <div class="icon"><img src="{{ asset('assets/images/flag/french.png') }}" alt="french" width="24" height="24" /></div>
                                <span>French</span>
                            </div>
                        </li>
                    </ul>
                </div>

                {{-- Currency Picker --}}
                <div class="select-wrap currency-picker float-start">
                    <ul class="default-option">
                        <li>
                            <div class="option USD">
                                <div class="icon"><img src="{{ asset('assets/images/flag/usd.png') }}" alt="usd" width="24" height="24" /></div>
                                <span>USD</span>
                            </div>
                        </li>
                    </ul>
                    <ul class="select-ul rounded-5 overflow-hidden">
                        <li>
                            <div class="option USD">
                                <div class="icon"><img src="{{ asset('assets/images/flag/usd.png') }}" alt="usd" width="24" height="24" /></div>
                                <span>USD</span>
                            </div>
                        </li>
                        <li>
                            <div class="option EUR">
                                <div class="icon"><img src="{{ asset('assets/images/flag/eur.png') }}" alt="eur" width="24" height="24" /></div>
                                <span>EUR</span>
                            </div>
                        </li>
                        <li>
                            <div class="option GBP">
                                <div class="icon"><img src="{{ asset('assets/images/flag/gbp.png') }}" alt="gbp" width="24" height="24" /></div>
                                <span>GBP</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
{{-- End Top Header --}}