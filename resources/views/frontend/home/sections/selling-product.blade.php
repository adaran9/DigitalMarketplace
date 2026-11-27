<section class="selling-product padding-y-120 position-relative z-index-1 overflow-hidden"
            style="background: url({{ asset('assets/frontend/images/thumbs/selling-product-bg.jpg') }});">

            <div class="container container-two">
                <div class="row justify-content-between align-items-center">
                    <div class="col-xl-5">
                        <div class="section-heading style-left style-white flx-between max-w-unset gap-4 mb-0">
                            <div>
                                <h3 class="section-heading__title">Products with the highest weekly sales</h3>
                                <p class="section-heading__desc font-18">Every month we pick some best products for you.
                                    This
                                    month's best web themes &amp; templates have arrived, chosen by our content
                                    specialists.</p>
                            </div>
                            <a href="{{ route('products.index', ['sort' => 'best-selling']) }}" class="btn btn-main btn-lg  fw-300">
                                View All Items
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="selling-product-slider">
                    @foreach ($bestSelling as $product)
                        @include('frontend.partials.product-card', ['class' => 'shadow-sm overlay-none', 'thumbClass' => 'max-h-unset'])
                    @endforeach
                </div>
                    </div>
                </div>
            </div>
        </section>