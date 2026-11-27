{{-- Language switcher: stores the choice in the session (SetLocale middleware). --}}
<div class="dropdown language-switcher">
    <button class="btn btn-outline-light btn-sm dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('Language') }}">
        <i class="ti ti-world"></i> {{ strtoupper(app()->getLocale()) }}
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        @foreach (\App\Http\Middleware\SetLocale::SUPPORTED as $code => $name)
            <li>
                <a class="dropdown-item {{ app()->getLocale() === $code ? 'active' : '' }}" href="{{ route('locale.switch', $code) }}" data-no-swap>
                    {{ $name }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
