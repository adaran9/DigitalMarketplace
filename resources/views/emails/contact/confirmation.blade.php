<x-mail::message>
# Thanks, {{ $contactMessage->name }}!

We received your message and will get back to you as soon as possible.

**Your message — “{{ $contactMessage->subject }}”**

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

<x-mail::button :url="route('products.index')">
Browse products
</x-mail::button>

Thanks,<br>
The {{ config('app.name') }} team
</x-mail::message>
