<x-mail::message>
@if ($application->status === 'approved')
# {{ __('Welcome aboard, :name!', ['name' => $application->user->name]) }}

{{ __('Your author application was approved. You can now upload products and track your sales from the dashboard.') }}

<x-mail::button :url="route('author.products.create')">
{{ __('Upload your first product') }}
</x-mail::button>
@else
# {{ __('About your author application') }}

{{ __('Thanks for applying. Unfortunately we cannot approve your application at this time.') }}

@if ($application->admin_note)
<x-mail::panel>
{{ $application->admin_note }}
</x-mail::panel>
@endif

{{ __('You can improve your portfolio and apply again from your dashboard.') }}

<x-mail::button :url="route('author-application.show')">
{{ __('Apply again') }}
</x-mail::button>
@endif

{{ config('app.name') }}
</x-mail::message>
