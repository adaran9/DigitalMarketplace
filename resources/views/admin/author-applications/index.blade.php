@extends('admin.layouts.master')

@section('title', __('Author Applications'))

@section('content')
    @include('admin.partials.filters', [
        'route' => 'admin.author-applications.index', 'param' => 'status', 'search' => false,
        'tabs' => ['pending' => __('pending').' ('.($counts['pending'] ?? 0).')', 'approved' => __('approved').' ('.($counts['approved'] ?? 0).')', 'rejected' => __('rejected').' ('.($counts['rejected'] ?? 0).')'],
    ])

    @forelse ($applications as $application)
        <div class="card mb-3">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar" style="background-image: url({{ $application->user->avatarUrl() }})"></span>
                    <div>
                        <h3 class="card-title mb-0">{{ $application->user->name }}</h3>
                        <div class="small text-secondary">{{ $application->user->email }} · {{ __('applied') }} {{ $application->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <div class="card-actions">@include('admin.partials.status', ['status' => $application->status])</div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-secondary small">{{ __('Specialty') }}</div>
                        <div>{{ $application->specialty }}</div>
                        <div class="text-secondary small mt-2">{{ __('Portfolio') }}</div>
                        <a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-break">{{ $application->portfolio_url }}</a>
                    </div>
                    <div class="col-md-8" style="white-space: pre-line">{{ $application->about }}</div>
                </div>
                @if (! $application->isPending())
                    <div class="mt-3 small text-secondary">
                        {{ __('Reviewed by :admin, :date', ['admin' => $application->reviewer?->name ?? '—', 'date' => $application->reviewed_at?->format('d M Y H:i')]) }}
                        @if ($application->admin_note) — “{{ $application->admin_note }}”@endif
                    </div>
                @endif
            </div>
            @if ($application->isPending())
                <div class="card-footer">
                    <form method="POST" action="{{ route('admin.author-applications.review', $application) }}" class="row g-2 align-items-center">
                        @csrf @method('PATCH')
                        <div class="col-md">
                            <input name="admin_note" class="form-control" maxlength="1000" placeholder="{{ __('Note for the applicant (required when rejecting)') }}">
                        </div>
                        <div class="col-md-auto btn-list">
                            <button name="decision" value="approve" class="btn btn-success"><i class="ti ti-check me-1"></i>{{ __('Approve') }}</button>
                            <button name="decision" value="reject" class="btn btn-outline-danger"><i class="ti ti-x me-1"></i>{{ __('Reject') }}</button>
                        </div>
                    </form>
                    @error('admin_note')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            @endif
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-secondary py-5">{{ __('No applications here.') }}</div></div>
    @endforelse

    {{ $applications->links('pagination::bootstrap-5') }}
@endsection
