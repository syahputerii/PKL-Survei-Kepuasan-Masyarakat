{{-- resources/views/partials/admin-instansi/topbar.blade.php --}}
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

            @php
                $namaInstansiTopbar = session('dummy.instansi_nama')
                    ?? session('admin_instansi.nama_instansi')
                    ?? '-';
            @endphp

            {{-- Klik untuk buka modal (tanpa dropdown/chevron) --}}
            <button
                type="button"
                class="btn btn-link p-0 text-decoration-none d-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#modalProfilAdminInstansi"
                aria-label="Buka profil admin instansi"
                style="color: inherit;"
            >
                <i class="bi bi-person-circle fs-5"></i>

                <div class="d-flex flex-column align-items-start lh-sm">
                    <span class="fw-semibold small">Admin Instansi</span>
                    <span class="text-muted" style="font-size: 12px;">
                        {{ $namaInstansiTopbar }}
                    </span>
                </div>
            </button>
        </div>

    </div>
</header>