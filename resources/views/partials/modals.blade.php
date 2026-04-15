{{-- Newsletter Modal --}}
<div class="newsletter-modal style3 modal fade" id="newsletter_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-5">
            <div class="modal-body p-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="newsletter-wrap d-flex flex-column">
                    <div class="newsltr-img d-none d-md-block">
                        <img class="rounded-5 rounded-bottom-0 blur-up lazyload"
                             src="{{ asset('assets/images/newsletter/newsletter-s6.jpg') }}"
                             alt="Newsletter" width="582" height="202" />
                    </div>
                    <div class="newsltr-text text-center">
                        <div class="wraptext mw-100">
                            <h2 class="title text-transform-none">Join Our Newsletter</h2>
                            <p class="text">Stay Informed! Monthly Tips, Tracks and Discount.</p>
                            <form action="{{ url('/newsletter') }}" method="post" class="mcNewsletter mb-3">
                                @csrf
                                <div class="input-group">
                                    <input type="email" class="form-control newsletter-input rounded-5 rounded-end-0"
                                           name="email" placeholder="Enter your email address..." required />
                                    <button type="submit"
                                            class="input-group-btn btn btn-secondary newsletter-submit rounded-5 rounded-start-0"
                                            name="commit">Subscribe</button>
                                </div>
                            </form>
                            <div class="customCheckbox clearfix justify-content-center">
                                <input id="dontshow" name="newsPopup" type="checkbox" />
                                <label for="dontshow" class="mb-0">Don't show this popup again</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Newsletter Modal --}}