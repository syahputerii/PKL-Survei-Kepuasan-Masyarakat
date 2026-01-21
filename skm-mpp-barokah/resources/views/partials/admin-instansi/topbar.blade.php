<header class="sa-topbar d-flex align-items-center px-3 px-lg-4">
    <div class="d-flex align-items-center gap-3 w-100 justify-content-between">

        <div class="d-flex align-items-center gap-3">
            {{-- tombol hamburger --}}
            <button type="button"
                    class="sa-hamburger btn btn-sm btn-light"
                    data-sidebar-toggle
                    aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            <h6 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h6>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-muted small">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <div class="sa-topbar-divider"></div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle"></i>
                <span class="fw-semibold small">Admin Instansi</span>
            </div>
        </div>
    </div>
</header>