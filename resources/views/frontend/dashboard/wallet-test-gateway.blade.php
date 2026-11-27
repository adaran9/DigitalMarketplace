@extends('frontend.dashboard.layouts.master')

@section('title', __('Test Payment'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
            <form method="POST" action="{{ route('wallet.test-gateway.process', $tx) }}" class="dash-card dash-form">
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">{{ __('Wallet top-up') }}</h5>
                    <span class="badge text-bg-warning">TEST MODE</span>
                </div>
                <p class="font-32 fw-700 text-heading mb-4">${{ number_format($tx->amount, 2) }}</p>
                <label class="form-label" for="card_number">{{ __('Card number') }}</label>
                <input id="card_number" name="card_number" class="common-input mb-2" value="4242 4242 4242 4242" inputmode="numeric" autocomplete="off">
                <p class="font-13 text-body mb-4"><code>4242 4242 4242 4242</code> {{ __('succeeds') }} · <code>4000 0000 0000 0002</code> {{ __('is declined') }}.</p>
                <button type="submit" name="outcome" value="approve" class="btn btn-main w-100">{{ __('Pay') }} ${{ number_format($tx->amount, 2) }}</button>
                <button type="submit" name="outcome" value="decline" class="btn btn-outline-light text-heading w-100 mt-2">{{ __('Simulate failed payment') }}</button>
                <a href="{{ route('wallet.deposit.cancel', $tx) }}" class="d-block text-center font-14 text-body mt-3">{{ __('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
