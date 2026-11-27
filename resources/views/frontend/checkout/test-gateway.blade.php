@extends('frontend.layouts.master')

@section('title', 'Test Payment')

@section('content')
    <section class="padding-y-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5">
                    <div class="p-4 p-md-5 rounded-3 shadow bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">Test Payment</h5>
                            <span class="badge text-bg-warning">TEST MODE</span>
                        </div>
                        <p class="text-body font-14">Order <strong class="text-heading">{{ $order->number }}</strong> · {{ $order->items->count() }} item(s)</p>
                        <p class="font-32 fw-700 text-heading mb-4">${{ number_format($order->total, 2) }}</p>

                        <form method="POST" action="{{ route('checkout.test-gateway.process', $order) }}" data-swap>
                            @csrf
                            <label class="form-label font-14" for="card_number">Card number</label>
                            <input id="card_number" name="card_number" class="common-input mb-2" value="4242 4242 4242 4242" inputmode="numeric" autocomplete="off">
                            <p class="font-13 text-body mb-4">
                                <code>4242 4242 4242 4242</code> succeeds · <code>4000 0000 0000 0002</code> is declined.
                            </p>
                            <button type="submit" name="outcome" value="approve" class="btn btn-main w-100">Pay ${{ number_format($order->total, 2) }}</button>
                            <button type="submit" name="outcome" value="decline" class="btn btn-outline-light w-100 mt-2">Simulate failed payment</button>
                        </form>
                        <a href="{{ route('checkout.cancel', $order) }}" class="d-block text-center font-14 text-body mt-3">Cancel and return to cart</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
