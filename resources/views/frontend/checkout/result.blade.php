@extends('frontend.layouts.master')

@section('title', 'Order '.$order->number)

@section('content')
    <section class="padding-y-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="p-4 p-md-5 rounded-3 shadow-sm bg-white text-center">
                        @if ($order->isPaid())
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-3" style="width:72px;height:72px"><i class="ti ti-check font-32"></i></span>
                            <h3>Payment successful</h3>
                            <p class="text-body">Thanks, {{ $order->name }}! A confirmation was sent to <strong>{{ $order->email }}</strong>.</p>
                        @elseif ($order->isPending())
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning mb-3" style="width:72px;height:72px"><i class="ti ti-clock font-32"></i></span>
                            <h3>Payment processing</h3>
                            <p class="text-body">We haven't received the payment confirmation yet. Refresh this page in a moment.</p>
                        @else
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width:72px;height:72px"><i class="ti ti-x font-32"></i></span>
                            <h3>Payment {{ $order->status }}</h3>
                            <p class="text-body">No money was taken. Your cart is still saved — you can try again.</p>
                        @endif

                        <div class="text-start border rounded-3 p-3 my-4">
                            <div class="d-flex justify-content-between font-14 text-body mb-2"><span>Order</span><span class="text-heading fw-600">{{ $order->number }}</span></div>
                            @foreach ($order->items as $item)
                                <div class="d-flex justify-content-between gap-3 py-1">
                                    <span class="text-heading">{{ $item->title }}</span><span class="text-nowrap">${{ number_format($item->price, 2) }}</span>
                                </div>
                            @endforeach
                            <div class="d-flex justify-content-between border-top pt-2 mt-2 fw-700 text-heading"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
                        </div>

                        @if ($order->isPaid())
                            <a href="{{ route('products.index') }}" class="btn btn-main">Continue shopping</a>
                        @else
                            <a href="{{ route('cart.index') }}" class="btn btn-main">Back to cart</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
