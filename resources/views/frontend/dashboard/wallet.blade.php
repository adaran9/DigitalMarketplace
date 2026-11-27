@extends('frontend.dashboard.layouts.master')

@section('title', __('Wallet'))

@section('content')
    @php($testMode = $gateway !== 'stripe')
    <div class="row gy-4 mb-4">
        <div class="col-lg-4">
            <div class="wallet-balance h-100">
                <span class="wallet-balance__label">{{ __('Available balance') }}</span>
                <strong class="wallet-balance__amount">${{ number_format((float) $user->balance, 2) }}</strong>
                @if ($pendingPayouts > 0)
                    <span class="wallet-balance__hint">{{ __(':amount on hold for pending withdrawals', ['amount' => '$'.number_format($pendingPayouts, 2)]) }}</span>
                @endif
                <span class="wallet-balance__mode">
                    <i class="ti {{ $testMode ? 'ti-flask' : 'ti-brand-stripe' }}"></i>
                    {{ $testMode ? __('Test mode — no real money') : __('Stripe (test mode)') }}
                </span>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <form method="POST" action="{{ route('wallet.deposit') }}" class="dash-card dash-form h-100" data-amount-form>
                @csrf
                <h5 class="mb-1"><i class="ti ti-circle-plus text-main"></i> {{ __('Add money') }}</h5>
                <p class="text-body font-14">{{ __('Top up your wallet and pay for products instantly.') }}</p>
                <div class="amount-presets mb-2">
                    @foreach ([10, 25, 50, 100] as $preset)
                        <button type="button" class="amount-preset" data-amount="{{ $preset }}">${{ $preset }}</button>
                    @endforeach
                </div>
                <label class="form-label" for="deposit-amount">{{ __('Amount') }} ($)</label>
                <input type="number" id="deposit-amount" name="amount" step="0.01" min="{{ $limits['minDeposit'] }}" max="{{ $limits['maxDeposit'] }}" value="{{ old('amount', 25) }}" class="common-input mb-1" required>
                <small class="text-body d-block mb-3">{{ __('Between $:min and $:max.', ['min' => $limits['minDeposit'], 'max' => number_format($limits['maxDeposit'])]) }}</small>
                @error('amount')<small class="text-danger d-block mb-2">{{ $message }}</small>@enderror
                <button type="submit" class="btn btn-main w-100">{{ $testMode ? __('Continue to test payment') : __('Pay with Stripe') }}</button>
            </form>
        </div>

        <div class="col-lg-4 col-md-6">
            @if ($user->isAuthor())
                <form method="POST" action="{{ route('wallet.withdraw') }}" class="dash-card dash-form h-100" data-amount-form>
                    @csrf
                    <h5 class="mb-1"><i class="ti ti-cash text-main"></i> {{ __('Withdraw') }}</h5>
                    <p class="text-body font-14">{{ $instantPayouts ? __('Test mode: payouts complete instantly.') : __('Payouts are reviewed and sent by our team within 1–3 business days.') }}</p>
                    <label class="form-label" for="withdraw-amount">{{ __('Amount') }} ($)</label>
                    <div class="d-flex gap-2 mb-1">
                        <input type="number" id="withdraw-amount" name="amount" step="0.01" min="{{ $limits['minWithdrawal'] }}" max="{{ (float) $user->balance }}" value="{{ old('amount') }}" class="common-input" required>
                        <button type="button" class="amount-preset" data-amount="{{ (float) $user->balance }}">{{ __('Max') }}</button>
                    </div>
                    <small class="text-body d-block mb-2">{{ __('Minimum $:min.', ['min' => $limits['minWithdrawal']]) }}</small>
                    @error('amount', 'default')<small class="text-danger d-block mb-2">{{ $message }}</small>@enderror
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <select name="payout_method" class="common-input" aria-label="{{ __('Payout method') }}">
                                <option value="bank" @selected(old('payout_method') === 'bank')>{{ __('Bank (IBAN)') }}</option>
                                <option value="paypal" @selected(old('payout_method') === 'paypal')>PayPal</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <input name="payout_account" class="common-input" value="{{ old('payout_account') }}" placeholder="{{ __('IBAN or PayPal email') }}" required>
                        </div>
                    </div>
                    @error('payout_account')<small class="text-danger d-block mb-2">{{ $message }}</small>@enderror
                    <button type="submit" class="btn btn-main w-100" @disabled((float) $user->balance < $limits['minWithdrawal'])>{{ __('Withdraw') }}</button>
                </form>
            @else
                <div class="dash-card h-100 d-flex flex-column justify-content-center text-center">
                    <i class="ti ti-cash font-32 text-body"></i>
                    <h6 class="mt-2">{{ __('Withdrawals are for authors') }}</h6>
                    <p class="text-body font-14">{{ __('Sell your products and withdraw your earnings.') }}</p>
                    <a href="{{ route('author-application.show') }}" class="btn btn-outline-light btn-sm text-heading">{{ __('Become an Author') }}</a>
                </div>
            @endif
        </div>
    </div>

    <div class="dash-card">
        <div class="dash-card__title">
            <h5>{{ __('Transactions') }}</h5>
            <div class="d-flex flex-wrap gap-2">
                @foreach (['' => __('All'), 'deposit' => __('Deposits'), 'withdrawal' => __('Withdrawals'), 'earning' => __('Earnings'), 'purchase' => __('Purchases')] as $key => $label)
                    <a href="{{ route('wallet.index', array_filter(['type' => $key])) }}" class="btn btn-sm {{ request('type', '') === $key ? 'btn-main' : 'btn-outline-light text-heading' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
        @if ($transactions->isEmpty())
            <p class="text-body mb-0">{{ __('No transactions yet.') }}</p>
        @else
            <table class="dash-table">
                <thead><tr><th>{{ __('Type') }}</th><th>{{ __('Details') }}</th><th>{{ __('Date') }}</th><th>{{ __('Status') }}</th><th class="text-end">{{ __('Amount') }}</th></tr></thead>
                <tbody>
                    @foreach ($transactions as $tx)
                        <tr>
                            <td data-label="{{ __('Type') }}"><span class="tx-type tx-type--{{ $tx->type }}"><i class="ti {{ ['deposit' => 'ti-circle-plus', 'withdrawal' => 'ti-cash', 'earning' => 'ti-trending-up', 'purchase' => 'ti-shopping-bag', 'refund' => 'ti-receipt-refund'][$tx->type] ?? 'ti-point' }}"></i>{{ __(ucfirst($tx->type)) }}</span></td>
                            <td data-label="{{ __('Details') }}" class="text-body">
                                @switch($tx->type)
                                    @case('earning') {{ $tx->meta['product'] ?? '' }} @break
                                    @case('purchase') {{ __('Order') }} {{ $tx->reference }} @break
                                    @case('withdrawal') {{ ($tx->meta['method'] ?? '') === 'paypal' ? 'PayPal' : 'IBAN' }} ···{{ substr($tx->meta['account'] ?? '', -4) }} @break
                                    @default {{ ucfirst((string) $tx->method) }}
                                @endswitch
                            </td>
                            <td data-label="{{ __('Date') }}">{{ $tx->created_at->format('d M Y, H:i') }}</td>
                            <td data-label="{{ __('Status') }}"><span class="status-badge status-badge--{{ ['completed' => 'paid', 'pending' => 'pending'][$tx->status] ?? 'failed' }}">{{ __($tx->status) }}</span></td>
                            <td data-label="{{ __('Amount') }}" class="text-end fw-700 {{ $tx->isCredit() ? 'text-success' : 'text-heading' }}">{{ $tx->isCredit() ? '+' : '−' }}${{ number_format(abs((float) $tx->amount), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $transactions->links('frontend.partials.pagination') }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-amount-form] .amount-preset').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = btn.closest('form').querySelector('input[name="amount"]');
                input.value = btn.dataset.amount;
                input.focus();
            });
        });
    </script>
@endpush
