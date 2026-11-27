@extends('admin.layouts.master')

@section('title', $message->subject)

@section('actions')
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i>{{ __('Back') }}</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">{{ $message->name }} &lt;{{ $message->email }}&gt;</h3>
                <div class="small text-secondary">{{ $message->created_at->format('d M Y H:i') }}@if ($message->phone) · {{ $message->phone }}@endif</div>
            </div>
        </div>
        <div class="card-body" style="white-space: pre-line">{{ $message->message }}</div>
        <div class="card-footer d-flex flex-wrap gap-2">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn btn-primary"><i class="ti ti-mail-forward me-1"></i>{{ __('Reply by email') }}</a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="ms-auto" onsubmit="return confirm('{{ __('Delete this message?') }}')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="ti ti-trash me-1"></i>{{ __('Delete') }}</button>
            </form>
        </div>
    </div>
@endsection
