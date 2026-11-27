@extends('admin.layouts.master')

@section('title', __('Withdrawals'))

@section('content')
    @if ($pendingTotal > 0)
        <div class="alert alert-warning">{{ __(':amount waiting to be paid out.', ['amount' => '$'.number_format($pendingTotal, 2)]) }}</div>
    @endif
    @include('admin.partials.filters', ['route' => 'admin.withdrawals.index', 'param' => 'status', 'search' => false,
        'tabs' => ['pending' => __('pending'), 'completed' => __('completed'), 'cancelled' => __('cancelled'), '' => __('All')]])
    <div class="card">
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>{{ __('Author') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Payout to') }}</th><th>{{ __('Requested') }}</th><th>{{ __('Status') }}</th><th class="w-1"></th></tr></thead>
                <tbody>
                    @forelse ($withdrawals as $w)
                        <tr>
                            <td>{{ $w->user->name }}<div class="small text-secondary">{{ $w->user->email }}</div></td>
                            <td class="fw-bold text-nowrap">${{ number_format(abs((float) $w->amount), 2) }}</td>
                            <td class="text-nowrap">{{ ($w->meta['method'] ?? '') === 'paypal' ? 'PayPal' : 'IBAN' }}<div class="small text-secondary">{{ $w->meta['account'] ?? '—' }}</div></td>
                            <td class="text-nowrap">{{ $w->created_at->format('d M Y H:i') }}<div class="small text-secondary">{{ $w->method }}</div></td>
                            <td>@include('admin.partials.status', ['status' => ['completed' => 'paid'][$w->status] ?? $w->status])</td>
                            <td>
                                @if ($w->isPending())
                                    <form method="POST" action="{{ route('admin.withdrawals.settle', $w) }}" class="d-flex gap-2">
                                        @csrf @method('PATCH')
                                        <input name="reference" class="form-control form-control-sm" placeholder="{{ __('Transfer ref.') }}" style="width: 130px">
                                        <button name="decision" value="approve" class="btn btn-sm btn-success text-nowrap"><i class="ti ti-check me-1"></i>{{ __('Mark paid') }}</button>
                                        <button name="decision" value="reject" class="btn btn-sm btn-outline-danger" title="{{ __('Reject') }}"><i class="ti ti-x"></i></button>
                                    </form>
                                @else
                                    <span class="small text-secondary">{{ $w->reference }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('No withdrawals here.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $withdrawals->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
