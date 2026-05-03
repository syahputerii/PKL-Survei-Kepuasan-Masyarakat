{{-- resources/views/partials/super-admin/sidebar.blade.php --}}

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
                    <div class="sa-brand-subtitle">Super Admin</div>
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

        {{-- Menu Tempat Sampah / Soft Delete --}}
        <a href="{{ route('superadmin.tempat-sampah') }}"
           class="sa-menu-item {{ request()->routeIs('superadmin.tempat-sampah*') ? 'active' : '' }}">
            <span class="sa-menu-ic" aria-hidden="true"><i class="bi bi-trash3"></i></span>
            <span class="sa-menu-text">Arsip Data Terhapus</span>
        </a>

        {{-- Logout (panggil modal, bukan submit langsung) --}}
        <form id="logoutFormSuper" method="POST" action="{{ route('logout.super_admin') }}" class="m-0 p-0">
            @csrf
            <button type="button"
                    class="sa-menu-item sa-menu-item-logout w-100 text-start border-0 bg-transparent"
                    data-bs-toggle="modal" data-bs-target="#logoutModal">
                <span class="sa-menu-ic" aria-hidden="true"><i class="bi bi-box-arrow-right"></i></span>
                <span class="sa-menu-text">Logout</span>
            </button>
        </form>
    </nav>

    {{-- Footer --}}
    <div class="sa-sidebar-footer">
        <span>&copy; {{ date('Y') }} SKM MPP Barokah</span>
    </div>
</aside>

{{-- Modal Konfirmasi Logout (pakai style dari app.css) --}}
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered sa-logout-modal">
    <div class="modal-content">
      <button type="button" class="sa-logout-close" data-bs-dismiss="modal" aria-label="Tutup">
        <i class="bi bi-x-lg"></i>
      </button>

      <div class="sa-logout-body text-center">
        <div class="sa-logout-icon">
          <i class="bi bi-box-arrow-right"></i>
        </div>

        <div class="sa-logout-title">KONFIRMASI LOGOUT</div>
        <div class="sa-logout-desc">
          Apakah Anda yakin ingin keluar dari akun?
        </div>

        <div class="sa-logout-actions">
          <button type="button" class="btn sa-logout-btn-soft" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn sa-logout-btn-danger" id="confirmLogoutBtn">
            Ya, Logout
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Script: submit form Super Admin saat klik "Ya, Logout" --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('confirmLogoutBtn');
    const formSuper = document.getElementById('logoutFormSuper');

    if (btn && formSuper) {
      btn.addEventListener('click', function () {
        formSuper.submit();
      });
    }
  });
</script>