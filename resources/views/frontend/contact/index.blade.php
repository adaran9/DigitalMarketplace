@extends('frontend.layouts.master')

@section('title', 'Contact')

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Contact Us', 'items' => ['Contact' => null]])

    <section class="wsus__contact_us padding-y-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="wsus__contact_single_info">
                        <span><i class="fas fa-phone-alt"></i></span>
                        <a href="tel:+40700000000">+40 700 000 000</a>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="wsus__contact_single_info">
                        <span><i class="fas fa-envelope"></i></span>
                        <a href="mailto:support@digimart.test">support@digimart.test</a>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4">
                    <div class="wsus__contact_single_info">
                        <span><i class="fas fa-globe"></i></span>
                        <a href="{{ route('home') }}">{{ parse_url(config('app.url'), PHP_URL_HOST) }}</a>
                    </div>
                </div>
            </div>

            <div class="row mt_120 xs_mt_80">
                <div class="col-xl-12 col-lg-12">
                    <form method="POST" action="{{ route('contact.store') }}" class="wsus__contact_form wsus__comment_input_area" data-swap>
                        @csrf
                        <h3>Feel Free to Get in Touch</h3>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                        @endif

                        <div class="row">
                            @foreach ([
                                ['name', 'name*', 'text', 'Your name'],
                                ['phone', 'phone', 'text', 'Phone number'],
                                ['email', 'email*', 'email', 'you@example.com'],
                                ['subject', 'subject*', 'text', 'Your subject'],
                            ] as [$field, $legend, $type, $placeholder])
                                <div class="col-xl-6">
                                    <div class="wsus__comment_single_input">
                                        <fieldset>
                                            <legend>{{ $legend }}</legend>
                                            <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" placeholder="{{ $placeholder }}"
                                                @if (str_ends_with($legend, '*')) required @endif>
                                        </fieldset>
                                        @error($field)<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-xl-12">
                                <div class="wsus__comment_single_input">
                                    <fieldset>
                                        <legend>message*</legend>
                                        <textarea name="message" rows="6" placeholder="Write a message" required>{{ old('message') }}</textarea>
                                    </fieldset>
                                    @error('message')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <button class="btn btn-main btn-lg" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
