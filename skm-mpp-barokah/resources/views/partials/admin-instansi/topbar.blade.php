{{-- resources/views/partials/admin-instansi/topbar.blade.php --}}
@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;

    $admin = Auth::guard('admin_instansi')->user();

    // default
    $namaInstansiTopbar = '-';
    $statusInstansiTopbar = null;

    // Kalau masih ada session dummy lama, tetap hormati
    $namaInstansiTopbar =
        session('dummy.instansi_nama')
        ?? session('admin_instansi.nama_instansi')
        ?? $namaInstansiTopbar;

    // Ambil data instansi dari DB berdasarkan id_instansi admin
    if ($admin && !empty($admin->id_instansi)) {
        $instansiRow = DB::table('instansi')
            ->where('id_instansi', $admin->id_instansi)
            ->first();

        if ($instansiRow) {
            $namaInstansiTopbar = $namaInstansiTopbar !== '-'
                ? $namaInstansiTopbar
                : ($instansiRow->nama_instansi ?? $instansiRow->nama ?? '-');

            $statusInstansiTopbar = strtolower($instansiRow->status ?? '');
        }
    }

    $isInstansiNonaktif = $statusInstansiTopbar === 'nonaktif';
    $isInstansiAktif = $statusInstansiTopbar === 'aktif';
@endphp

<header class="sa-topbar ai-topbar d-flex align-items-center px-3 px-lg-4">
    <div class="ai-topbar-inner d-flex align-items-center w-100 justify-content-between gap-3">

        {{-- Left section --}}
        <div class="ai-topbar-left d-flex align-items-center gap-3">
            <button
                type="button"
                class="sa-hamburger btn btn-sm btn-light"
                data-sidebar-toggle
                aria-label="Toggle sidebar"
            >
                <i class="bi bi-list"></i>
            </button>

            <h6 class="ai-topbar-title mb-0 fw-bold">
                @yield('page_title', 'Dashboard')
            </h6>
        </div>

        {{-- Right section --}}
        <div class="ai-topbar-right d-flex align-items-center gap-3">
            <div class="text-muted sa-topbar-date ai-topbar-date" id="tanggal-realtime">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>

            @if($statusInstansiTopbar)
                <span class="instansi-status-badge {{ $isInstansiNonaktif ? 'status-nonaktif' : 'status-aktif' }}">
                    {{ ucfirst($statusInstansiTopbar) }}
                </span>
            @endif

            <div class="sa-topbar-divider ai-topbar-divider"></div>

            <button
                type="button"
                class="ai-topbar-profile btn btn-link p-0 text-decoration-none d-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#modalProfilAdminInstansi"
                aria-label="Buka profil admin instansi"
            >
                <i class="bi bi-person-circle fs-5 ai-topbar-profile-icon"></i>

                <div class="ai-topbar-profile-info d-flex flex-column align-items-start lh-sm">
                    <span class="fw-semibold sa-topbar-role ai-topbar-role">Admin Instansi</span>
                    <span class="text-muted sa-topbar-instansi ai-topbar-instansi">
                        {{ $namaInstansiTopbar }}
                    </span>

                    @if($isInstansiNonaktif)
                        <span class="text-danger small ai-topbar-status-note">
                            Instansi sedang nonaktif
                        </span>
                    @endif
                </div>
            </button>
        </div>

    </div>
</header>

<style>
    .instansi-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
    }

    .status-aktif {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .status-nonaktif {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }
</style>