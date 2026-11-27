{{--
    Add-to-cart button. Submits via app-nav.js (data-swap) so the page is not reloaded.
    @param \App\Models\Product $product
    @param string $class  button classes
    @param string $cartButtonText  optional text (icon-only when empty)
--}}
<form method="POST" action="{{ route('cart.store', $product) }}" data-swap class="d-inline">
    @csrf
    <button type="submit" class="{{ $class ?? 'product_cart' }}" aria-label="Add {{ $product->title }} to cart">
        <i class="ti ti-shopping-cart-plus"></i>@if (! empty($cartButtonText)) {{ $cartButtonText }}@endif
    </button>
</form>
