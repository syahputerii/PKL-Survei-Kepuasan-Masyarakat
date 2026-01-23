{{-- resources/views/partials/super-admin/topbar.blade.php --}}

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

        {{-- Divider seperti di Admin Instansi --}}
        <div class="sa-topbar-divider"></div>

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle"></i>
            <span class="fw-semibold">Super Admin</span>
        </div>
    </div>
</header>