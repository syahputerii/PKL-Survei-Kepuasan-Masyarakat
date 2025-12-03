{{-- resources/views/layouts/super-admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') – Super Admin SKM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap + app.css dari Vite (samakan dengan layouts.public) --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="sa-wrapper d-flex">
    {{-- SIDEBAR --}}
    <aside class="sa-sidebar d-flex flex-column">
        <div class="sa-sidebar-header px-3 py-3 border-bottom">
            <div class="small text-muted mb-1">Super Admin</div>
            <div class="fw-semibold">Survei Kepuasan Masyarakat</div>
        </div>

        <nav class="sa-sidebar-menu flex-grow-1 py-3">
            <a href="{{ route('superadmin.dashboard') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('superadmin.instansi') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.instansi*') ? 'active' : '' }}">
                Data Instansi dan Layanan
            </a>
            <a href="{{ route('superadmin.pertanyaan') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.pertanyaan*') ? 'active' : '' }}">
                Pertanyaan Kuesioner
            </a>
            <a href="{{ route('superadmin.pengguna') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.pengguna*') ? 'active' : '' }}">
                Manajemen Pengguna
            </a>
        </nav>

        <div class="sa-sidebar-footer px-3 py-3 border-top small text-muted">
            &copy; {{ date('Y') }} SKM MPP Barokah
        </div>
    </aside>

    {{-- AREA KONTEN --}}
    <div class="sa-main flex-grow-1 d-flex flex-column">
        {{-- TOPBAR --}}
        <header class="sa-topbar d-flex justify-content-between align-items-center px-4">
            <div class="fw-semibold">
                @yield('page-title', 'Dashboard')
            </div>
            <div class="d-flex align-items-center gap-3 small text-muted">
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                <span class="sa-topbar-divider"></span>
                <span class="fw-semibold">Super Admin</span>
            </div>
        </header>

        <main class="flex-grow-1">
            <div class="container-fluid py-4">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>