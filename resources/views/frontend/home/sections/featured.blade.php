<section class="featured-product padding-y-120 position-relative z-index-1">
            <div class="container container-two">
                <div class="row justify-content-evenly">
                    <div class="col-xl-5">
                        <div class="section-content featured_product_text">
                            <div class="section-heading">
                                <h3 class="section-heading__title">Highlighted Products</h3>
                                <p class="section-heading__desc font-18 w-sm">Every month we pick some best products for
                                    you. This month's best web themes & templates have arrived, chosen by our content
                                    specialists.</p>
                            </div>
                            <a href="{{ route('products.index') }}" class="btn btn-main btn-lg  fw-300">
                                View All Items
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="row gy-4">
                    @foreach ($featured as $product)
                        <div class="col-sm-6 col-lg-4 col-xl-6">
                            @include('frontend.partials.product-card')
                        </div>
                    @endforeach
                </div>
                    </div>
                </div>
            </div>
        </section>