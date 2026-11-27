@extends('frontend.layouts.master')

@section('title', 'Checkout')

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Checkout', 'items' => ['Cart' => route('cart.index'), 'Checkout' => null]])

    <section class="padding-y-120">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-7">
                    <div class="p-4 rounded-3 shadow-sm bg-white h-100">
                        <h5 class="mb-4">Billing details</h5>
                        <dl class="row mb-0">
                            <dt class="col-sm-3 text-body fw-500">Name</dt><dd class="col-sm-9 text-heading">{{ auth()->user()->name }}</dd>
                            <dt class="col-sm-3 text-body fw-500">Email</dt><dd class="col-sm-9 text-heading">{{ auth()->user()->email }}</dd>
                        </dl>
                        <p class="text-body font-14 mt-3 mb-0">Your download links and receipt will be sent to this email.</p>

                        <div class="alert alert-warning mt-4 mb-0 font-14" role="note">
                            <strong>Test mode.</strong>
                            @if ($gateway === 'stripe')
                                You will be redirected to Stripe Checkout (test). Use card <code>4242 4242 4242 4242</code>, any future date and any CVC.
                            @else
                                Payments are simulated — no real card is charged.
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-4 rounded-3 shadow-sm bg-white">
                        <h5 class="mb-4">Your order</h5>
                        <ul class="list-unstyled mb-0">
                            @foreach ($products as $product)
                                <li class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                    <span class="text-heading font-15">{{ $product->title }}</span>
                                    <span class="text-nowrap fw-600">${{ number_format($product->currentPrice(), 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="d-flex justify-content-between pt-3">
                            <span class="fw-600 text-heading">Total</span>
                            <span class="fw-700 text-heading font-20">${{ number_format($total, 2) }}</span>
                        </div>
                        @php($balance = (float) auth()->user()->balance)
                        {{-- Regular POST (no data-swap): the gateway may redirect to an external site. --}}
                        <form method="POST" action="{{ route('checkout.store') }}" class="mt-4 d-grid gap-2">
                            @csrf
                            @if ($balance >= $total)
                                <button type="submit" name="pay_with" value="wallet" class="btn btn-main w-100">
                                    <i class="ti ti-wallet"></i> {{ __('Pay with wallet') }} (${{ number_format($balance, 2) }})
                                </button>
                            @endif
                            <button type="submit" name="pay_with" value="card" class="btn {{ $balance >= $total ? 'btn-outline-light text-heading' : 'btn-main' }} w-100">
                                <i class="ti ti-lock"></i> {{ __('Pay by card') }} ${{ number_format($total, 2) }}
                            </button>
                        </form>
                        @if ($balance < $total)
                            <p class="font-13 text-body text-center mt-2 mb-0">
                                {{ __('Wallet balance: :amount.', ['amount' => '$'.number_format($balance, 2)]) }}
                                <a href="{{ route('wallet.index') }}" class="text-main">{{ __('Add money') }}</a>
                            </p>
                        @endif
                        <p class="font-13 text-body text-center mt-2 mb-0">Processed by {{ $gateway === 'stripe' ? 'Stripe (test mode)' : 'DigiMart Test Gateway' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
