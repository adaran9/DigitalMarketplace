@if ($topAuthor)
<section class="top-author padding-y-120 position-relative z-index-1">
    <div class="container container-two">
        <div class="row gy-4 align-items-center justify-content-between">
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="position-relative">
                    <div class="row gy-4">
                        @foreach ($topAuthorProducts as $product)
                            <div class="col-sm-6">
                                <div class="product-item box-shadow">
                                    <div class="product-item__thumb d-flex">
                                        <a href="{{ route('products.show', $product) }}" class="link w-100">
                                            <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->title }}" class="cover-img" loading="lazy">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-5 order-lg-2">
                <div class="section-content">
                    <div class="section-heading style-left">
                        <h3 class="section-heading__title">Top Featured Author</h3>
                        <div class="d-flex align-items-center gap-3 my-4">
                            <img src="{{ $topAuthor->avatarUrl() }}" alt="{{ $topAuthor->name }}" class="rounded-circle object-fit-cover" width="64" height="64">
                            <div>
                                <h5 class="mb-1">{{ $topAuthor->name }}</h5>
                                <span class="text-body font-14">{{ number_format($topAuthor->total_sales) }} sales &middot; {{ $topAuthor->country }}</span>
                            </div>
                        </div>
                        <p class="section-heading__desc font-18 w-sm">Every month we highlight the author whose items sold best.
                            Browse a selection of their most popular work.</p>
                    </div>
                    <div class="flx-align gap-2 mt-48">
                        <a href="{{ route('products.index', ['sort' => 'best-selling']) }}" class="btn btn-main btn-lg fw-300">Browse Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
