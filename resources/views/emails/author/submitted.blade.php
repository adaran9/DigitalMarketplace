<x-mail::message>
# New author application

**{{ $application->user->name }}** ({{ $application->user->email }}) wants to sell on {{ config('app.name') }}.

- **Specialty:** {{ $application->specialty }}
- **Portfolio:** {{ $application->portfolio_url }}

<x-mail::panel>
{{ $application->about }}
</x-mail::panel>

<x-mail::button :url="route('admin.author-applications.index')">
Review application
</x-mail::button>
</x-mail::message>
