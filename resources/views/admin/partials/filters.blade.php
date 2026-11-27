{{-- @param array $tabs [value => label], string $param, string $route, bool $search --}}
<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
    <div class="btn-group flex-wrap" role="group">
        @foreach ($tabs as $value => $label)
            <a href="{{ route($route, array_filter(['q' => request('q')]) + [$param => $value]) }}"
                class="btn btn-sm {{ (string) request($param, '') === (string) $value ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
        @endforeach
    </div>
    @if ($search ?? true)
        <form method="GET" action="{{ route($route) }}" class="ms-md-auto d-flex gap-2">
            @if (request($param))<input type="hidden" name="{{ $param }}" value="{{ request($param) }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="{{ __('Search...') }}">
            <button class="btn btn-sm btn-outline-secondary" aria-label="{{ __('Search') }}"><i class="ti ti-search"></i></button>
        </form>
    @endif
</div>
