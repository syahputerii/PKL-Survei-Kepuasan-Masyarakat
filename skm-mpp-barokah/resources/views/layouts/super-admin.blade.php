{{-- resources/views/layouts/super-admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') – Super Admin SKM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    {{-- Bootstrap Icons (untuk icon sidebar/topbar) --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- app.css + app.js (Vite) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS kecil khusus perilaku layout (biar tidak bentrok dengan app.css) --}}
    <style>
        .sa-wrapper { min-height: 100vh; }
        .sa-main { min-width: 0; }

        /* Desktop: sidebar default tampil. Toggle => mini mode via .sidebar-collapsed (styling mini ada di app.css patch) */
        @media (min-width: 992px) {
            /* tidak perlu display:none; biarkan app.css yang urus mini */
        }

        /* Mobile/Tablet: sidebar offcanvas dengan class .sidebar-open + backdrop */
        @media (max-width: 991.98px) {
            .sa-sidebar{
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 1040;
            }
            .sa-main { width: 100%; }
        }
    </style>
</head>

<body class="bg-light">

<div class="sa-wrapper d-flex" id="saWrapper">
    {{-- Backdrop untuk mobile --}}
    <div class="sa-backdrop d-lg-none" onclick="closeSidebar()"></div>

    {{-- SIDEBAR --}}
    <aside class="sa-sidebar d-flex flex-column" id="saSidebar" aria-label="Sidebar Super Admin">
        {{-- Header / Brand --}}
        <div class="sa-sidebar-header">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="sa-brand">
                    <div class="sa-brand-logo" aria-hidden="true">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <div>
                        <p class="sa-brand-title mb-0">Survei Kepuasan Masyarakat</p>
                        <div class="sa-brand-subtitle">Super Admin Portal</div>
                    </div>
                </div>

                {{-- Close button (mobile only) --}}
                <button type="button"
                        class="btn btn-sm btn-outline-light d-lg-none"
                        onclick="closeSidebar()"
                        aria-label="Tutup sidebar">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        {{-- Menu --}}
        <nav class="sa-sidebar-menu flex-grow-1">
            <div class="sa-menu-label">Menu</div>

            <a href="{{ route('superadmin.dashboard') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <span class="sa-menu-ic" aria-hidden="true"><i class="bi bi-grid-1x2"></i></span>
                <span class="sa-menu-text">Dashboard</span>
            </a>

            <a href="{{ route('superadmin.instansi') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.instansi*') ? 'active' : '' }}">
                <span class="sa-menu-ic" aria-hidden="true"><i class="bi bi-building"></i></span>
                <span class="sa-menu-text">Data Instansi dan Layanan</span>
            </a>

            <a href="{{ route('superadmin.pertanyaan') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.pertanyaan*') ? 'active' : '' }}">
                <span class="sa-menu-ic" aria-hidden="true"><i class="bi bi-ui-checks-grid"></i></span>
                <span class="sa-menu-text">Pertanyaan Kuesioner</span>
            </a>

            <a href="{{ route('superadmin.pengguna') }}"
               class="sa-menu-item {{ request()->routeIs('superadmin.pengguna*') ? 'active' : '' }}">
                <span class="sa-menu-ic" aria-hidden="true"><i class="bi bi-people"></i></span>
                <span class="sa-menu-text">Manajemen Pengguna</span>
            </a>
        </nav>

        {{-- Footer --}}
        <div class="sa-sidebar-footer">
            <span>&copy; {{ date('Y') }} SKM MPP Barokah</span>
        </div>
    </aside>

    {{-- AREA KANAN (TOPBAR + CONTENT) --}}
    <div class="sa-main flex-grow-1 d-flex flex-column">

        {{-- TOPBAR --}}
        <header class="sa-topbar sticky-top d-flex align-items-center justify-content-between px-4">
            <div class="d-flex align-items-center gap-2">
                {{-- Toggle sidebar --}}
                <button type="button"
                        class="btn btn-light btn-sm d-inline-flex align-items-center justify-content-center me-2"
                        id="saToggleBtn"
                        aria-controls="saSidebar"
                        aria-expanded="false"
                        onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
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

        {{-- CONTENT --}}
        <main class="flex-grow-1">
            <div class="container-fluid py-4">
                @yield('content')
            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const wrapper = document.getElementById('saWrapper');
    const toggleBtn = document.getElementById('saToggleBtn');

    function isDesktop() {
        return window.matchMedia('(min-width: 992px)').matches;
    }

    function toggleSidebar() {
        if (isDesktop()) {
            // Desktop: mini sidebar (styling mini ada di app.css)
            wrapper.classList.toggle('sidebar-collapsed');
            localStorage.setItem(
                'saSidebarCollapsed',
                wrapper.classList.contains('sidebar-collapsed') ? '1' : '0'
            );
        } else {
            // Mobile: offcanvas overlay
            wrapper.classList.toggle('sidebar-open');
            toggleBtn?.setAttribute('aria-expanded', wrapper.classList.contains('sidebar-open') ? 'true' : 'false');
        }
    }

    function closeSidebar() {
        wrapper.classList.remove('sidebar-open');
        toggleBtn?.setAttribute('aria-expanded', 'false');
    }

    // Restore desktop collapsed state
    (function initSidebarState() {
        const saved = localStorage.getItem('saSidebarCollapsed');
        if (saved === '1' && isDesktop()) {
            wrapper.classList.add('sidebar-collapsed');
        }
    })();

    // ESC closes on mobile
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
    });

    // On resize: ensure mobile overlay closed when switching to desktop
    window.addEventListener('resize', () => {
        if (isDesktop()) wrapper.classList.remove('sidebar-open');
    });
</script>

</body>
</html>