@extends('layouts.super-admin')

@section('title', 'Data Instansi dan Layanan')
@section('page-title', 'Data Instansi dan Layanan')

@push('styles')
<style>
    .sa-input-error {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.12) !important;
    }

    .sa-field-error {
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
    function initials($text) {
        $words = preg_split('/\s+/', trim($text));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach ($take as $w) { $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini);
    }
@endphp

<div class="sa-instansi-page">

    {{-- HERO / HEADER --}}
    <div class="sa-instansi-hero mb-3">
        <div class="sa-instansi-hero__content">
            <div>
                <div class="sa-instansi-hero__badge">
                    <i class="bi bi-buildings me-2"></i>
                    Manajemen Data Instansi
                </div>
                <h3 class="sa-instansi-hero__title mb-2">Data Instansi & Layanan</h3>
            </div>

            <div class="sa-instansi-hero__action">
                <button class="btn sa-btn-primary-color"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahInstansi">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Instansi
                </button>
            </div>
        </div>
    </div>

    {{-- PANEL UTAMA --}}
    <div class="sa-instansi-panel">
        <div class="sa-instansi-panel__top">
            <div class="sa-instansi-stat-list">
                <div class="sa-instansi-stat">
                    <div class="sa-instansi-stat__icon bg-info-subtle text-primary">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <div class="sa-instansi-stat__label">Total Instansi</div>
                        <div class="sa-instansi-stat__value" id="totalInstansi">0</div>
                    </div>
                </div>

                <div class="sa-instansi-stat">
                    <div class="sa-instansi-stat__icon bg-success-subtle text-success">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <div class="sa-instansi-stat__label">Instansi Aktif</div>
                        <div class="sa-instansi-stat__value" id="aktifInstansi">0</div>
                    </div>
                </div>
            </div>

            <div class="sa-instansi-toolbar">
                <form class="sa-instansi-search" role="search" aria-label="Cari instansi" id="formCariInstansi">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text sa-instansi-search__icon">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               id="searchInstansi"
                               class="form-control sa-instansi-search__input"
                               placeholder="Cari nama instansi atau singkatan..."
                               aria-label="Cari instansi">
                    </div>
                </form>
            </div>
        </div>

        <div class="sa-instansi-table-wrap">
            <div class="table-responsive">
                <table class="table sa-instansi-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 72px;">No</th>
                            <th>Nama Instansi</th>
                            <th style="width: 160px;">Jumlah Layanan</th>
                            <th style="width: 150px;">Status</th>
                            <th style="width: 150px;">Total Survei</th>
                            <th style="width: 92px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="instansiTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Tambah Instansi --}}
<div class="modal fade" id="modalTambahInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-instansi-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker">Form Data Baru</div>
                    <h5 class="modal-title fw-bold mb-0">Tambah Instansi</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formTambahInstansi" novalidate>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Instansi</label>
                            <input
                                type="text"
                                name="nama_instansi"
                                class="form-control sa-input-modern"
                                placeholder="Masukkan nama instansi"
                            >
                            <div class="sa-field-error" data-error-for="nama_instansi"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Singkatan</label>
                            <input
                                type="text"
                                name="singkatan"
                                class="form-control sa-input-modern"
                                placeholder="Contoh: Disdukcapil"
                            >
                            <div class="sa-field-error" data-error-for="singkatan"></div>
                        </div>

                       <div class="col-12">
                        <label class="form-label fw-semibold">Daftar Layanan</label>
                        <textarea
                            name="layanan"
                            class="form-control sa-input-modern"
                            rows="4"
                            placeholder="Satu layanan per baris"
                        ></textarea>
                        <div class="sa-field-error" data-error-for="layanan"></div>
                        <div class="form-text">Contoh: Pelayanan A, lalu Enter, lalu Pelayanan B</div>
                    </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formTambahInstansi" class="btn sa-btn-primary-color" id="btnSubmitTambahInstansi">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Edit Instansi --}}
<div class="modal fade" id="modalEditInstansi" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-instansi-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker">Pembaruan Data</div>
                    <h5 class="modal-title fw-bold mb-0">Edit Instansi</h5>
                </div>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formEditInstansi" novalidate>
                    <input type="hidden" name="id_instansi" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Instansi</label>
                            <input
                                name="nama_instansi"
                                id="edit_nama"
                                class="form-control sa-input-modern"
                            >
                            <div class="sa-field-error" data-error-for="nama_instansi"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Singkatan</label>
                            <input
                                name="singkatan"
                                id="edit_singkatan"
                                class="form-control sa-input-modern"
                            >
                            <div class="sa-field-error" data-error-for="singkatan"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="edit_status" class="form-select sa-input-modern">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                            <div class="sa-field-error" data-error-for="status"></div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formEditInstansi" class="btn sa-btn-primary-color" id="btnSubmitEditInstansi">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Kelola Layanan --}}
<div class="modal fade" id="modalKelolaLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-instansi-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker">Manajemen Layanan</div>
                    <h5 class="modal-title fw-bold mb-0">Kelola Layanan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <div id="layananList" class="vstack gap-2"></div>

                <div class="mt-4">
                    <label class="form-label fw-semibold">Tambah Layanan Baru</label>
                    <div class="d-flex gap-2 flex-column flex-sm-row">
                        <input id="inputLayananBaru" class="form-control sa-input-modern">
                        <button id="btnTambahLayanan" type="button" class="btn sa-btn-primary-color">
                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah
                        </button>
                    </div>
                    <div class="sa-field-error" id="layananBaruError"></div>
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Hapus --}}
<div class="modal fade" id="modalHapusInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-instansi-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker text-danger">Konfirmasi</div>
                    <h5 class="modal-title fw-bold mb-0">Hapus Instansi</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-4 mb-0">
                    Anda yakin ingin menghapus instansi ini? Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn sa-btn-danger-color" id="btnConfirmHapusInstansi">
                    <i class="bi bi-trash3 me-1"></i>
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Hapus Layanan --}}
<div class="modal fade" id="modalHapusLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-instansi-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker text-danger">Konfirmasi</div>
                    <h5 class="modal-title fw-bold mb-0">Hapus Layanan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-4 mb-0">
                    <span id="hapusLayananMessage">
                        Anda yakin ingin menghapus layanan ini? Tindakan ini tidak dapat dibatalkan.
                    </span>
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn sa-btn-danger-color" id="btnConfirmHapusLayanan">
                    <i class="bi bi-trash3 me-1"></i>
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Notifikasi --}}
<div class="modal fade sa-notif-modal" id="modalNotif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3 text-center">
            <div class="modal-body px-3 py-4 px-md-4">
                <div id="notifIcon" class="sa-notif-modal__icon">
                    <i id="notifIconInner" class="bi"></i>
                </div>

                <div class="sa-notif-modal__title" id="notifTitle">Berhasil</div>
                <div class="sa-notif-modal__text" id="notifMessage">Data berhasil diproses.</div>

                <button type="button" class="btn sa-notif-modal__btn" data-bs-dismiss="modal">
                    Tutup
                </button>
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

const API = "/api/super-admin/instansi";
let currentInstansi = null;
let INSTANSI_CACHE = [];
let deleteLayananId = null;
let currentLayananNames = [];

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function normalizeLayananName(value) {
    return String(value || '')
        .trim()
        .replace(/\s+/g, ' ')
        .toLowerCase();
}

function getUniqueNonEmptyLayanan(lines) {
    return lines
        .map(line => String(line || '').trim().replace(/\s+/g, ' '))
        .filter(line => line !== '');
}

function findDuplicateLayanan(lines) {
    const seen = new Set();

    for (const line of lines) {
        const normalized = normalizeLayananName(line);
        if (!normalized) continue;

        if (seen.has(normalized)) {
            return line;
        }

        seen.add(normalized);
    }

    return null;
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

function setTableLoading(message = 'Memuat data...') {
    const tbody = document.getElementById("instansiTableBody");
    if (!tbody) return;

    tbody.innerHTML = `
        <tr>
            <td colspan="6" class="text-center text-muted py-4">
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                ${message}
            </td>
        </tr>
    `;
}

/* ======================================================
   NOTIF MODAL + POPUP ATAS
====================================================== */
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

/* ======================================================
   VALIDASI INLINE FORM
====================================================== */
function setFieldError(form, fieldName, message) {
    const field = form.querySelector(`[name="${fieldName}"]`);
    const errorEl = form.querySelector(`[data-error-for="${fieldName}"]`);

    if (field) {
        field.classList.add('sa-input-error');
    }

    if (errorEl) {
        errorEl.textContent = message || '';
    }
}

function clearFieldError(form, fieldName) {
    const field = form.querySelector(`[name="${fieldName}"]`);
    const errorEl = form.querySelector(`[data-error-for="${fieldName}"]`);

    if (field) {
        field.classList.remove('sa-input-error');
    }

    if (errorEl) {
        errorEl.textContent = '';
    }
}

function clearFormErrors(form) {
    form.querySelectorAll('.sa-input-error').forEach(el => {
        el.classList.remove('sa-input-error');
    });

    form.querySelectorAll('.sa-field-error').forEach(el => {
        el.textContent = '';
    });
}

function resetTambahInstansiForm() {
    const form = document.getElementById("formTambahInstansi");
    if (!form) return;

    form.reset();
    clearFormErrors(form);
}

function resetEditInstansiForm() {
    const form = document.getElementById("formEditInstansi");
    if (!form) return;

    form.reset();
    clearFormErrors(form);
}

function resetKelolaLayananForm() {
    if (inputLayananBaru) {
        inputLayananBaru.value = '';
        inputLayananBaru.classList.remove('sa-input-error');
    }

    if (layananBaruError) {
        layananBaruError.textContent = '';
    }

    currentLayananNames = [];
}

function validateTambahInstansiForm(form) {
    clearFormErrors(form);

    const namaInstansi = form.querySelector('[name="nama_instansi"]')?.value?.trim() || '';
    const singkatan = form.querySelector('[name="singkatan"]')?.value?.trim() || '';
    const layananRaw = form.querySelector('[name="layanan"]')?.value || '';
    const layananRows = getUniqueNonEmptyLayanan(layananRaw.split(/\r\n|\r|\n/));

    let isValid = true;

    if (!namaInstansi) {
        setFieldError(form, 'nama_instansi', 'Nama instansi wajib diisi.');
        isValid = false;
    }

    if (!singkatan) {
        setFieldError(form, 'singkatan', 'Singkatan wajib diisi.');
        isValid = false;
    }

    if (layananRows.length === 0) {
        setFieldError(form, 'layanan', 'Daftar layanan wajib diisi.');
        isValid = false;
    }

    const duplicateLayanan = findDuplicateLayanan(layananRows);
    if (duplicateLayanan) {
        setFieldError(form, 'layanan', `Nama layanan tidak boleh sama. Duplikat: "${duplicateLayanan}".`);
        isValid = false;
    }

    return isValid;
}

function validateEditInstansiForm(form) {
    clearFormErrors(form);

    const namaInstansi = form.querySelector('[name="nama_instansi"]')?.value?.trim() || '';
    const singkatan = form.querySelector('[name="singkatan"]')?.value?.trim() || '';
    let isValid = true;

    if (!namaInstansi) {
        setFieldError(form, 'nama_instansi', 'Nama instansi wajib diisi.');
        isValid = false;
    }

    if (!singkatan) {
        setFieldError(form, 'singkatan', 'Singkatan wajib diisi.');
        isValid = false;
    }

    return isValid;
}

/* ======================================================
   DROPDOWN
====================================================== */
function reinitDropdowns(){
    document.querySelectorAll('#instansiTableBody [data-bs-toggle="dropdown"]').forEach(btn=>{
        bootstrap.Dropdown.getOrCreateInstance(btn, {
            boundary: 'viewport',
            popperConfig: {
                strategy: 'fixed'
            }
        });
    });
}

/* ======================================================
   EVENTS
====================================================== */
function attachEvents(){
    document.querySelectorAll(".btn-edit")
        .forEach(b => b.onclick = () => openEdit(b.dataset.id, b));

    document.querySelectorAll(".btn-kelola")
        .forEach(b => b.onclick = () => openLayanan(b.dataset.id, b));

    document.querySelectorAll(".btn-hapus")
        .forEach(b => b.onclick = () => openHapusModal(b.dataset.id));
}

/* ======================================================
   RENDER TABLE
====================================================== */
function renderInstansiTable(data){
    const tbody = document.getElementById("instansiTableBody");
    tbody.innerHTML = "";

    let total = 0;
    let aktif = 0;

    if (!Array.isArray(data) || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    Tidak ada data instansi.
                </td>
            </tr>
        `;
        document.getElementById("totalInstansi").innerText = 0;
        document.getElementById("aktifInstansi").innerText = 0;
        return;
    }

    data.forEach((item,i)=>{
        total++;
        if(item.status === "aktif") aktif++;

        const statusClass = item.status === 'aktif'
            ? 'sa-status-chip active'
            : 'sa-status-chip inactive';

        const avatar = (item.singkatan && item.singkatan.trim() !== '')
            ? item.singkatan.substring(0, 2).toUpperCase()
            : item.nama_instansi.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();

        tbody.innerHTML += `
        <tr>
            <td>
                <span class="sa-row-number">${i+1}</span>
            </td>

            <td>
                <div class="sa-instansi-cell">
                    <div class="sa-instansi-avatar">${avatar}</div>
                    <div>
                        <div class="sa-instansi-cell__name">${item.nama_instansi}</div>
                        <div class="sa-instansi-cell__sub">${item.singkatan ?? '-'}</div>
                    </div>
                </div>
            </td>

            <td>
                <span class="sa-count-pill">${item.total_layanan ?? 0} layanan</span>
            </td>

            <td>
                <span class="${statusClass}">
                    ${item.status}
                </span>
            </td>

            <td>
                <span class="sa-count-plain">${item.total_survei ?? 0}</span>
            </td>

            <td class="text-end">
                <div class="dropdown">
                    <button class="btn sa-action-btn"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm sa-dropdown-menu">
                        <li>
                            <button class="dropdown-item btn-kelola" data-id="${item.id_instansi}">
                                <i class="bi bi-collection me-2"></i>
                                Kelola Layanan
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item btn-edit" data-id="${item.id_instansi}">
                                <i class="bi bi-pencil-square me-2"></i>
                                Edit Instansi
                            </button>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <button class="dropdown-item text-danger btn-hapus" data-id="${item.id_instansi}">
                                <i class="bi bi-trash3 me-2"></i>
                                Hapus
                            </button>
                        </li>
                    </ul>
                </div>
            </td>
        </tr>`;
    });

    document.getElementById("totalInstansi").innerText = total;
    document.getElementById("aktifInstansi").innerText = aktif;

    attachEvents();
    reinitDropdowns();
}

/* ======================================================
   FILTER
====================================================== */
function applyInstansiFilter(){
    const input = document.getElementById("searchInstansi");
    const keyword = (input?.value || "").trim().toLowerCase();

    if(!keyword){
        renderInstansiTable(INSTANSI_CACHE);
        return;
    }

    const filtered = INSTANSI_CACHE.filter(item => {
        const nama = (item.nama_instansi || "").toLowerCase();
        const singkatan = (item.singkatan || "").toLowerCase();
        return nama.includes(keyword) || singkatan.includes(keyword);
    });

    renderInstansiTable(filtered);
}

/* ======================================================
   LOAD DATA
====================================================== */
async function loadInstansi(showLoading = true) {
    if (showLoading) {
        setTableLoading('Memuat data...');
    }

    try {
        const res = await fetch(API, { credentials:"same-origin" });
        const json = await res.json();

        INSTANSI_CACHE = Array.isArray(json.data) ? json.data : [];
        applyInstansiFilter();
    } catch (err) {
        console.error(err);
        const tbody = document.getElementById("instansiTableBody");
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger py-4">
                        Gagal memuat data instansi.
                    </td>
                </tr>
            `;
        }
        document.getElementById("totalInstansi").innerText = 0;
        document.getElementById("aktifInstansi").innerText = 0;
    }
}

/* ======================================================
   SEARCH
====================================================== */
const formCari = document.getElementById("formCariInstansi");
if(formCari){
    formCari.addEventListener("submit", (e)=> e.preventDefault());
}

const searchInput = document.getElementById("searchInstansi");
if(searchInput){
    searchInput.addEventListener("input", applyInstansiFilter);
}

/* ======================================================
   AUTO CLEAR ERROR
====================================================== */
const formTambahInstansi = document.getElementById("formTambahInstansi");
const formEditInstansi = document.getElementById("formEditInstansi");
const inputLayananBaru = document.getElementById("inputLayananBaru");
const layananBaruError = document.getElementById("layananBaruError");
const btnTambahLayanan = document.getElementById("btnTambahLayanan");

formTambahInstansi?.querySelectorAll('input, textarea, select').forEach(el => {
    el.addEventListener('input', () => {
        clearFieldError(formTambahInstansi, el.name);
    });

    el.addEventListener('change', () => {
        clearFieldError(formTambahInstansi, el.name);
    });
});

formEditInstansi?.querySelectorAll('input, textarea, select').forEach(el => {
    el.addEventListener('input', () => {
        clearFieldError(formEditInstansi, el.name);
    });

    el.addEventListener('change', () => {
        clearFieldError(formEditInstansi, el.name);
    });
});

inputLayananBaru?.addEventListener('input', () => {
    inputLayananBaru.classList.remove('sa-input-error');
    if (layananBaruError) {
        layananBaruError.textContent = '';
    }
});

/* ======================================================
   RESET SAAT MODAL DITUTUP / BATAL
====================================================== */
const modalTambahInstansiEl = document.getElementById("modalTambahInstansi");
const modalEditInstansiEl = document.getElementById("modalEditInstansi");
const modalKelolaLayananEl = document.getElementById("modalKelolaLayanan");

modalTambahInstansiEl?.addEventListener('hidden.bs.modal', () => {
    resetTambahInstansiForm();
});

modalEditInstansiEl?.addEventListener('hidden.bs.modal', () => {
    resetEditInstansiForm();
});

modalKelolaLayananEl?.addEventListener('hidden.bs.modal', () => {
    resetKelolaLayananForm();
});

/* ======================================================
   TAMBAH INSTANSI
====================================================== */
document.getElementById("formTambahInstansi")
.addEventListener("submit", async function(e){
    e.preventDefault();

    if (!validateTambahInstansiForm(this)) {
        return;
    }

    const submitBtn = document.getElementById("btnSubmitTambahInstansi");
    setButtonLoading(submitBtn, true, 'Menyimpan...');

    try {
        const res = await fetch(API,{
            method:"POST",
            credentials:"same-origin",
            body:new FormData(this),
            headers:{ "X-CSRF-TOKEN": getCsrfToken() }
        });

        if(!res.ok) {
            const json = await res.json().catch(() => null);
            throw new Error(json?.message || "Gagal menyimpan instansi.");
        }

        this.reset();
        clearFormErrors(this);

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalTambahInstansi")
        ).hide();

        await loadInstansi();
        showNotif("success", "Berhasil Disimpan", "Instansi berhasil ditambahkan.");
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan saat menyimpan.");
    } finally {
        setButtonLoading(submitBtn, false);
    }
});

/* ======================================================
   EDIT INSTANSI
====================================================== */
function openEdit(id, triggerBtn = null){
    const row = INSTANSI_CACHE.find(x => x.id_instansi == id);
    if(!row) return;

    if (triggerBtn) {
        setButtonLoading(triggerBtn, true, 'Memuat...');
    }

    try {
        edit_id.value = id;
        edit_nama.value = row.nama_instansi;
        edit_singkatan.value = row.singkatan ?? "";
        edit_status.value = row.status;

        clearFormErrors(document.getElementById("formEditInstansi"));

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalEditInstansi")
        ).show();
    } finally {
        if (triggerBtn) {
            setButtonLoading(triggerBtn, false);
        }
    }
}

document.getElementById("formEditInstansi")
.addEventListener("submit", async function(e){
    e.preventDefault();

    if (!validateEditInstansiForm(this)) {
        return;
    }

    const id = edit_id.value;
    const fd = new FormData(this);
    const submitBtn = document.getElementById("btnSubmitEditInstansi");

    const row = INSTANSI_CACHE.find(x => x.id_instansi == id);
    const namaBaru = String(fd.get('nama_instansi') || '').trim();
    const singkatanBaru = String(fd.get('singkatan') || '').trim();
    const statusBaru = String(fd.get('status') || '').trim();

    if (row) {
        const namaLama = String(row.nama_instansi || '').trim();
        const singkatanLama = String(row.singkatan || '').trim();
        const statusLama = String(row.status || '').trim();

        const tidakAdaPerubahan =
            namaBaru === namaLama &&
            singkatanBaru === singkatanLama &&
            statusBaru === statusLama;

        if (tidakAdaPerubahan) {
            showTopAlert('Tidak ada data yang diubah.', 'warning');
            return;
        }
    }

    fd.append("_method","PUT");
    setButtonLoading(submitBtn, true, 'Menyimpan...');

    try {
        const res = await fetch(`${API}/${id}`,{
            method:"POST",
            credentials:"same-origin",
            body: fd,
            headers:{ "X-CSRF-TOKEN": getCsrfToken() }
        });

        if(!res.ok) throw new Error("Gagal memperbarui instansi.");

        clearFormErrors(this);

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalEditInstansi")
        ).hide();

        await loadInstansi();
        showNotif("success", "Berhasil Diperbarui", "Data instansi berhasil diperbarui.");
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan saat update.");
    } finally {
        setButtonLoading(submitBtn, false);
    }
});

/* ======================================================
   DELETE
====================================================== */
let deleteTargetId = null;

function openHapusModal(id){
    deleteTargetId = id;
    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalHapusInstansi")
    ).show();
}

document.getElementById("btnConfirmHapusInstansi").addEventListener("click", async () => {
    if(!deleteTargetId) return;

    const btn = document.getElementById("btnConfirmHapusInstansi");
    setButtonLoading(btn, true, 'Menghapus...');

    try {
        const res = await fetch(`${API}/${deleteTargetId}`,{
            method:"DELETE",
            credentials:"same-origin",
            headers:{ "X-CSRF-TOKEN": getCsrfToken() }
        });

        if(!res.ok) throw new Error("Gagal menghapus instansi.");

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalHapusInstansi")
        ).hide();

        await loadInstansi();
        showNotif("success", "Berhasil Dihapus", "Instansi berhasil dihapus.");
        deleteTargetId = null;
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan saat hapus.");
    } finally {
        setButtonLoading(btn, false);
    }
});

/* ======================================================
   HAPUS LAYANAN - KONFIRMASI
====================================================== */
function openHapusLayananModal(id, namaLayanan = ''){
    deleteLayananId = id;

    const msg = document.getElementById("hapusLayananMessage");
    msg.textContent = namaLayanan
        ? `Anda yakin ingin menghapus layanan "${namaLayanan}"? Tindakan ini tidak dapat dibatalkan.`
        : "Anda yakin ingin menghapus layanan ini? Tindakan ini tidak dapat dibatalkan.";

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalHapusLayanan")
    ).show();
}

document.getElementById("btnConfirmHapusLayanan").addEventListener("click", async () => {
    if(!deleteLayananId) return;

    const btn = document.getElementById("btnConfirmHapusLayanan");
    setButtonLoading(btn, true, 'Menghapus...');

    try {
        const res = await fetch(`/api/super-admin/layanan/${deleteLayananId}`,{
            method:"DELETE",
            credentials:"same-origin",
            headers:{ "X-CSRF-TOKEN": getCsrfToken() }
        });

        if(!res.ok) throw new Error("Gagal menghapus layanan.");

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalHapusLayanan")
        ).hide();

        await openLayanan(currentInstansi);
        await loadInstansi(false);
        showNotif("success", "Berhasil", "Layanan berhasil dihapus.");
        deleteLayananId = null;
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    } finally {
        setButtonLoading(btn, false);
    }
});

/* ======================================================
   KELOLA LAYANAN
====================================================== */
async function openLayanan(id, triggerBtn = null){
    currentInstansi = id;

    if (triggerBtn) {
        setButtonLoading(triggerBtn, true, 'Memuat...');
    }

    layananList.innerHTML = `
        <div class="text-center text-muted py-3">
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Memuat layanan...
        </div>
    `;

    try {
        const res = await fetch(`${API}/${id}/layanan`, { credentials:"same-origin" });
        const { data } = await res.json();

        layananList.innerHTML = "";
        currentLayananNames = [];

        data.forEach(l=>{
            currentLayananNames.push(normalizeLayananName(l.nama_layanan));

            layananList.innerHTML += `
            <div class="d-flex gap-2 align-items-center p-2 rounded-3 border bg-white">
                <input class="form-control sa-input-modern" value="${escapeHtml(l.nama_layanan)}" disabled>
                <button class="btn btn-light btn-sm sa-action-btn text-danger"
                    onclick="openHapusLayananModal(${l.id_layanan}, '${String(l.nama_layanan ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'")}')">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>`;
        });

        if (data.length === 0) {
            layananList.innerHTML = `
                <div class="text-center text-muted py-3">
                    Belum ada layanan.
                </div>
            `;
        }

        if (layananBaruError) {
            layananBaruError.textContent = '';
        }
        if (inputLayananBaru) {
            inputLayananBaru.classList.remove('sa-input-error');
            inputLayananBaru.value = '';
        }

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalKelolaLayanan")
        ).show();
    } catch (err) {
        console.error(err);
        layananList.innerHTML = `
            <div class="text-center text-danger py-3">
                Gagal memuat layanan.
            </div>
        `;
        showNotif("error", "Gagal", "Terjadi kesalahan saat memuat layanan.");
    } finally {
        if (triggerBtn) {
            setButtonLoading(triggerBtn, false);
        }
    }
}

btnTambahLayanan.onclick = async ()=>{
    const namaLayanan = inputLayananBaru.value.trim();
    const normalizedNamaLayanan = normalizeLayananName(namaLayanan);

    inputLayananBaru.classList.remove('sa-input-error');
    if (layananBaruError) {
        layananBaruError.textContent = '';
    }

    if(!namaLayanan) {
        inputLayananBaru.classList.add('sa-input-error');
        if (layananBaruError) {
            layananBaruError.textContent = 'Nama layanan wajib diisi.';
        }
        inputLayananBaru.focus();
        return;
    }

    if (currentLayananNames.includes(normalizedNamaLayanan)) {
        inputLayananBaru.classList.add('sa-input-error');
        if (layananBaruError) {
            layananBaruError.textContent = 'Nama layanan tidak boleh sama dengan layanan yang sudah ada.';
        }
        inputLayananBaru.focus();
        return;
    }

    setButtonLoading(btnTambahLayanan, true, 'Menambah...');

    try {
        const res = await fetch(`${API}/${currentInstansi}/layanan`,{
            method:"POST",
            credentials:"same-origin",
            headers:{ "X-CSRF-TOKEN": getCsrfToken() },
            body:new URLSearchParams({ nama_layanan:namaLayanan })
        });

        if(!res.ok) {
            const json = await res.json().catch(() => null);

            inputLayananBaru.classList.add('sa-input-error');
            if (layananBaruError) {
                layananBaruError.textContent = json?.message || 'Gagal menambah layanan.';
            }

            throw new Error(json?.message || "Gagal menambah layanan.");
        }

        inputLayananBaru.value="";
        if (layananBaruError) {
            layananBaruError.textContent = '';
        }
        inputLayananBaru.classList.remove('sa-input-error');

        await openLayanan(currentInstansi);

        showNotif("success", "Berhasil", "Layanan berhasil ditambahkan.");
    } catch (err) {
        console.error(err);

        if (!layananBaruError?.textContent) {
            showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
        }
    } finally {
        setButtonLoading(btnTambahLayanan, false);
    }
};

window.openHapusLayananModal = openHapusLayananModal;

window.hapusLayanan = async function(id){
    openHapusLayananModal(id);
};

loadInstansi();

});
</script>
@endsection