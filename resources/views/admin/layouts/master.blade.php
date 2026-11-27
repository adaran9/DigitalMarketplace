<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <title>@yield('title', __('Dashboard')) | {{ config('app.name') }} Admin</title>
    <link href="{{ asset('assets/admin/css/tabler.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/admin/css/tabler-vendors.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.21.0/tabler-icons.min.css"
        integrity="sha512-XrgoTBs7P5YtpkeKqKOKkruURsawIaRrhe8QrcWeMnFeyRZiOcRNjBAX+AQeXOvx9/9fSY32dVct1PccRoCICQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        @import url('https://rsms.me/inter/inter.css');
        :root { --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica Neue, sans-serif; }
        body { font-feature-settings: "cv03", "cv04", "cv11"; }
        .nav-link-icon .ti { font-size: 1.25rem; }
        .table-thumb { width: 56px; height: 36px; object-fit: cover; border-radius: 4px; }
        .table td { vertical-align: middle; }
    </style>
</head>
<body>
<script src="{{ asset('assets/admin/js/demo-theme.min.js') }}"></script>
<div class="page">
    @include('admin.layouts.sidebar')

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ config('app.name') }}</div>
                        <h2 class="page-title">@yield('title', __('Dashboard'))</h2>
                    </div>
                    <div class="col-auto ms-auto d-flex align-items-center gap-2">
                        @yield('actions')
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-label="{{ __('Language') }}">
                                <i class="ti ti-world me-1"></i>{{ strtoupper(app()->getLocale()) }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                @foreach (\App\Http\Middleware\SetLocale::SUPPORTED as $code => $name)
                                    <a class="dropdown-item {{ app()->getLocale() === $code ? 'active' : '' }}" href="{{ route('locale.switch', $code) }}">{{ $name }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if (session('success') || session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') ?? __('Password updated successfully.') }}
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></a>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <footer class="footer footer-transparent d-print-none">
            <div class="container-xl text-secondary">{{ __('Copyright') }} &copy; {{ date('Y') }} DigiMart</div>
        </footer>
    </div>
</div>
<script src="{{ asset('assets/admin/js/tabler.min.js') }}" defer></script>
@stack('scripts')
</body>
</html>
