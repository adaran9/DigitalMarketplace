{{-- Price + buy actions. Rendered under the image on phones and in the sidebar on desktop. --}}
                        <div class="wsus__sidebar_licence">
                            <div class="price-box">
                                <span class="price-box__current"><span class="price-box__currency">$</span>{{ number_format($product->currentPrice(), 2) }}</span>
                                @if ($product->hasDiscount())
                                    <span class="price-box__old">${{ number_format($product->price, 2) }}</span>
                                    <span class="price-box__badge">-{{ round(100 - $product->currentPrice() / $product->price * 100) }}%</span>
                                @endif
                            </div>
                            <ul class="feature">
                                <li>{{ __('Future updates included') }}</li>
                                <li>{{ __('Quality checked by DigiMart') }}</li>
                                <li>{{ __('6 months support from author') }}</li>
                            </ul>
                            <div class="buy-actions">
                                <form method="POST" action="{{ route('cart.store', $product) }}" data-swap>
                                    @csrf
                                    <button type="submit" class="buy-btn buy-btn--solid"><i class="ti ti-shopping-cart-plus"></i>{{ __('Add to cart') }}</button>
                                </form>
                                @if ($product->preview_url)
                                    <a class="buy-btn buy-btn--outline" href="{{ $product->preview_url }}" target="_blank" rel="noopener"><i class="ti ti-external-link"></i>{{ __('Live Preview') }}</a>
                                @endif
                            </div>
                            <ul class="sell_rating mt_20 d-flex flex-wrap justify-content-between">
                                <li title="Sales"><i class="fas fa-shopping-basket"></i> {{ number_format($product->sales_count) }}</li>
                                <li title="Rating"><i class="far fa-star"></i> {{ number_format($product->rating, 1) }} ({{ $product->rating_count }})</li>
                            </ul>
                        </div>

