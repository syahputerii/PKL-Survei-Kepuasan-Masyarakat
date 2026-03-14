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

        {{-- Logout (pakai modal konfirmasi, bukan confirm() browser) --}}
        <form id="logoutForm" method="POST" action="{{ route('logout.admin_instansi') }}" class="m-0 p-0">
            @csrf
            <button type="button"
                    class="sa-menu-item sa-menu-item-logout w-100 text-start border-0 bg-transparent"
                    data-bs-toggle="modal" data-bs-target="#logoutModal">
                <span class="sa-menu-ic"><i class="bi bi-box-arrow-right"></i></span>
                Logout
            </button>
        </form>
    </nav>

    <div class="sa-sidebar-footer mt-auto">
    <span>&copy; {{ date('Y') }} SKM MPP Barokah</span>
</div>
</aside>

{{-- Modal Konfirmasi Logout (Wibawa) --}}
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
          <button type="button" class="btn sa-logout-btn-danger" id="confirmLogoutBtn">Ya, Logout</button>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- Script submit logout saat tombol "Ya, Logout" diklik --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('confirmLogoutBtn');
    const form = document.getElementById('logoutForm');

    if (btn && form) {
      btn.addEventListener('click', function () {
        form.submit();
      });
    }
  });
</script>