@extends('frontend.dashboard.layouts.master')

@section('title', __('Become an Author'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            @if ($application?->isPending())
                <div class="dash-card text-center">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning mb-3" style="width:72px;height:72px"><i class="ti ti-hourglass font-32"></i></span>
                    <h4>{{ __('Your application is under review') }}</h4>
                    <p class="text-body">{{ __('Submitted :date. We usually reply within 1–2 business days and will email you the decision.', ['date' => $application->created_at->diffForHumans()]) }}</p>
                    <div class="text-start border rounded-3 p-3 mt-3">
                        <div class="mb-1"><strong>{{ __('Specialty') }}:</strong> {{ $application->specialty }}</div>
                        <div><strong>{{ __('Portfolio') }}:</strong> <a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener">{{ $application->portfolio_url }}</a></div>
                    </div>
                </div>
            @else
                @if ($application && $application->status === 'rejected')
                    <div class="alert alert-danger">
                        <strong>{{ __('Your previous application was not approved.') }}</strong>
                        @if ($application->admin_note)<div class="mt-1">{{ __('Reviewer note') }}: {{ $application->admin_note }}</div>@endif
                        <div class="mt-1">{{ __('You can update your details and apply again.') }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('author-application.store') }}" class="dash-card dash-form">
                    @csrf
                    <h4 class="mb-1">{{ __('Become an Author') }}</h4>
                    <p class="text-body mb-4">{{ __('Tell us about your work. Every author is reviewed by our team before they can upload products.') }}</p>

                    <ol class="d-flex flex-wrap gap-3 list-unstyled mb-4 font-14">
                        <li class="d-flex align-items-center gap-2"><span class="badge rounded-pill bg-primary">1</span>{{ __('Apply') }}</li>
                        <li class="d-flex align-items-center gap-2"><span class="badge rounded-pill bg-secondary">2</span>{{ __('Admin review') }}</li>
                        <li class="d-flex align-items-center gap-2"><span class="badge rounded-pill bg-secondary">3</span>{{ __('Upload & sell') }}</li>
                    </ol>

                    <div class="mb-3">
                        <label class="form-label" for="specialty">{{ __('What do you create?') }} *</label>
                        <input id="specialty" name="specialty" class="common-input" value="{{ old('specialty', $application?->specialty) }}" placeholder="{{ __('e.g. WordPress themes, UI kits') }}" required maxlength="100">
                        @error('specialty')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="portfolio_url">{{ __('Portfolio URL') }} *</label>
                        <input type="url" id="portfolio_url" name="portfolio_url" class="common-input" value="{{ old('portfolio_url', $application?->portfolio_url) }}" placeholder="https://dribbble.com/you" required>
                        @error('portfolio_url')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="about">{{ __('About you and your experience') }} *</label>
                        <textarea id="about" name="about" rows="6" class="common-input" minlength="30" required>{{ old('about', $application?->about) }}</textarea>
                        <small class="text-body">{{ __('At least 30 characters.') }}</small>
                        @error('about')<small class="text-danger d-block">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
                        <label class="form-check-label" for="terms">{{ __('I own the rights to the products I will upload.') }}</label>
                        @error('terms')<small class="text-danger d-block">{{ $message }}</small>@enderror
                    </div>
                    <button type="submit" class="btn btn-main">{{ __('Submit application') }}</button>
                </form>
            @endif
        </div>
    </div>
@endsection
