{{-- resources/views/partials/admin-instansi/sidebar.blade.php --}}

{{-- overlay untuk mobile (klik untuk menutup sidebar) --}}
<div class="sa-backdrop" data-sidebar-overlay></div>

<aside class="sa-sidebar d-flex flex-column" id="saSidebar">
    <div class="sa-sidebar-header">
        <div class="sa-brand">
            <div class="sa-brand-logo">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div>
                <p class="sa-brand-title mb-0">Survei Kepuasan Masyarakat</p>
                <div class="sa-brand-subtitle">Admin Instansi</div>
            </div>
        </div>
    </div>

    <nav class="sa-sidebar-menu">
        <div class="sa-menu-label">Menu</div>

        <a class="sa-menu-item {{ request()->routeIs('admin-instansi.dashboard') ? 'active' : '' }}"
           href="{{ route('admin-instansi.dashboard') }}">
            <span class="sa-menu-ic"><i class="bi bi-speedometer2"></i></span>
            Dashboard
        </a>

        <a class="sa-menu-item {{ request()->routeIs('admin-instansi.penerima') ? 'active' : '' }}"
           href="{{ route('admin-instansi.penerima') }}">
            <span class="sa-menu-ic"><i class="bi bi-people"></i></span>
            Daftar Penerima
        </a>

        <a class="sa-menu-item {{ request()->routeIs('admin-instansi.laporan') ? 'active' : '' }}"
           href="{{ route('admin-instansi.laporan') }}">
            <span class="sa-menu-ic"><i class="bi bi-file-earmark-text"></i></span>
            Laporan
        </a>

        {{-- Logout (urutan di bawah Laporan) --}}
        <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
            @csrf
            <button type="submit" class="sa-menu-item w-100 text-start border-0 bg-transparent">
                <span class="sa-menu-ic"><i class="bi bi-box-arrow-right"></i></span>
                Logout
            </button>
        </form>
    </nav>

    <div class="sa-sidebar-footer mt-auto">
        <div class="d-flex justify-content-between align-items-center">
            <span>Admin Instansi</span>
            <span class="opacity-75">v1</span>
        </div>
    </div>
</aside>