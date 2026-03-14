{{-- resources/views/layouts/super-admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') – Super Admin SKM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Bootstrap CSS --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    {{-- Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .sa-wrapper { min-height: 100vh; }
        .sa-main { min-width: 0; }
        .table-responsive { overflow: visible !important; }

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
    <div class="sa-backdrop d-lg-none" onclick="closeSidebar()"></div>

    @include('partials.super-admin.sidebar')

    <div class="sa-main flex-grow-1 d-flex flex-column">
        @include('partials.super-admin.topbar')

        <main class="flex-grow-1">
            <div class="container-fluid py-4">
                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- ===============================
     Sidebar script
   =============================== --}}
<script>
const wrapper = document.getElementById('saWrapper');
const toggleBtn = document.getElementById('saToggleBtn');

function isDesktop() {
    return window.matchMedia('(min-width: 992px)').matches;
}

function toggleSidebar() {
    if (isDesktop()) {
        wrapper.classList.toggle('sidebar-collapsed');
        localStorage.setItem(
            'saSidebarCollapsed',
            wrapper.classList.contains('sidebar-collapsed') ? '1' : '0'
        );
    } else {
        wrapper.classList.toggle('sidebar-open');
        toggleBtn?.setAttribute('aria-expanded', wrapper.classList.contains('sidebar-open'));
    }
}

function closeSidebar() {
    wrapper.classList.remove('sidebar-open');
}

(function initSidebarState() {
    const saved = localStorage.getItem('saSidebarCollapsed');
    if (saved === '1' && isDesktop()) {
        wrapper.classList.add('sidebar-collapsed');
    }
})();
</script>

{{-- Page scripts stack --}}
@stack('scripts')

{{-- =========================
   AUTO REDIRECT JIKA IDLE (115 menit)
   - Tidak POST ke logout untuk menghindari 419
   - Langsung arahkan ke login?expired=1
   ========================= --}}
<script>
(function () {
    const IDLE_MINUTES = 115;
    const IDLE_MS = IDLE_MINUTES * 60 * 1000;

    let timer;

    function doLogoutExpired() {
        window.location.href = "{{ route('login') }}?expired=1";
    }

    function reset() {
        clearTimeout(timer);
        timer = setTimeout(doLogoutExpired, IDLE_MS);
    }

    ["mousemove", "mousedown", "click", "scroll", "keypress", "touchstart"].forEach(function (evt) {
        window.addEventListener(evt, reset, { passive: true });
    });

    reset();
})();
</script>

</body>
</html>