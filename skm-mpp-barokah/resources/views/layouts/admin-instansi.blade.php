<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Instansi')</title>

    {{-- Bootstrap Icons (karena sidebar/topbar pakai bi bi-...) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Load asset via Vite --}}
    @vite('resources/js/app.js')

    {{-- ✅ supaya @push('styles') dari halaman bisa masuk --}}
    @stack('styles')
</head>
<body>

<div class="sa-wrapper d-flex">

    {{-- Backdrop untuk mobile --}}
    <div class="sa-backdrop d-lg-none"></div>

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

{{-- ✅ WAJIB: supaya modal dari @push('modals') di penerima.blade.php ter-render --}}
@stack('modals')

{{-- ✅ opsional tapi disarankan: supaya script dari halaman bisa masuk --}}
@stack('scripts')

</body>
</html>
