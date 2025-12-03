{{-- resources/views/layouts/super-admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') – Super Admin SKM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap + app.css dari Vite --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS khusus layout super admin --}}
    <style>
        .sa-wrapper {
            min-height: 100vh;
        }

        .sa-sidebar {
            width: 260px;
            flex-shrink: 0;
        }

        .sa-topbar {
            height: 72px;
            background: linear-gradient(90deg, #ffffff, #f3f7ff);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.06);
            z-index: 1030;
        }

        .sa-main {
            min-width: 0;
        }

        /* --- DESKTOP: sidebar kelihatan, tombol ☰ untuk MENUTUP --- */
        @media (min-width: 992px) {
            /* default: sidebar tampil */

            /* jika ada class .sidebar-collapsed → sidebar disembunyikan */
            .sa-wrapper.sidebar-collapsed .sa-sidebar {
                display: none !important;
            }
        }

        /* --- MOBILE / TABLET: sidebar tertutup default, tombol ☰ untuk MEMBUKA --- */
        @media (max-width: 991.98px) {
            /* default: sidebar tersembunyi / jadi overlay saat dibuka */
            .sa-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                display: none;
                z-index: 1040; /* di atas konten */
            }

            /* saat wrapper punya class .sidebar-collapsed → sidebar muncul */
            .sa-wrapper.sidebar-collapsed .sa-sidebar {
                display: flex !important;
            }

            /* konten kanan full width */
            .sa-main {
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-light">

<div class="sa-wrapper d-flex" id="saWrapper">
    {{-- SIDEBAR --}}
    <aside class="sa-sidebar d-flex flex-column bg-primary text-white">
        <div class="sa-sidebar-header px-3 py-3 border-bottom border-primary-subtle">
            <div class="fw-semibold">Survei Kepuasan Masyarakat</div>
        </div>

        <nav class="sa-sidebar-menu flex-grow-1 py-3">
            <a href="{{ route('superadmin.dashboard') }}"
               class="d-block px-3 py-2 text-decoration-none rounded-2 mb-1
                      {{ request()->routeIs('superadmin.dashboard') ? 'bg-white text-primary fw-semibold' : 'text-white-50' }}">
                Dashboard
            </a>

            <a href="{{ route('superadmin.instansi') }}"
               class="d-block px-3 py-2 text-decoration-none rounded-2 mb-1
                      {{ request()->routeIs('superadmin.instansi*') ? 'bg-white text-primary fw-semibold' : 'text-white-50' }}">
                Data Instansi dan Layanan
            </a>

            <a href="{{ route('superadmin.pertanyaan') }}"
               class="d-block px-3 py-2 text-decoration-none rounded-2 mb-1
                      {{ request()->routeIs('superadmin.pertanyaan*') ? 'bg-white text-primary fw-semibold' : 'text-white-50' }}">
                Pertanyaan Kuesioner
            </a>

            <a href="{{ route('superadmin.pengguna') }}"
               class="d-block px-3 py-2 text-decoration-none rounded-2 mb-1
                      {{ request()->routeIs('superadmin.pengguna*') ? 'bg-white text-primary fw-semibold' : 'text-white-50' }}">
                Manajemen Pengguna
            </a>
        </nav>

        <div class="sa-sidebar-footer px-3 py-3 border-top border-primary-subtle small text-white-50">
            &copy; {{ date('Y') }} SKM MPP Barokah
        </div>
    </aside>

    {{-- AREA KANAN (HEADER + KONTEN) --}}
    <div class="sa-main flex-grow-1 d-flex flex-column">

        {{-- TOPBAR --}}
        <header class="sa-topbar sticky-top d-flex align-items-center justify-content-between px-4">
            <div class="d-flex align-items-center gap-2">
                {{-- Tombol toggle sidebar --}}
                <button type="button"
                        class="btn btn-light btn-sm d-inline-flex align-items-center justify-content-center me-2"
                        onclick="document.getElementById('saWrapper').classList.toggle('sidebar-collapsed')">
                    ☰
                </button>

                <h1 class="fs-4 fw-semibold mb-0">
                    @yield('page-title')
                </h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted">
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
                <span class="fw-semibold">
                    Super Admin
                </span>
            </div>
        </header>

        {{-- KONTEN --}}
        <main class="flex-grow-1">
            <div class="container-fluid py-4">
                @yield('content')
            </div>
        </main>

    </div> {{-- end div kanan --}}
</div> {{-- end sa-wrapper --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>