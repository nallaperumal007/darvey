{{-- MiniCart Drawer --}}
<div id="minicart-drawer" class="minicart-right-drawer offcanvas offcanvas-end" tabindex="-1">

    {{-- Cart Empty --}}
    <div id="cartEmpty" class="cartEmpty d-flex-justify-center flex-column text-center p-3 text-muted d-none">
        <div class="minicart-header d-flex-center justify-content-between w-100">
            <h4 class="fs-6 body-font">Your cart (0 Items)</h4>
            <button class="close-cart border-0" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="icon anm anm-times-r"></i>
            </button>
        </div>
        <div class="cartEmpty-content mt-4">
            <i class="icon anm anm-bag-l fs-1 text-muted"></i>
            <p class="my-3">No Products in the Cart</p>
            <a href="{{ url('/') }}" class="btn btn-primary cart-btn">Continue shopping</a>
        </div>
    </div>

    {{-- Cart Content --}}
    <div id="cart-drawer" class="block block-cart">
        <div class="minicart-header">
            <button class="close-cart border-0" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="icon anm anm-times-r"></i>
            </button>
            <h4 class="fs-6 body-font">Your cart (2 Items)</h4>
        </div>

        <div class="minicart-content">
            <ul class="m-0 clearfix">
                <li class="item d-flex justify-content-center align-items-center">
                    <a class="product-image" href="{{ url('/product/1') }}">
                        <img class="rounded-5 blur-up lazyload"
                             src="{{ asset('assets/images/products/cart-product-img1.jpg') }}"
                             alt="product" width="120" height="170" />
                    </a>
                    <div class="product-details">
                        <a class="product-title" href="{{ url('/product/1') }}">Lorem Ipsum is simply</a>
                        <div class="variant-cart my-2">Black / XL</div>
                        <div class="priceRow">
                            <div class="product-price"><span class="price">$54.00</span></div>
                        </div>
                    </div>
                    <div class="qtyDetail text-center">
                        <div class="qtyField">
                            <a class="qtyBtn minus" href="#"><i class="icon anm anm-minus-r"></i></a>
                            <input type="text" name="quantity" value="1" class="qty rounded-5">
                            <a class="qtyBtn plus" href="#"><i class="icon anm anm-plus-r"></i></a>
                        </div>
                        <a href="#" class="remove"><i class="icon anm anm-times-r"></i></a>
                    </div>
                </li>
            </ul>
        </div>

        <div class="minicart-bottom">
            <div class="subtotal clearfix my-3">
                <div class="totalInfo clearfix">
                    <span>Total:</span>
                    <span class="item product-price">$54.00</span>
                </div>
            </div>
            <div class="minicart-action d-flex mt-3">
                <a href="{{ url('/checkout') }}" class="proceed-to-checkout btn btn-primary rounded-5 w-50 me-1">Check Out</a>
                <a href="{{ url('/cart') }}" class="cart-btn btn btn-secondary rounded-5 w-50 ms-1">View Cart</a>
            </div>
        </div>
    </div>

</div>
{{-- End MiniCart Drawer --}}