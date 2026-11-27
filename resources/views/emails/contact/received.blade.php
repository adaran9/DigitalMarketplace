<x-mail::message>
# New contact message

**From:** {{ $contactMessage->name }} &lt;{{ $contactMessage->email }}&gt;
@if ($contactMessage->phone)
**Phone:** {{ $contactMessage->phone }}
@endif
**Subject:** {{ $contactMessage->subject }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

Reply to this email to answer {{ $contactMessage->name }} directly.

{{ config('app.name') }}
</x-mail::message>
