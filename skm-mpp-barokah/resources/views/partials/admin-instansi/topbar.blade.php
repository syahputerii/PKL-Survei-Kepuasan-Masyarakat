<header class="sa-topbar d-flex align-items-center px-3 px-lg-4">
    <div class="d-flex align-items-center w-100 justify-content-between gap-3">

        {{-- Left section --}}
        <div class="d-flex align-items-center gap-3">
            {{-- Toggle sidebar --}}
            <button
                type="button"
                class="sa-hamburger btn btn-sm btn-light"
                data-sidebar-toggle
                aria-label="Toggle sidebar"
            >
                <i class="bi bi-list"></i>
            </button>

            <h6 class="mb-0 fw-bold">
                @yield('page_title', 'Dashboard')
            </h6>
        </div>

        {{-- Right section --}}
        <div class="d-flex align-items-center gap-3">
            <div class="text-muted small" id="tanggal-realtime">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>

            <div class="sa-topbar-divider"></div>

            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle"></i>
                <span class="fw-semibold small">Admin Instansi</span>
            </div>
        </div>

    </div>
</header>