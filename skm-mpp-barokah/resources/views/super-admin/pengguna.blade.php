@extends('layouts.super-admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@push('styles')
<style>
    .sa-input-error {
        border-color: #dc3545 !important;
        box-shadow: none !important;
    }

    .sa-field-error {
        display: block;
        min-height: 20px;
        margin-top: 6px;
        font-size: 0.875rem;
        font-weight: 500;
        color: #dc2626;
    }

    .sa-notif-modal .modal-dialog {
        max-width: 420px;
    }

    .sa-notif-modal .modal-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
    }

    .sa-notif-modal__icon {
        width: 58px;
        height: 58px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .sa-notif-modal__icon i {
        font-size: 28px;
    }

    .sa-notif-modal__title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        line-height: 1.35;
    }

    .sa-notif-modal__text {
        color: #475569;
        font-size: 14px;
        margin-bottom: 18px;
        line-height: 1.5;
    }

    .sa-notif-modal__btn {
        border: 0;
        border-radius: 999px;
        padding: 10px 20px;
        width: 100%;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(90deg, #2563eb, #60a5fa);
    }

    .sa-notif-modal__btn:hover {
        color: #fff;
        opacity: .95;
    }

    #topAlertBox {
        transition: all 0.25s ease;
        min-width: 280px;
        max-width: 340px;
    }
</style>
@endpush

@section('content')
@php
    function initials_user($text) {
        $words = preg_split('/\s+/', trim((string)$text));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach ($take as $w) { $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini ?: 'A');
    }
@endphp

<div class="sa-pengguna-page">

    {{-- HERO --}}
    <div class="sa-pengguna-hero mb-3">
        <div class="sa-pengguna-hero__content">
            <div>
                <div class="sa-pengguna-hero__badge">
                    <i class="bi bi-people me-2"></i>
                    Manajemen Pengguna
                </div>
                <h3 class="sa-pengguna-hero__title mb-2">Kelola Admin Instansi</h3>
            </div>

            <div class="sa-pengguna-hero__action">
                <button class="btn sa-btn-primary-color"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahAdmin">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Admin
                </button>
            </div>
        </div>
    </div>

    {{-- PANEL --}}
    <div class="sa-pengguna-panel">
        <div class="sa-pengguna-panel__top">
            <div class="sa-pengguna-stat-list">
                <div class="sa-pengguna-stat-card">
                    <div class="sa-pengguna-stat-card__icon bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="sa-pengguna-stat-card__label">Total Admin</div>
                        <div class="sa-pengguna-stat-card__value" id="totalAdmin">0</div>
                    </div>
                </div>

                <div class="sa-pengguna-stat-card">
                    <div class="sa-pengguna-stat-card__icon bg-success-subtle text-success">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div>
                        <div class="sa-pengguna-stat-card__label">Admin Aktif</div>
                        <div class="sa-pengguna-stat-card__value" id="aktifAdmin">0</div>
                    </div>
                </div>

                <div class="sa-pengguna-stat-card">
                    <div class="sa-pengguna-stat-card__icon bg-warning-subtle text-warning">
                        <i class="bi bi-person-dash-fill"></i>
                    </div>
                    <div>
                        <div class="sa-pengguna-stat-card__label">Nonaktif</div>
                        <div class="sa-pengguna-stat-card__value" id="nonaktifAdmin">0</div>
                    </div>
                </div>
            </div>

            <div class="sa-pengguna-toolbar">
                <form class="sa-pengguna-search" role="search" aria-label="Cari admin" id="formCariPengguna">
                    <div class="input-group">
                        <span class="input-group-text sa-pengguna-search__icon">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               id="searchPengguna"
                               class="form-control sa-pengguna-search__input"
                               placeholder="Cari nama, username, email, instansi..."
                               aria-label="Cari admin">
                    </div>
                </form>
            </div>
        </div>

        <div class="sa-pengguna-table-wrap">
            <div class="table-responsive">
                <table class="table sa-pengguna-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th>Admin</th>
                            <th style="width: 200px;">Instansi</th>
                            <th style="width: 150px;">Status</th>
                            <th style="width: 92px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="penggunaTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- MODAL INFO FILTER --}}
<div class="modal fade" id="modalInfoFilter" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 sa-pengguna-modal">
      <div class="modal-header border-0 pb-0">
        <div>
            <div class="sa-modal-kicker">Informasi</div>
            <h5 class="modal-title fw-bold mb-0">Filter Pencarian</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-info border-0 rounded-4 mb-0">
          Pencarian memfilter: nama lengkap, username, email, dan instansi.
        </div>
      </div>
      <div class="modal-footer border-0">
        <button class="btn sa-btn-primary-color" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL TAMBAH ADMIN --}}
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 sa-pengguna-modal">
      <div class="modal-header border-0 pb-0">
        <div>
          <div class="sa-modal-kicker">Form Data Baru</div>
          <h5 class="modal-title fw-bold mb-0">Tambah Admin</h5>
          <div class="text-muted small">Password default: <b>admin123</b> jika dikosongkan.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body pt-3">
        <form id="formTambahAdmin" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nama Lengkap</label>
              <input name="nama_lengkap" type="text" class="form-control sa-input-modern">
              <div class="sa-field-error" data-error-for="nama_lengkap"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <input name="username" type="text" class="form-control sa-input-modern">
              <div class="sa-field-error" data-error-for="username"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input name="email" type="email" class="form-control sa-input-modern">
              <div class="sa-field-error" data-error-for="email"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <input id="tambah_password" name="kata_sandi" type="password" class="form-control sa-input-modern">
                <button class="btn sa-btn-soft-color" type="button" id="btnToggleTambahPass">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div class="sa-field-error" data-error-for="kata_sandi"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Instansi</label>
              <select id="tambah_id_instansi" name="id_instansi" class="form-select sa-input-modern">
                <option value="" selected disabled>Memuat instansi...</option>
              </select>
              <div class="sa-field-error" data-error-for="id_instansi"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Role</label>
              <select name="role" class="form-select sa-input-modern">
                <option value="admin_instansi" selected>admin_instansi</option>
              </select>
              <div class="sa-field-error" data-error-for="role"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" class="form-select sa-input-modern">
                <option value="aktif" selected>Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
              <div class="sa-field-error" data-error-for="status"></div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formTambahAdmin" class="btn sa-btn-primary-color" id="btnSubmitTambahAdmin">
          Simpan
        </button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL EDIT ADMIN --}}
<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 sa-pengguna-modal">
      <div class="modal-header border-0 pb-0">
        <div>
          <div class="sa-modal-kicker">Pembaruan Data</div>
          <h5 class="modal-title fw-bold mb-0">Edit Admin</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body pt-3">
        <form id="formEditAdmin" novalidate>
          <input type="hidden" id="edit_id_pengguna" name="id_pengguna">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nama Lengkap</label>
              <input id="edit_nama_lengkap" name="nama_lengkap" class="form-control sa-input-modern">
              <div class="sa-field-error" data-error-for="nama_lengkap"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Username</label>
              <input id="edit_username" name="username" class="form-control sa-input-modern">
              <div class="sa-field-error" data-error-for="username"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Email</label>
              <input id="edit_email" name="email" type="email" class="form-control sa-input-modern">
              <div class="sa-field-error" data-error-for="email"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <input id="edit_kata_sandi" name="kata_sandi" type="password"
                       class="form-control sa-input-modern" placeholder="Kosongkan jika tidak diubah">
                <button class="btn sa-btn-soft-color" type="button" id="btnToggleEditPass">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div class="sa-field-error" data-error-for="kata_sandi"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Instansi</label>
              <select id="edit_id_instansi" name="id_instansi" class="form-select sa-input-modern">
                <option value="" disabled>Pilih instansi...</option>
              </select>
              <div class="sa-field-error" data-error-for="id_instansi"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Role</label>
              <select id="edit_role" name="role" class="form-select sa-input-modern" disabled>
                <option value="admin_instansi">admin_instansi</option>
                <option value="super_admin">super_admin</option>
              </select>
              <div class="sa-field-error" data-error-for="role"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Status</label>
              <select id="edit_status" name="status" class="form-select sa-input-modern">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
              </select>
              <div class="sa-field-error" data-error-for="status"></div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
        <button type="submit" form="formEditAdmin" class="btn sa-btn-primary-color" id="btnSubmitEditAdmin">
          Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL TOGGLE STATUS --}}
<div class="modal fade" id="modalToggleStatus" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 sa-pengguna-modal">
      <div class="modal-header border-0 pb-0">
        <div>
            <div class="sa-modal-kicker">Konfirmasi</div>
            <h5 class="modal-title fw-bold mb-0">Ubah Status</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-warning border-0 rounded-4 mb-0">
          Ubah status admin <span class="fw-semibold" id="toggle_name">Admin</span>?
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn sa-btn-primary-color" id="btnConfirmToggleStatus">Ya, Ubah</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HAPUS ADMIN --}}
<div class="modal fade" id="modalHapusAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 sa-pengguna-modal">
      <div class="modal-header border-0 pb-0">
        <div>
            <div class="sa-modal-kicker text-danger">Konfirmasi</div>
            <h5 class="modal-title fw-bold mb-0">Hapus Admin</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-danger border-0 rounded-4 mb-0">
          Anda yakin ingin menghapus <span class="fw-semibold" id="hapus_name">Admin</span>?
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn sa-btn-danger-color" id="btnConfirmHapusAdmin">Ya, Hapus</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL NOTIF --}}
<div class="modal fade sa-notif-modal" id="modalNotif" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3 text-center">
      <div class="modal-body px-3 py-4 px-md-4">
        <div id="notifIcon" class="sa-notif-modal__icon">
          <i id="notifIconInner" class="bi"></i>
        </div>
        <div class="sa-notif-modal__title" id="notifTitle">Berhasil</div>
        <div class="sa-notif-modal__text" id="notifMessage">Data berhasil diproses.</div>
        <button type="button" class="btn sa-notif-modal__btn" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

{{-- POPUP ATAS --}}
<div class="position-fixed top-0 end-0 p-3" style="z-index: 2000;">
  <div id="topAlertBox" class="alert alert-warning alert-dismissible fade d-none shadow border-0 rounded-3" role="alert">
    <span id="topAlertMessage">Pesan notifikasi</span>
    <button type="button" class="btn-close" id="topAlertClose" aria-label="Close"></button>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

  const API_ADMINS   = "/api/super-admin/pengguna";
  const API_INSTANSI = "/api/super-admin/instansi";
  const MAX_ADMIN_PER_INSTANSI = 2;

  function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  }

  let ADMINS_CACHE = [];
  let INSTANSI_CACHE = [];
  let toggleTargetId = null;
  let deleteTargetId = null;
  let initialEditData = null;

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

  function showTopAlert(message, type = 'warning') {
    const box = document.getElementById('topAlertBox');
    const text = document.getElementById('topAlertMessage');
    const btnClose = document.getElementById('topAlertClose');

    if (!box || !text) return;

    box.className = 'alert alert-dismissible fade shadow border-0 rounded-3';
    box.classList.add(`alert-${type}`);

    text.textContent = message || 'Terjadi notifikasi.';
    box.classList.remove('d-none');

    setTimeout(() => {
      box.classList.add('show');
    }, 10);

    const hideAlert = () => {
      box.classList.remove('show');
      setTimeout(() => {
        box.classList.add('d-none');
      }, 200);
    };

    if (btnClose) {
      btnClose.onclick = hideAlert;
    }

    setTimeout(hideAlert, 2500);
  }

  function encodeHTML(str){
    return String(str).replaceAll('&','&amp;')
                      .replaceAll('<','&lt;')
                      .replaceAll('>','&gt;')
                      .replaceAll('"','&quot;')
                      .replaceAll("'","&#039;");
  }

  function reinitDropdowns(){
    document.querySelectorAll('#penggunaTableBody [data-bs-toggle="dropdown"]').forEach(btn=>{
      bootstrap.Dropdown.getOrCreateInstance(btn, {
        boundary: 'viewport',
        popperConfig: { strategy: 'fixed' }
      });
    });
  }

  function setFieldError(form, fieldName, message) {
    const field = form.querySelector(`[name="${fieldName}"]`);
    const errorEl = form.querySelector(`[data-error-for="${fieldName}"]`);

    if (field) field.classList.add('sa-input-error');
    if (errorEl) errorEl.textContent = message || '';
  }

  function clearFieldError(form, fieldName) {
    const field = form.querySelector(`[name="${fieldName}"]`);
    const errorEl = form.querySelector(`[data-error-for="${fieldName}"]`);

    if (field) field.classList.remove('sa-input-error');
    if (errorEl) errorEl.textContent = '';
  }

  function clearFormErrors(form) {
    if (!form) return;
    form.querySelectorAll('.sa-input-error').forEach(el => el.classList.remove('sa-input-error'));
    form.querySelectorAll('.sa-field-error').forEach(el => el.textContent = '');
  }

  function validateEmail(value) {
    const val = String(value || '').trim();
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
  }

  function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;

    if (isLoading) {
      if (!button.dataset.originalHtml) {
        button.dataset.originalHtml = button.innerHTML;
      }

      button.disabled = true;
      button.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        ${loadingText}
      `;
    } else {
      button.disabled = false;
      if (button.dataset.originalHtml) {
        button.innerHTML = button.dataset.originalHtml;
      }
    }
  }

  function setTableLoading(message = 'Memuat data admin...') {
    const tbody = document.getElementById("penggunaTableBody");
    if (!tbody) return;

    tbody.innerHTML = `
      <tr>
        <td colspan="5" class="text-center py-4 text-muted">
          <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          ${message}
        </td>
      </tr>
    `;
  }

  function setSelectLoading(selectEl, message = 'Memuat instansi...') {
    if (!selectEl) return;
    selectEl.innerHTML = `<option value="" selected disabled>${message}</option>`;
  }

  function getInstansiAdminUsageMap(exceptUserId = null) {
    const usage = {};

    (ADMINS_CACHE || []).forEach(admin => {
      const role = String(admin.role || '').toLowerCase();
      const idInstansi = admin.id_instansi;
      const idPengguna = admin.id_pengguna ?? admin.id;

      if (role !== 'admin_instansi') return;
      if (!idInstansi) return;
      if (exceptUserId !== null && String(idPengguna) === String(exceptUserId)) return;

      const key = String(idInstansi);
      usage[key] = (usage[key] || 0) + 1;
    });

    return usage;
  }

  function isInstansiFull(instansiId, exceptUserId = null) {
    if (!instansiId) return false;
    const usage = getInstansiAdminUsageMap(exceptUserId);
    return (usage[String(instansiId)] || 0) >= MAX_ADMIN_PER_INSTANSI;
  }

  function validateInstansiLimit(form, fieldName, instansiId, exceptUserId = null, allowCurrentInstansiId = null) {
    const value = String(instansiId || '').trim();
    if (!value) return true;

    if (allowCurrentInstansiId !== null && String(value) === String(allowCurrentInstansiId)) {
      clearFieldError(form, fieldName);
      return true;
    }

    if (isInstansiFull(value, exceptUserId)) {
      setFieldError(form, fieldName, `Instansi sudah digunakan maksimal ${MAX_ADMIN_PER_INSTANSI} admin.`);
      return false;
    }

    clearFieldError(form, fieldName);
    return true;
  }

  function validateTambahAdminForm(form) {
    clearFormErrors(form);
    let valid = true;

    const nama = form.querySelector('[name="nama_lengkap"]')?.value?.trim() || '';
    const username = form.querySelector('[name="username"]')?.value?.trim() || '';
    const email = form.querySelector('[name="email"]')?.value?.trim() || '';
    const instansi = form.querySelector('[name="id_instansi"]')?.value?.trim() || '';

    if (!nama) {
      setFieldError(form, 'nama_lengkap', 'Nama lengkap wajib diisi.');
      valid = false;
    }

    if (!username) {
      setFieldError(form, 'username', 'Username wajib diisi.');
      valid = false;
    }

    if (!email) {
      setFieldError(form, 'email', 'Email wajib diisi.');
      valid = false;
    } else if (!validateEmail(email)) {
      setFieldError(form, 'email', 'Format email tidak valid.');
      valid = false;
    }

    if (!instansi) {
      setFieldError(form, 'id_instansi', 'Instansi wajib dipilih.');
      valid = false;
    } else if (!validateInstansiLimit(form, 'id_instansi', instansi)) {
      valid = false;
    }

    if (!valid) {
      const firstError = form.querySelector('.sa-input-error');
      if (firstError) firstError.focus();
    }

    return valid;
  }

  function validateEditAdminForm(form) {
    clearFormErrors(form);
    let valid = true;

    const nama = form.querySelector('[name="nama_lengkap"]')?.value?.trim() || '';
    const username = form.querySelector('[name="username"]')?.value?.trim() || '';
    const email = form.querySelector('[name="email"]')?.value?.trim() || '';
    const instansiEl = form.querySelector('[name="id_instansi"]');
    const statusEl = form.querySelector('[name="status"]');
    const currentUserId = document.getElementById("edit_id_pengguna")?.value || null;
    const currentInstansiId = initialEditData?.id_instansi || null;

    if (!document.getElementById("edit_nama_lengkap").disabled && !nama) {
      setFieldError(form, 'nama_lengkap', 'Nama lengkap wajib diisi.');
      valid = false;
    }

    if (!document.getElementById("edit_username").disabled && !username) {
      setFieldError(form, 'username', 'Username wajib diisi.');
      valid = false;
    }

    if (!document.getElementById("edit_email").disabled && !email) {
      setFieldError(form, 'email', 'Email wajib diisi.');
      valid = false;
    } else if (!document.getElementById("edit_email").disabled && email && !validateEmail(email)) {
      setFieldError(form, 'email', 'Format email tidak valid.');
      valid = false;
    }

    if (instansiEl && !instansiEl.disabled && !(instansiEl.value || '').trim()) {
      setFieldError(form, 'id_instansi', 'Instansi wajib dipilih.');
      valid = false;
    } else if (
      instansiEl &&
      !instansiEl.disabled &&
      (instansiEl.value || '').trim() &&
      !validateInstansiLimit(form, 'id_instansi', instansiEl.value, currentUserId, currentInstansiId)
    ) {
      valid = false;
    }

    if (statusEl && !statusEl.disabled && !(statusEl.value || '').trim()) {
      setFieldError(form, 'status', 'Status wajib dipilih.');
      valid = false;
    }

    if (!valid) {
      const firstError = form.querySelector('.sa-input-error');
      if (firstError) firstError.focus();
    }

    return valid;
  }

  function resetTambahAdminForm() {
    const form = document.getElementById("formTambahAdmin");
    if (!form) return;
    form.reset();
    clearFormErrors(form);

    const selectInstansi = document.getElementById("tambah_id_instansi");
    if (selectInstansi) {
      selectInstansi.innerHTML = `<option value="" selected disabled>Memuat instansi...</option>`;
    }

    const pass = document.getElementById("tambah_password");
    const btn = document.getElementById("btnToggleTambahPass");
    if (pass) pass.type = 'password';
    if (btn?.querySelector('i')) btn.querySelector('i').className = 'bi bi-eye';
  }

  function resetEditAdminForm() {
    const form = document.getElementById("formEditAdmin");
    if (!form) return;
    form.reset();
    clearFormErrors(form);
    initialEditData = null;

    const pass = document.getElementById("edit_kata_sandi");
    const btn = document.getElementById("btnToggleEditPass");
    if (pass) pass.type = 'password';
    if (btn?.querySelector('i')) btn.querySelector('i').className = 'bi bi-eye';
  }

  async function loadInstansi(selectEl = null){
    if (selectEl) {
      setSelectLoading(selectEl, 'Memuat instansi...');
    }

    const res = await fetch(API_INSTANSI, { credentials:"same-origin" });
    const json = await res.json().catch(()=> ({}));
    INSTANSI_CACHE = Array.isArray(json.data) ? json.data : [];
  }

  function fillInstansiSelect(selectEl, selectedId = null, exceptUserId = null, allowCurrentInstansiId = null){
    if(!selectEl) return;

    const usage = getInstansiAdminUsageMap(exceptUserId);

    selectEl.innerHTML = `<option value="" disabled selected>Pilih instansi...</option>`;

    INSTANSI_CACHE.forEach(i => {
      const instansiId = String(i.id_instansi);
      const count = usage[instansiId] || 0;
      const isCurrentSelected = allowCurrentInstansiId !== null && String(allowCurrentInstansiId) === instansiId;
      const isFull = count >= MAX_ADMIN_PER_INSTANSI && !isCurrentSelected;

      const opt = document.createElement("option");
      opt.value = i.id_instansi;
      opt.textContent = isFull
        ? `${i.nama_instansi} (maksimal ${MAX_ADMIN_PER_INSTANSI} admin)`
        : i.nama_instansi;

      if (isFull) {
        opt.disabled = true;
        opt.dataset.full = "1";
      }

      selectEl.appendChild(opt);
    });

    if(selectedId !== null && selectedId !== ""){
      selectEl.value = String(selectedId);
    }
  }

  function setEditModeByRole(role) {
    const isSuperAdmin = (role || "").toLowerCase() === "super_admin";

    const namaEl = document.getElementById("edit_nama_lengkap");
    const usernameEl = document.getElementById("edit_username");
    const emailEl = document.getElementById("edit_email");
    const passwordEl = document.getElementById("edit_kata_sandi");
    const instansiEl = document.getElementById("edit_id_instansi");
    const roleEl = document.getElementById("edit_role");
    const statusEl = document.getElementById("edit_status");

    if (isSuperAdmin) {
      namaEl.disabled = true;
      usernameEl.disabled = true;
      emailEl.disabled = true;

      instansiEl.disabled = true;
      statusEl.disabled = true;
      roleEl.disabled = true;

      passwordEl.disabled = false;
      passwordEl.readOnly = false;

      namaEl.classList.add("bg-light");
      usernameEl.classList.add("bg-light");
      emailEl.classList.add("bg-light");
      instansiEl.classList.add("bg-light");
      statusEl.classList.add("bg-light");
      roleEl.classList.add("bg-light");
    } else {
      namaEl.disabled = false;
      usernameEl.disabled = false;
      emailEl.disabled = false;

      instansiEl.disabled = false;
      statusEl.disabled = false;
      roleEl.disabled = true;

      passwordEl.disabled = false;
      passwordEl.readOnly = false;

      roleEl.value = "admin_instansi";

      namaEl.classList.remove("bg-light");
      usernameEl.classList.remove("bg-light");
      emailEl.classList.remove("bg-light");
      instansiEl.classList.remove("bg-light");
      statusEl.classList.remove("bg-light");
      roleEl.classList.add("bg-light");
    }
  }

  async function loadAdmins(showLoading = true){
    if (showLoading) {
      setTableLoading('Memuat data admin...');
    }

    try {
      const res = await fetch(API_ADMINS, { credentials:"same-origin", headers: { "Accept":"application/json" } });
      const json = await res.json().catch(()=> ({}));
      ADMINS_CACHE = Array.isArray(json.data) ? json.data : (json?.data?.data ?? []);
      applyAdminFilter();
    } catch (err) {
      console.error(err);
      const tbody = document.getElementById("penggunaTableBody");
      if (tbody) {
        tbody.innerHTML = `
          <tr>
            <td colspan="5" class="text-center py-4 text-danger">
              Gagal memuat data pengguna.
            </td>
          </tr>
        `;
      }
      document.getElementById("totalAdmin").innerText = 0;
      document.getElementById("aktifAdmin").innerText = 0;
      document.getElementById("nonaktifAdmin").innerText = 0;
    }
  }

  function renderAdminsTable(data){
    const tbody = document.getElementById("penggunaTableBody");

    if (!Array.isArray(data) || data.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="5" class="text-center py-4 text-muted">
            Tidak ada data pengguna.
          </td>
        </tr>
      `;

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

      const id = a.id_pengguna ?? a.id;
      const role = (a.role || "").toLowerCase();
      const isSuperAdmin = role === "super_admin";

      const dropdownMenuHtml = isSuperAdmin
        ? `
          <ul class="dropdown-menu dropdown-menu-end shadow-sm sa-dropdown-menu">
            <li>
              <button class="dropdown-item btn-edit"
                data-id="${id}"
                data-nama="${encodeHTML(nama)}"
                data-username="${encodeHTML(username)}"
                data-email="${encodeHTML(email)}"
                data-instansi="${a.id_instansi ?? ''}"
                data-role="${encodeHTML(a.role ?? 'super_admin')}"
                data-status="${encodeHTML(status)}">
                <i class="bi bi-pencil-square me-2"></i> Edit
              </button>
            </li>
          </ul>
        `
        : `
          <ul class="dropdown-menu dropdown-menu-end shadow-sm sa-dropdown-menu">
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
          <td>
            <span class="sa-row-number">${idx+1}</span>
          </td>

          <td>
            <div class="sa-pengguna-usercell">
              <div class="sa-pengguna-avatar">${avatar}</div>
              <div>
                <div class="sa-pengguna-name">${encodeHTML(nama)}</div>
                <div class="sa-pengguna-meta">${encodeHTML(username)} • ${encodeHTML(email)}</div>
              </div>
            </div>
          </td>

          <td>
            <div class="sa-pengguna-instansi">${encodeHTML(instansi)}</div>
          </td>

          <td>
            ${status === "aktif"
              ? `<span class="sa-status-chip active"><span class="dot dot-success"></span>Aktif</span>`
              : `<span class="sa-status-chip inactive"><span class="dot dot-warning"></span>Nonaktif</span>`
            }
          </td>

          <td class="text-end">
            <div class="dropdown">
              <button class="btn sa-action-btn" data-bs-toggle="dropdown">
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

  function attachEvents(){
    document.querySelectorAll(".btn-edit").forEach(btn => {
      btn.onclick = async () => {
        const role = (btn.dataset.role || "").toLowerCase();
        const currentUserId = btn.dataset.id || null;
        const currentInstansiId = btn.dataset.instansi || null;

        setButtonLoading(btn, true, 'Memuat...');

        try {
          document.getElementById("edit_id_pengguna").value = btn.dataset.id;
          document.getElementById("edit_nama_lengkap").value = btn.dataset.nama || "";
          document.getElementById("edit_username").value = btn.dataset.username || "";
          document.getElementById("edit_email").value = btn.dataset.email || "";
          document.getElementById("edit_role").value = role || "admin_instansi";
          document.getElementById("edit_status").value = (btn.dataset.status || "aktif");
          document.getElementById("edit_kata_sandi").value = "";

          await loadInstansi(document.getElementById("edit_id_instansi"));
          fillInstansiSelect(
            document.getElementById("edit_id_instansi"),
            currentInstansiId,
            currentUserId,
            currentInstansiId
          );

          setEditModeByRole(role);
          clearFormErrors(document.getElementById("formEditAdmin"));

          initialEditData = {
            nama_lengkap: document.getElementById("edit_nama_lengkap").value || "",
            username: document.getElementById("edit_username").value || "",
            email: document.getElementById("edit_email").value || "",
            id_instansi: document.getElementById("edit_id_instansi").value || "",
            role: document.getElementById("edit_role").value || "",
            status: document.getElementById("edit_status").value || "",
            kata_sandi: ""
          };

          bootstrap.Modal.getOrCreateInstance(document.getElementById("modalEditAdmin")).show();
        } finally {
          setButtonLoading(btn, false);
        }
      };
    });

    document.querySelectorAll(".btn-toggle").forEach(btn => {
      btn.onclick = () => {
        toggleTargetId = btn.dataset.id;
        document.getElementById("toggle_name").textContent = btn.dataset.name || "Admin";
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalToggleStatus")).show();
      };
    });

    document.querySelectorAll(".btn-hapus").forEach(btn => {
      btn.onclick = () => {
        deleteTargetId = btn.dataset.id;
        document.getElementById("hapus_name").textContent = btn.dataset.name || "Admin";
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalHapusAdmin")).show();
      };
    });
  }

  const formCari = document.getElementById("formCariPengguna");
  if(formCari) formCari.addEventListener("submit", (e)=> e.preventDefault());

  const searchInput = document.getElementById("searchPengguna");
  if(searchInput) searchInput.addEventListener("input", applyAdminFilter);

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

  document.getElementById("modalTambahAdmin").addEventListener("shown.bs.modal", async ()=>{
    const selectTambah = document.getElementById("tambah_id_instansi");
    setSelectLoading(selectTambah, 'Memuat instansi...');
    await loadInstansi(selectTambah);
    await loadAdmins(false);
    fillInstansiSelect(selectTambah);
  });

  document.getElementById("modalTambahAdmin").addEventListener("hidden.bs.modal", ()=>{
    resetTambahAdminForm();
  });

  document.getElementById("modalEditAdmin").addEventListener("hidden.bs.modal", ()=>{
    resetEditAdminForm();
  });

  document.getElementById("formTambahAdmin")?.querySelectorAll('input, select, textarea').forEach(el => {
    el.addEventListener('input', () => clearFieldError(document.getElementById("formTambahAdmin"), el.name));
    el.addEventListener('change', () => {
      clearFieldError(document.getElementById("formTambahAdmin"), el.name);

      if (el.name === 'id_instansi') {
        validateInstansiLimit(document.getElementById("formTambahAdmin"), 'id_instansi', el.value);
      }
    });
  });

  document.getElementById("formEditAdmin")?.querySelectorAll('input, select, textarea').forEach(el => {
    el.addEventListener('input', () => clearFieldError(document.getElementById("formEditAdmin"), el.name));
    el.addEventListener('change', () => {
      clearFieldError(document.getElementById("formEditAdmin"), el.name);

      if (el.name === 'id_instansi') {
        validateInstansiLimit(
          document.getElementById("formEditAdmin"),
          'id_instansi',
          el.value,
          document.getElementById("edit_id_pengguna")?.value || null,
          initialEditData?.id_instansi || null
        );
      }
    });
  });

  document.getElementById("formTambahAdmin").addEventListener("submit", async function(e){
    e.preventDefault();

    const form = this;
    const modalTambahEl = document.getElementById("modalTambahAdmin");
    const modalTambah = bootstrap.Modal.getOrCreateInstance(modalTambahEl);
    const submitBtn = document.getElementById("btnSubmitTambahAdmin");

    if (!validateTambahAdminForm(form)) {
      return;
    }

    setButtonLoading(submitBtn, true, 'Menyimpan...');

    try{
      const fd = new FormData(form);

      const res = await fetch(API_ADMINS, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "X-CSRF-TOKEN": getCsrfToken(),
          "Accept": "application/json"
        },
        body: fd
      });

      const json = await res.json().catch(()=> ({}));

      if(!res.ok) {
        if (res.status === 422 && json?.errors) {
          Object.entries(json.errors).forEach(([field, messages]) => {
            setFieldError(form, field, Array.isArray(messages) ? messages[0] : messages);
          });
          return;
        }
        throw new Error(json.message || `Gagal menambahkan admin. (${res.status})`);
      }

      form.reset();
      clearFormErrors(form);

      modalTambahEl.addEventListener("hidden.bs.modal", async function handleHidden() {
        modalTambahEl.removeEventListener("hidden.bs.modal", handleHidden);

        await loadAdmins(true);
        showNotif("success", "Berhasil Ditambahkan", "Admin berhasil ditambahkan.");
      });

      modalTambah.hide();

    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    } finally {
      setButtonLoading(submitBtn, false);
    }
  });

  document.getElementById("formEditAdmin").addEventListener("submit", async function(e){
    e.preventDefault();

    const form = this;
    const id = document.getElementById("edit_id_pengguna").value;
    const role = (document.getElementById("edit_role").value || "").toLowerCase();
    const isSuperAdmin = role === "super_admin";
    const submitBtn = document.getElementById("btnSubmitEditAdmin");

    if (!validateEditAdminForm(form)) {
      return;
    }

    const currentData = {
      nama_lengkap: document.getElementById("edit_nama_lengkap").value || "",
      username: document.getElementById("edit_username").value || "",
      email: document.getElementById("edit_email").value || "",
      id_instansi: document.getElementById("edit_id_instansi").value || "",
      role: document.getElementById("edit_role").value || "",
      status: document.getElementById("edit_status").value || "",
      kata_sandi: document.getElementById("edit_kata_sandi").value || ""
    };

    const tidakAdaPerubahan =
      initialEditData &&
      currentData.nama_lengkap === initialEditData.nama_lengkap &&
      currentData.username === initialEditData.username &&
      currentData.email === initialEditData.email &&
      currentData.id_instansi === initialEditData.id_instansi &&
      currentData.role === initialEditData.role &&
      currentData.status === initialEditData.status &&
      !currentData.kata_sandi;

    if (tidakAdaPerubahan) {
      showTopAlert("Tidak ada data yang diubah.", "warning");
      return;
    }

    if (
      !validateInstansiLimit(
        form,
        'id_instansi',
        currentData.id_instansi,
        id,
        initialEditData?.id_instansi || null
      )
    ) {
      return;
    }

    setButtonLoading(submitBtn, true, 'Menyimpan...');

    try{
      const fd = new FormData();

      fd.append("nama_lengkap", currentData.nama_lengkap);
      fd.append("username", currentData.username);
      fd.append("email", currentData.email);
      fd.append("kata_sandi", currentData.kata_sandi);
      fd.append("role", currentData.role);
      fd.append("status", currentData.status);
      fd.append("id_instansi", currentData.id_instansi);
      fd.append("_method", "PUT");

      const res = await fetch(`${API_ADMINS}/${id}`, {
        method:"POST",
        headers: { "X-CSRF-TOKEN": getCsrfToken(), "Accept":"application/json" },
        body: fd
      });

      const json = await res.json().catch(()=> ({}));

      if(!res.ok) {
        if (res.status === 422 && json?.errors) {
          Object.entries(json.errors).forEach(([field, messages]) => {
            setFieldError(form, field, Array.isArray(messages) ? messages[0] : messages);
          });
          return;
        }
        throw new Error(json.message || `Gagal menyimpan perubahan. (${res.status})`);
      }

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalEditAdmin")).hide();

      const forceRelogin = json?.data?.force_relogin === true;
      const redirectTo = json?.data?.redirect_to || "{{ route('login') }}";

      if (forceRelogin) {
        showNotif(
          "success",
          "Password Berhasil Diubah",
          "Password Super Admin berhasil diperbarui. Silakan login kembali."
        );

        modalNotifEl.addEventListener("hidden.bs.modal", function handleRelogin() {
          modalNotifEl.removeEventListener("hidden.bs.modal", handleRelogin);
          window.location.href = redirectTo;
        });

        return;
      }

      await loadAdmins(true);
      showNotif(
        "success",
        "Berhasil Diperbarui",
        isSuperAdmin
          ? "Password Super Admin berhasil diperbarui."
          : "Data admin berhasil diperbarui."
      );
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    } finally {
      setButtonLoading(submitBtn, false);
    }
  });

  document.getElementById("btnConfirmToggleStatus").addEventListener("click", async ()=>{
    if(!toggleTargetId) return;

    const btn = document.getElementById("btnConfirmToggleStatus");
    setButtonLoading(btn, true, 'Mengubah...');

    try{
      const res = await fetch(`${API_ADMINS}/${toggleTargetId}/toggle-status`, {
        method:"PATCH",
        headers: { "X-CSRF-TOKEN": getCsrfToken(), "Accept":"application/json" }
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal mengubah status. (${res.status})`);

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalToggleStatus")).hide();

      await loadAdmins(true);
      showNotif("success", "Berhasil", "Status admin berhasil diubah.");
      toggleTargetId = null;
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    } finally {
      setButtonLoading(btn, false);
    }
  });

  document.getElementById("btnConfirmHapusAdmin").addEventListener("click", async ()=>{
    if(!deleteTargetId) return;

    const btn = document.getElementById("btnConfirmHapusAdmin");
    setButtonLoading(btn, true, 'Menghapus...');

    try{
      const fd = new FormData();
      fd.append("_method", "DELETE");

      const res = await fetch(`${API_ADMINS}/${deleteTargetId}`, {
        method:"POST",
        headers: { "X-CSRF-TOKEN": getCsrfToken(), "Accept":"application/json" },
        body: fd
      });

      const json = await res.json().catch(()=> ({}));
      if(!res.ok) throw new Error(json.message || `Gagal menghapus admin. (${res.status})`);

      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalHapusAdmin")).hide();

      await loadAdmins(true);
      showNotif("success", "Berhasil Dihapus", "Admin berhasil dihapus.");
      deleteTargetId = null;
    }catch(err){
      console.error(err);
      showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    } finally {
      setButtonLoading(btn, false);
    }
  });

  loadAdmins(true);

});
</script>
@endsection