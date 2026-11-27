<x-mail::message>
# {{ __('You are subscribed!') }}

{{ __('Thanks for joining the :app newsletter. We will send you new products, discounts and articles — no spam.', ['app' => config('app.name')]) }}

<x-mail::button :url="route('products.index')">
{{ __('Browse products') }}
</x-mail::button>

<small>{{ __('Changed your mind?') }} [{{ __('Unsubscribe') }}]({{ $subscriber->unsubscribeUrl() }})</small>
</x-mail::message>
