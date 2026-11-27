@extends('admin.layouts.master')

@section('title', __('Messages'))

@section('content')
    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($messages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="list-group-item list-group-item-action">
                    <div class="row align-items-center g-2">
                        <div class="col-auto">@if (! $message->read_at)<span class="badge bg-red badge-blink" title="{{ __('Unread') }}"></span>@else<span class="badge bg-secondary-lt"></span>@endif</div>
                        <div class="col text-truncate">
                            <div class="{{ $message->read_at ? '' : 'fw-bold' }} text-truncate">{{ $message->subject }}</div>
                            <div class="small text-secondary text-truncate">{{ $message->name }} · {{ $message->email }} — {{ \Illuminate\Support\Str::limit($message->message, 80) }}</div>
                        </div>
                        <div class="col-auto small text-secondary">{{ $message->created_at->diffForHumans() }}</div>
                    </div>
                </a>
            @empty
                <div class="list-group-item text-center text-secondary py-4">{{ __('No messages yet.') }}</div>
            @endforelse
        </div>
        <div class="card-footer">{{ $messages->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
