<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Instansi')</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page styles --}}
    @stack('styles')
</head>
<body>

<div class="sa-wrapper d-flex">

    {{-- Backdrop untuk mobile (WAJIB ada data-sidebar-overlay) --}}
    <div class="sa-backdrop d-lg-none" data-sidebar-overlay></div>

    {{-- Sidebar --}}
    @include('partials.admin-instansi.sidebar')

    {{-- Main --}}
    <div class="sa-main flex-grow-1 d-flex flex-column min-vh-100">
        @include('partials.admin-instansi.topbar')

        <main class="py-4">
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Modal stack --}}
@stack('modals')

{{-- Page scripts stack --}}
@stack('scripts')

</body>
</html>