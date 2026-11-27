{{--
    Single product card.
    @param \App\Models\Product $product
    @param string $class       extra classes on .product-item (e.g. "shadow-sm overlay-none")
    @param string $thumbClass  extra classes on the thumb wrapper (e.g. "max-h-unset")
--}}
<div class="product-item {{ $class ?? '' }}">
    <div class="product-item__thumb d-flex {{ $thumbClass ?? '' }}">
        <a href="{{ route('products.show', $product) }}" class="link w-100">
            <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->title }}" class="cover-img" loading="lazy">
        </a>
        <button type="button" class="product-item__wishlist" aria-label="Add to wishlist"><i class="fas fa-heart"></i></button>
    </div>
    <div class="product-item__content">
        <div class="product-item__bottom flx-between gap-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center w-100">
                @include('frontend.partials.star-rating', ['rating' => $product->rating, 'count' => $product->rating_count])
                <span class="product-item__sales font-14"><i class="ti ti-download"></i> {{ number_format($product->sales_count) }}</span>
            </div>
        </div>
        <h6 class="product-item__title">
            <a href="{{ route('products.show', $product) }}" class="link">{{ $product->title }}</a>
        </h6>
        <div class="product-item__info flx-between gap-2">
            <span class="product-item__author">
                by <span class="text-heading">{{ $product->author?->name }}</span>
            </span>
            <div class="flx-align gap-2">
                <h6 class="product-item__price mb-0">${{ number_format($product->currentPrice(), 0) }}</h6>
                @if ($product->hasDiscount())
                    <span class="product-item__prevPrice text-decoration-line-through">${{ number_format($product->price, 0) }}</span>
                @endif
            </div>
        </div>
        <div class="product_item_footer">
            @include('frontend.partials.add-to-cart', ['product' => $product])
            @if ($product->preview_url)
                <a href="{{ $product->preview_url }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm">Live Demo</a>
            @endif
        </div>
    </div>
</div>
