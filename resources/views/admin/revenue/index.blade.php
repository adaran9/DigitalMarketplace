@extends('admin.layouts.master')

@section('title', __('Revenue'))

@section('content')
    @php($pct = round((1 - $share) * 100))
    <div class="row row-cards mb-3">
        <div class="col-lg-4">
            <div class="card bg-primary text-primary-fg h-100">
                <div class="card-body">
                    <div class="text-uppercase small opacity-75">{{ __('Available to withdraw') }}</div>
                    <div class="display-6 fw-bold my-2">${{ number_format($summary['available'], 2) }}</div>
                    <div class="small opacity-75">{{ __(':pct% commission on every paid sale, minus what you already withdrew.', ['pct' => $pct]) }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="row row-cards">
                @foreach ([
                    [__('Gross sales'), $summary['gross'], 'ti-shopping-cart', 'azure', null],
                    [__('Paid to authors'), $summary['author_earnings'], 'ti-users', 'purple', (100 - $pct).'%'],
                    [__('Total commission'), $summary['commission'], 'ti-building-bank', 'green', $pct.'%'],
                    [__('Already withdrawn'), $summary['withdrawn'], 'ti-cash', 'orange', null],
                ] as [$label, $value, $icon, $color, $hint])
                    <div class="col-sm-6">
                        <div class="card card-sm">
                            <div class="card-body d-flex align-items-center gap-3">
                                <span class="avatar bg-{{ $color }} text-white"><i class="ti {{ $icon }} fs-2"></i></span>
                                <div>
                                    <div class="fw-medium fs-3">${{ number_format($value, 2) }}</div>
                                    <div class="text-secondary">{{ $label }} @if ($hint)<span class="badge bg-secondary-lt ms-1">{{ $hint }}</span>@endif</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @include('admin.partials.sales-analytics', ['netLabel' => __('Commission'), 'route' => 'admin.revenue.index'])

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ __('Platform payouts') }}</h3></div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Payout to') }}</th><th>{{ __('By') }}</th><th>{{ __('Reference') }}</th></tr></thead>
                        <tbody>
                            @forelse ($payouts as $p)
                                <tr>
                                    <td class="text-nowrap">{{ $p->created_at->format('d M Y H:i') }}</td>
                                    <td class="fw-bold text-nowrap">${{ number_format($p->amount, 2) }}</td>
                                    <td>{{ $p->method === 'paypal' ? 'PayPal' : 'IBAN' }}<div class="small text-secondary">{{ $p->account }}</div></td>
                                    <td>{{ $p->admin?->name }}@if ($p->note)<div class="small text-secondary">{{ $p->note }}</div>@endif</td>
                                    <td class="small text-secondary">{{ $p->reference }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('No platform payouts yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">{{ $payouts->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>

        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.revenue.withdraw') }}" class="card">
                @csrf
                <div class="card-header"><h3 class="card-title">{{ __('Withdraw revenue') }}</h3><span class="badge bg-yellow-lt ms-auto">TEST MODE</span></div>
                <div class="card-body">
                    <label class="form-label" for="amount">{{ __('Amount') }} ($)</label>
                    <div class="input-group mb-1">
                        <input type="number" step="0.01" min="1" max="{{ $summary['available'] }}" id="amount" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required>
                        <button type="button" class="btn" onclick="document.getElementById('amount').value='{{ $summary['available'] }}'">{{ __('Max') }}</button>
                    </div>
                    @error('amount')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <div class="row g-2 my-2">
                        <div class="col-sm-5">
                            <select name="method" class="form-select">
                                <option value="bank">{{ __('Bank (IBAN)') }}</option>
                                <option value="paypal" @selected(old('method') === 'paypal')>PayPal</option>
                            </select>
                        </div>
                        <div class="col-sm-7">
                            <input name="account" value="{{ old('account') }}" class="form-control @error('account') is-invalid @enderror" placeholder="{{ __('IBAN or PayPal email') }}" required>
                        </div>
                    </div>
                    @error('account')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <input name="note" value="{{ old('note') }}" class="form-control mb-3" placeholder="{{ __('Note') }} ({{ __('optional') }})" maxlength="255">
                    <button class="btn btn-primary w-100" @disabled($summary['available'] < 1)><i class="ti ti-cash me-1"></i>{{ __('Withdraw') }}</button>
                </div>
            </form>

            <div class="card mt-3">
                <div class="card-body small text-secondary">
                    <div class="d-flex justify-content-between"><span>{{ __('Held for users') }}</span><strong class="text-body">${{ number_format($summary['user_balances'], 2) }}</strong></div>
                    <p class="mt-2 mb-0">{{ __('User wallet balances (author earnings and top-ups) are not platform revenue — they must stay available for user withdrawals.') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/js/apexchart.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/sales-chart.js') }}"></script>
@endpush
