@extends('frontend.layouts.master')

@section('title', __('Unsubscribed'))

@section('content')
    <section class="padding-y-120">
        <div class="container text-center" style="max-width: 560px">
            <i class="ti ti-mail-off font-48 text-body"></i>
            <h3 class="mt-3">{{ __('You have been unsubscribed') }}</h3>
            <p class="text-body">{{ __(':email will no longer receive our newsletter.', ['email' => $subscriber->email]) }}</p>
            <a href="{{ route('home') }}" class="btn btn-main mt-2">{{ __('Back to site') }}</a>
        </div>
    </section>
@endsection
