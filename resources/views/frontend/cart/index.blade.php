@extends('frontend.layouts.master')

@section('title', 'Your Cart')

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Shopping Cart', 'items' => ['Cart' => null]])

    <div class="cart padding-y-120">
        <div class="container">
            @if ($products->isEmpty())
                <div class="text-center py-5">
                    <i class="ti ti-shopping-cart font-48 text-body"></i>
                    <h4 class="mt-3">Your cart is empty</h4>
                    <p class="text-body">Browse the marketplace and add something you like.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-main mt-2">Browse products</a>
                </div>
            @else
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="cart-content">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th class="details">Product</th>
                                            <th class="price text-end">Price</th>
                                            <th class="delete_cart text-end"><span class="visually-hidden">Remove</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td class="details">
                                                    <div class="cart-item">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="cart-item__thumb flex-shrink-0" style="width: 120px">
                                                                <a href="{{ route('products.show', $product) }}" class="link">
                                                                    <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->title }}" class="cover-img rounded">
                                                                </a>
                                                            </div>
                                                            <div class="cart-item__content">
                                                                <h6 class="cart-item__title font-heading fw-700 font-18 mb-2">
                                                                    <a href="{{ route('products.show', $product) }}" class="link">{{ $product->title }}</a>
                                                                </h6>
                                                                <span class="font-14 text-body">{{ $product->category->name }} · by {{ $product->author->name }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="price text-end text-nowrap">
                                                    <span class="text-heading font-18 fw-600">${{ number_format($product->currentPrice(), 2) }}</span>
                                                    @if ($product->hasDiscount())
                                                        <del class="d-block font-14 text-body">${{ number_format($product->price, 2) }}</del>
                                                    @endif
                                                </td>
                                                <td class="delete_cart text-end">
                                                    <form method="POST" action="{{ route('cart.destroy', $product) }}" data-swap>
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-light" aria-label="Remove {{ $product->title }}"><i class="ti ti-x"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-4 rounded-3 shadow-sm bg-white">
                            <h5 class="mb-4">Order Summary</h5>
                            <div class="d-flex justify-content-between mb-2 text-body"><span>Items</span><span>{{ $products->count() }}</span></div>
                            <div class="d-flex justify-content-between pt-3 mt-3 border-top">
                                <span class="fw-600 text-heading">Total</span>
                                <span class="fw-700 text-heading font-20">${{ number_format($total, 2) }}</span>
                            </div>
                            <a href="{{ route('checkout.show') }}" class="btn btn-main w-100 mt-4">Proceed to Checkout</a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-light w-100 mt-2">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
