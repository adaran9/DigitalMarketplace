@extends('admin.layouts.master')

@section('title', __('Newsletter'))

@section('actions')
    <a href="{{ route('admin.newsletter.export') }}" class="btn btn-outline-secondary"><i class="ti ti-download me-1"></i>{{ __('Export CSV') }}</a>
@endsection

@section('content')
    <div class="alert alert-info">
        {{ __(':n active subscribers. The weekly digest is sent by the scheduler (php artisan newsletter:send).', ['n' => $activeCount]) }}
    </div>
    @include('admin.partials.filters', ['route' => 'admin.newsletter.index', 'param' => 'status', 'tabs' => ['' => __('All'), 'active' => __('Active'), 'unsubscribed' => __('Unsubscribed')]])
    <div class="card">
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>{{ __('Email') }}</th><th>{{ __('Language') }}</th><th>{{ __('Subscribed') }}</th><th>{{ __('Last newsletter') }}</th><th>{{ __('Status') }}</th></tr></thead>
                <tbody>
                    @forelse ($subscribers as $s)
                        <tr>
                            <td>{{ $s->email }}</td>
                            <td class="text-uppercase">{{ $s->locale }}</td>
                            <td class="text-nowrap">{{ $s->created_at->format('d M Y') }}</td>
                            <td class="text-nowrap">{{ $s->last_sent_at?->format('d M Y') ?? '—' }}</td>
                            <td>@if ($s->unsubscribed_at)<span class="badge bg-secondary-lt">{{ __('Unsubscribed') }}</span>@else<span class="badge bg-green-lt">{{ __('Active') }}</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('No subscribers yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $subscribers->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
