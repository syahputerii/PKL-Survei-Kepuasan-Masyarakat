{{-- resources/views/super-admin/pengguna.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
@php
    // helper inisial avatar
    function initials_user($text) {
        $words = preg_split('/\s+/', trim((string)$text));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach ($take as $w) { $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini ?: 'A');
    }
@endphp

{{-- =========================
   FIX CSS (seperti instansi)
========================= --}}
<style>
.card.rounded-4.overflow-hidden{ border-radius: 1rem !important; }

.table-modern th:first-child,
.table-modern td:first-child { padding-left: 1.25rem !important; }

.table-modern th:last-child,
.table-modern td:last-child { padding-right: 1.25rem !important; }

.table-modern .btn-icon{ border-radius: .75rem; }

.avatar-circle{
  width: 44px; height: 44px;
  border-radius: 999px;
  display:flex; align-items:center; justify-content:center;
  background:#E9F4FF; color:#0B5ED7;
  font-weight:700;
  border:1px solid rgba(13,110,253,.15);
}

.badge-status{
  display:inline-flex; align-items:center; gap:.5rem;
  padding:.45rem .75rem; border-radius:999px;
  font-weight:600; font-size:.85rem;
  border:1px solid transparent;
}
.badge-status--active{ background:#E7F7EE; color:#198754; border-color:#BFE8CF; }
.badge-status--inactive{ background:#FFF3CD; color:#B58100; border-color:#FFE69C; }

.dot{ width:8px; height:8px; border-radius:999px; display:inline-block; }
.dot-success{ background:#198754; }
.dot-warning{ background:#F0AD4E; }
.dot-info{ background:#0D6EFD; }

.badge-stat{
  display:inline-flex; align-items:center; gap:.5rem;
  padding:.45rem .75rem; border-radius:999px;
  background:#fff; border:1px solid rgba(0,0,0,.06);
}

/* ✅ biar dropdown tidak ketutup rounded card */
.dropdown-menu{ z-index: 1060; }
</style>

{{-- PAGE HEADER --}}
<div class="page-header mb-3">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
      <h4 class="mb-0 fw-semibold text-dark">Manajemen Pengguna</h4>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-primary-main btn-sm btn-elev" type="button"
              data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
        <i class="bi bi-plus-lg me-1"></i> Tambah Admin
      </button>
    </div>
  </div>
</div>

<div class="card card-elev border-0 rounded-4 overflow-hidden">
  <div class="card-body pb-0">
    {{-- Toolbar --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
      <div class="d-flex flex-wrap gap-2">
        <span class="badge badge-stat">
          <span class="dot dot-info"></span>
          Total: <span id="totalAdmin" class="fw-semibold text-dark ms-1">0</span>
        </span>
        <span class="badge badge-stat">
          <span class="dot dot-success"></span>
          Aktif: <span id="aktifAdmin" class="fw-semibold text-dark ms-1">0</span>
        </span>
        <span class="badge badge-stat">
          <span class="dot dot-warning"></span>
          Nonaktif: <span id="nonaktifAdmin" class="fw-semibold text-dark ms-1">0</span>
        </span>
      </div>

      <div class="d-flex gap-2 align-items-center">
        <form class="d-flex" role="search" aria-label="Cari admin" id="formCariPengguna">
          <div class="input-group input-group-sm input-group-modern">
            <span class="input-group-text bg-white border-end-0">
              <i class="bi bi-search"></i>
            </span>
            <input type="text"
                   id="searchPengguna"
                   class="form-control border-start-0"
                   placeholder="Cari nama, username, email, instansi..."
                   aria-label="Cari admin">
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Table --}}
  <div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
      <thead>
        <tr>
          <th class="col-no">No</th>
          <th>Admin</th>
          <th class="col-meta">Instansi</th>
          <th class="col-meta">Status</th>
          <th class="col-action text-end">Aksi</th>
        </tr>
      </thead>
      <tbody id="penggunaTableBody"></tbody>
    </table>
  </div>
</div>

{{-- MODAL INFO FILTER --}}
<div class="modal fade" id="modalInfoFilter" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-semibold">Filter</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-info border-0 rounded-3 mb-0">
          Pencarian memfilter: nama_lengkap / username / email / instansi.
        </div>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-primary-main" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL: Tambah Admin --}}
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 pb-0">
        <div>
          <h5 class="modal-title fw-semibold">Tambah Admin</h5>
          <div class="text-muted small">Password default: <b>admin123</b> (jika dikosongkan)</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body pt-3">
        <form id="formTambahAdmin">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nama Lengkap</label>
              <input name="nama_lengkap" type="text" class="form-control form-control-modern" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <input name="username" type="text" class="form-control form-control-modern" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input name="email" type="email" class="form-control form-control-modern" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <input id="tambah_password" name="kata_sandi" type="password" class="form-control form-control-modern">
                <button class="btn btn-light" type="button" id="btnToggleTambahPass">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Instansi</label>
              <select id="tambah_id_instansi" name="id_instansi" class="form-select form-control-modern" required>
                <option value="" selected disabled>Memuat instansi...</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Role</label>
              <select name="role" class="form-select form-control-modern">
                <option value="admin_instansi" selected>admin_instansi</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" class="form-select form-control-modern">
                <option value="aktif" selected>Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formTambahAdmin" class="btn btn-primary-main btn-elev">Simpan</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL: Edit Admin --}}
<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 pb-0">
        <div>
          <h5 class="modal-title fw-semibold">Edit Admin</h5>
          <div class="text-muted small">Kosongkan password jika tidak diubah.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body pt-3">
        <form id="formEditAdmin">
          <input type="hidden" id="edit_id_pengguna" name="id_pengguna">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nama Lengkap</label>
              <input id="edit_nama_lengkap" name="nama_lengkap" class="form-control form-control-modern" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <input id="edit_username" name="username" class="form-control form-control-modern" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input id="edit_email" name="email" type="email" class="form-control form-control-modern" required>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <input id="edit_kata_sandi" name="kata_sandi" type="password"
                       class="form-control form-control-modern" placeholder="Kosongkan jika tidak diubah">
                <button class="btn btn-light" type="button" id="btnToggleEditPass">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Instansi</label>
              <select id="edit_id_instansi" name="id_instansi" class="form-select form-control-modern" required>
                <option value="" disabled>Pilih instansi...</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Role</label>
              <select id="edit_role" name="role" class="form-select form-control-modern">
                <option value="admin_instansi">admin_instansi</option>
                <option value="super_admin">super_admin</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Status</label>
              <select id="edit_status" name="status" class="form-select form-control-modern">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
            </div>

          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formEditAdmin" class="btn btn-primary-main btn-elev">Simpan Perubahan</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL: Konfirmasi Status --}}
<div class="modal fade" id="modalToggleStatus" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-semibold">Ubah Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-warning border-0 rounded-3 mb-0">
          Ubah status admin <span class="fw-semibold" id="toggle_name">Admin</span>?
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary-main btn-elev" id="btnConfirmToggleStatus">Ya, Ubah</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL: Reset Password --}}
<div class="modal fade" id="modalResetPassword" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-semibold">Reset Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-warning border-0 rounded-3 mb-0">
          Kirim link reset password untuk <span class="fw-semibold" id="reset_name">Admin</span> ke email terdaftar?
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-warning btn-elev" id="btnConfirmResetPassword">Ya, Kirim</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL: Hapus --}}
<div class="modal fade" id="modalHapusAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-semibold">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-danger border-0 rounded-3 mb-0">
          Anda yakin ingin menghapus <span class="fw-semibold" id="hapus_name">Admin</span>?
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger btn-elev" id="btnConfirmHapusAdmin">Ya, Hapus</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL NOTIF (SUKSES / GAGAL) --}}
<div class="modal fade" id="modalNotif" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-body text-center p-4">
        <div id="notifIcon" class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
             style="width:64px;height:64px;">
          <i id="notifIconInner" class="bi" style="font-size:28px;"></i>
        </div>
        <h5 class="fw-bold mb-2" id="notifTitle">Berhasil</h5>
        <p class="text-muted mb-3" id="notifMessage">Data berhasil diproses.</p>
        <button type="button" class="btn btn-primary-main w-100" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

  // ✅ ENDPOINT API versi tabel admin (pastikan route ini ada)
  const API_ADMINS   = "/api/super-admin/pengguna";     // <<< WAJIB: sesuaikan dengan route kamu
  const API_INSTANSI = "/api/super-admin/instansi";
  // ✅ Reset via email (link reset). Jika backend kamu masih pakai /reset-password,
  //    kamu bisa ubah SUFFIX di bawah ini kembali ke "/reset-password".
  const RESET_EMAIL_SUFFIX = "/send-reset-link";

  const CSRF = "{{ csrf_token() }}";

  let ADMINS_CACHE = [];
  let INSTANSI_CACHE = [];
  let toggleTargetId = null;
  let resetTargetId = null;
  let deleteTargetId = null;

  /* =========================
     NOTIF MODAL
  ========================= */
  const modalNotifEl = document.getElementById("modalNotif");
  const notifTitle = document.getElementById("notifTitle");
  const notifMessage = document.getElementById("notifMessage");
  const notifIcon = document.getElementById("notifIcon");
  const notifIconInner = document.getElementById("notifIconInner");

  function showNotif(type, title, message) {
    notifTitle.textContent = title || (type === 'success' ? 'Berhasil' : 'Gagal');
    notifMessage.textContent = message || '';

    if (type === 'success') {
      notifIcon.style.background = "#E7F7EE";
      notifIconInner.className = "bi bi-check-lg";
      notifIconInner.style.color = "#198754";
    } else {
      notifIcon.style.background = "#FDECEC";
      notifIconInner.className = "bi bi-x-lg";
      notifIconInner.style.color = "#dc3545";
    }
    bootstrap.Modal.getOrCreateInstance(modalNotifEl).show();
  }

  function encodeHTML(str){
    return String(str).replaceAll('&','&amp;')
                      .replaceAll('<','&lt;')
                      .replaceAll('>','&gt;')
                      .replaceAll('"','&quot;')
                      .replaceAll("'","&#039;");
  }

  /* ✅ dropdown tidak ke-clip walau card overflow-hidden */
  function reinitDropdowns(){
    document.querySelectorAll('#penggunaTableBody [data-bs-toggle="dropdown"]').forEach(btn=>{
      bootstrap.Dropdown.getOrCreateInstance(btn, {
        boundary: 'viewport',
        popperConfig: { strategy: 'fixed' }
      });
    });
  }

  /* =========================
     LOAD INSTANSI
  ========================= */
  async function loadInstansi(){
    const res = await fetch(API_INSTANSI, { credentials:"same-origin" });
    const json = await res.json().catch(()=> ({}));
    INSTANSI_CACHE = Array.isArray(json.data) ? json.data : [];
  }

  function fillInstansiSelect(selectEl, selectedId=null){
    if(!selectEl) return;
    selectEl.innerHTML = `<option value="" disabled selected>Pilih instansi...</option>`;
    INSTANSI_CACHE.forEach(i=>{
      const opt = document.createElement("option");
      opt.value = i.id_instansi;
      opt.textContent = i.nama_instansi;
      selectEl.appendChild(opt);
    });
    if(selectedId !== null && selectedId !== ""){
      selectEl.value = String(selectedId);
    }
  }

  /* =========================
     LOAD ADMINS
     - API diharapkan mengembalikan array di `data`
     - atau paginate di `data.data`
  ========================= */
  async function loadAdmins(){
    const res = await fetch(API_ADMINS, { credentials:"same-origin", headers: { "Accept":"application/json" } });
    const json = await res.json().catch(()=> ({}));

    // dukung 2 bentuk:
    // 1) { data: [...] }
    // 2) { data: { data: [...] } } (paginate)
    ADMINS_CACHE = Array.isArray(json.data) ? json.data : (json?.data?.data ?? []);

    applyAdminFilter();
  }

  /* =========================
     RENDER TABLE
  ========================= */
  function renderAdminsTable(data){
    const tbody = document.getElementById("penggunaTableBody");

    // ✅ Jika data kosong, tampilkan keterangan
    if (!Array.isArray(data) || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                    Tidak ada data pengguna.
                </td>
            </tr>
        `;

        // (opsional) reset badge statistik biar sesuai
        document.getElementById("totalAdmin").innerText = 0;
        document.getElementById("aktifAdmin").innerText = 0;
        document.getElementById("nonaktifAdmin").innerText = 0;

        return;
    }

    tbody.innerHTML = "";

    let total = 0, aktif = 0, nonaktif = 0;

    data.forEach((a, idx) => {
      total++;

      const status = (a.status || "aktif").toLowerCase();
      if(status === "aktif") aktif++; else nonaktif++;

      const nama = a.nama_lengkap ?? "-";
      const username = a.username ?? "-";
      const email = a.email ?? "-";
      const instansi = a.nama_instansi ?? "-";
      const avatar = (nama || "Admin").trim().split(/\s+/).slice(0,2).map(x=>x[0]).join("").toUpperCase() || "A";

      const id = a.id_pengguna ?? a.id; // jaga-jaga kalau API kamu pakai `id`

      // ✅ Tambahan: deteksi role super_admin untuk membatasi aksi di UI
      const role = (a.role || "").toLowerCase();
      const isSuperAdmin = role === "super_admin";

      // ✅ Dropdown item: Super Admin hanya Reset Password
      const dropdownMenuHtml = isSuperAdmin
        ? `
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li>
              <button class="dropdown-item btn-reset"
                data-id="${id}"
                data-name="${encodeHTML(nama)}"
                data-email="${encodeHTML(email)}">
                <i class="bi bi-key me-2"></i> Reset Password
              </button>
            </li>
          </ul>
        `
        : `
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li>
              <button class="dropdown-item btn-edit"
                data-id="${id}"
                data-nama="${encodeHTML(nama)}"
                data-username="${encodeHTML(username)}"
                data-email="${encodeHTML(email)}"
                data-instansi="${a.id_instansi ?? ''}"
                data-role="${encodeHTML(a.role ?? 'admin_instansi')}"
                data-status="${encodeHTML(status)}">
                <i class="bi bi-pencil-square me-2"></i> Edit
              </button>
            </li>

            <li>
              <button class="dropdown-item btn-toggle"
                data-id="${id}"
                data-name="${encodeHTML(nama)}">
                <i class="bi bi-arrow-repeat me-2"></i>
                ${status === "aktif" ? 'Nonaktifkan' : 'Aktifkan'}
              </button>
            </li>

            <li>
              <button class="dropdown-item btn-reset"
                data-id="${id}"
                data-name="${encodeHTML(nama)}"
                data-email="${encodeHTML(email)}">
                <i class="bi bi-key me-2"></i> Reset Password
              </button>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
              <button class="dropdown-item text-danger btn-hapus"
                data-id="${id}"
                data-name="${encodeHTML(nama)}">
                <i class="bi bi-trash3 me-2"></i> Hapus
              </button>
            </li>
          </ul>
        `;

      tbody.innerHTML += `
        <tr>
          <td class="text-muted fw-semibold">${idx+1}</td>
          <td>
            <div class="d-flex align-items-center gap-3">
              <div class="avatar-circle">${avatar}</div>
              <div>
                <div class="fw-semibold text-dark">${encodeHTML(nama)}</div>
                <div class="text-muted small">${encodeHTML(username)} • ${encodeHTML(email)}</div>
              </div>
            </div>
          </td>
          <td class="fw-semibold">${encodeHTML(instansi)}</td>
          <td>
            ${status === "aktif"
              ? `<span class="badge-status badge-status--active"><span class="dot dot-success"></span>Aktif</span>`
              : `<span class="badge-status badge-status--inactive"><span class="dot dot-warning"></span>Nonaktif</span>`
            }
          </td>
          <td class="text-end">
            <div class="dropdown">
              <button class="btn btn-light btn-sm btn-icon" data-bs-toggle="dropdown">
                <i class="bi bi-three-dots-vertical"></i>
              </button>
              ${dropdownMenuHtml}
            </div>
          </td>
        </tr>`;
    });

    document.getElementById("totalAdmin").innerText = total;
    document.getElementById("aktifAdmin").innerText = aktif;
    document.getElementById("nonaktifAdmin").innerText = nonaktif;

    attachEvents();
    reinitDropdowns();
  }

  /* =========================
     FILTER (client-side)
  ========================= */
  function applyAdminFilter(){
    const input = document.getElementById("searchPengguna");
    const keyword = (input?.value || "").trim().toLowerCase();

    if(!keyword){
      renderAdminsTable(ADMINS_CACHE);
      return;
    }

    const filtered = ADMINS_CACHE.filter(a => {
      const nama = (a.nama_lengkap || "").toLowerCase();
      const username = (a.username || "").toLowerCase();
      const email = (a.email || "").toLowerCase();
      const instansi = (a.nama_instansi || "").toLowerCase();
      return nama.includes(keyword) || username.includes(keyword) || email.includes(keyword) || instansi.includes(keyword);
    });

    renderAdminsTable(filtered);
  }

  /* =========================
     EVENTS BIND
  ========================= */
  function attachEvents(){
    // EDIT
    document.querySelectorAll(".btn-edit").forEach(btn => {
      btn.onclick = async () => {
        document.getElementById("edit_id_pengguna").value = btn.dataset.id;
        document.getElementById("edit_nama_lengkap").value = btn.dataset.nama || "";
        document.getElementById("edit_username").value = btn.dataset.username || "";
        document.getElementById("edit_email").value = btn.dataset.email || "";
        document.getElementById("edit_role").value = btn.dataset.role || "admin_instansi";
        document.getElementById("edit_status").value = (btn.dataset.status || "aktif");

        await loadInstansi();
        fillInstansiSelect(document.getElementById("edit_id_instansi"), btn.dataset.instansi || "");

        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalEditAdmin")).show();
      };
    });

    // TOGGLE STATUS
    document.querySelectorAll(".btn-toggle").forEach(btn => {
      btn.onclick = () => {
        toggleTargetId = btn.dataset.id;
        document.getElementById("toggle_name").textContent = btn.dataset.name || "Admin";
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalToggleStatus")).show();
      };
    });

    // RESET (kirim link via email)
    document.querySelectorAll(".btn-reset").forEach(btn => {
      btn.onclick = () => {
        resetTargetId = btn.dataset.id;
        document.getElementById("reset_name").textContent = btn.dataset.name || "Admin";
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalResetPassword")).show();
      };
    });

    // HAPUS
    document.querySelectorAll(".btn-hapus").forEach(btn => {
      btn.onclick = () => {
        deleteTargetId = btn.dataset.id;
        document.getElementById("hapus_name").textContent = btn.dataset.name || "Admin";
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalHapusAdmin")).show();
      };
    });
  }

  /* =========================
     BIND SEARCH EVENT
  ========================= */
  const formCari = document.getElementById("formCariPengguna");
  if(formCari) formCari.addEventListener("submit", (e)=> e.preventDefault());

  const searchInput = document.getElementById("searchPengguna");
  if(searchInput) searchInput.addEventListener("input", applyAdminFilter);

  /* =========================
     SHOW/HIDE PASSWORD
  ========================= */
  function bindTogglePassword(btnId, inputId){
    const btn = document.getElementById(btnId);
    const inp = document.getElementById(inputId);
    if(!btn || !inp) return;
    btn.addEventListener("click", ()=>{
      inp.type = inp.type === "password" ? "text" : "password";
      btn.querySelector("i").className = inp.type === "password" ? "bi bi-eye" : "bi bi-eye-slash";
    });
  }
  bindTogglePassword("btnToggleTambahPass", "tambah_password");
  bindTogglePassword("btnToggleEditPass", "edit_kata_sandi");

  /* =========================
     OPEN MODAL TAMBAH -> LOAD INSTANSI
  ========================= */
  document.getElementById("modalTambahAdmin").addEventListener("shown.bs.modal", async ()=>{
    await loadInstansi();
    fillInstansiSelect(document.getElementById("tambah_id_instansi"));
  });

  /* =========================
     SUBMIT TAMBAH
  ========================= */
  document.getElementById("formTambahAdmin").addEventListener("submit", async function(e){
    e.preventDefault();

    try{
      const fd = new FormData(this);

      const res = await fetch(API_ADMINS, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" },
        body: fd
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal menambahkan admin. (${res.status})`);

      this.reset();
      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalTambahAdmin")).hide();

      await loadAdmins();
      showNotif("success", "Berhasil Ditambahkan", "Admin berhasil ditambahkan.");
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
  });

  /* =========================
     SUBMIT EDIT
  ========================= */
  document.getElementById("formEditAdmin").addEventListener("submit", async function(e){
    e.preventDefault();
    const id = document.getElementById("edit_id_pengguna").value;

    try{
      const fd = new FormData(this);
      fd.append("_method", "PUT");

      const res = await fetch(`${API_ADMINS}/${id}`, {
        method:"POST",
        headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" },
        body: fd
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal menyimpan perubahan. (${res.status})`);

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalEditAdmin")).hide();

      await loadAdmins();
      showNotif("success", "Berhasil Diperbarui", "Data admin berhasil diperbarui.");
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
  });

  /* =========================
     CONFIRM TOGGLE STATUS
  ========================= */
  document.getElementById("btnConfirmToggleStatus").addEventListener("click", async ()=>{
    if(!toggleTargetId) return;

    try{
      const res = await fetch(`${API_ADMINS}/${toggleTargetId}/toggle-status`, {
        method:"PATCH",
        headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" }
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal mengubah status. (${res.status})`);

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalToggleStatus")).hide();

      await loadAdmins();
      showNotif("success", "Berhasil", "Status admin berhasil diubah.");
      toggleTargetId = null;
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
  });

  /* =========================
     CONFIRM RESET PASSWORD (KIRIM LINK EMAIL)
  ========================= */
  document.getElementById("btnConfirmResetPassword").addEventListener("click", async ()=>{
    if(!resetTargetId) return;

    try{
      const res = await fetch(`${API_ADMINS}/${resetTargetId}${RESET_EMAIL_SUFFIX}`, {
        method:"POST",
        headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" }
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal mengirim link reset password. (${res.status})`);

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalResetPassword")).hide();
      showNotif("success", "Berhasil", "Link reset password sudah dikirim ke email terdaftar.");
      resetTargetId = null;
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
  });

  /* =========================
     CONFIRM HAPUS
  ========================= */
  document.getElementById("btnConfirmHapusAdmin").addEventListener("click", async ()=>{
    if(!deleteTargetId) return;

    try{
      const fd = new FormData();
      fd.append("_method", "DELETE");

      const res = await fetch(`${API_ADMINS}/${deleteTargetId}`, {
        method:"POST",
        headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" },
        body: fd
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal menghapus admin. (${res.status})`);

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalHapusAdmin")).hide();

      await loadAdmins();
      showNotif("success", "Berhasil Dihapus", "Admin berhasil dihapus.");
      deleteTargetId = null;
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
  });

  /* =========================
     INIT
  ========================= */
  loadAdmins();

});
</script>
@endsection