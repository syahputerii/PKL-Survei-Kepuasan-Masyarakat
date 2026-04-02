@extends('layouts.super-admin')

@section('title', 'Data Instansi dan Layanan')
@section('page-title', 'Data Instansi dan Layanan')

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
                <form id="formTambahInstansi">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Instansi</label>
                            <input type="text" name="nama_instansi" class="form-control sa-input-modern" placeholder="Masukkan nama instansi" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Singkatan</label>
                            <input type="text" name="singkatan" class="form-control sa-input-modern" placeholder="Contoh: Disdukcapil">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Daftar Layanan</label>
                            <textarea name="layanan" class="form-control sa-input-modern" rows="4" placeholder="Satu layanan per baris" required></textarea>
                            <div class="form-text">Contoh: Pelayanan A, lalu Enter, lalu Pelayanan B</div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formTambahInstansi" class="btn sa-btn-primary-color">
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
                <form id="formEditInstansi">
                    <input type="hidden" name="id_instansi" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Instansi</label>
                            <input name="nama_instansi" id="edit_nama" class="form-control sa-input-modern" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Singkatan</label>
                            <input name="singkatan" id="edit_singkatan" class="form-control sa-input-modern">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="edit_status" class="form-select sa-input-modern">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formEditInstansi" class="btn sa-btn-primary-color">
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
<div class="modal fade" id="modalNotif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-instansi-modal">
            <div class="modal-body text-center p-4">
                <div id="notifIcon"
                     class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width:64px;height:64px;">
                    <i id="notifIconInner" class="bi" style="font-size:28px;"></i>
                </div>

                <h5 class="fw-bold mb-2" id="notifTitle">Berhasil</h5>
                <p class="text-muted mb-3" id="notifMessage">Data berhasil diproses.</p>

                <button type="button" class="btn sa-btn-primary-color w-100" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

const API = "/api/super-admin/instansi";
let currentInstansi = null;
let INSTANSI_CACHE = [];
let deleteLayananId = null;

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

/* ======================================================
   NOTIF MODAL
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
        .forEach(b => b.onclick = () => openEdit(b.dataset.id));

    document.querySelectorAll(".btn-kelola")
        .forEach(b => b.onclick = () => openLayanan(b.dataset.id));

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
async function loadInstansi() {
    const res = await fetch(API, { credentials:"same-origin" });
    const json = await res.json();

    INSTANSI_CACHE = Array.isArray(json.data) ? json.data : [];
    applyInstansiFilter();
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
   TAMBAH INSTANSI
====================================================== */
document.getElementById("formTambahInstansi")
.addEventListener("submit", async function(e){
    e.preventDefault();

    try {
        const res = await fetch(API,{
            method:"POST",
            credentials:"same-origin",
            body:new FormData(this),
            headers:{ "X-CSRF-TOKEN": getCsrfToken() }
        });

        if(!res.ok) throw new Error("Gagal menyimpan instansi.");

        this.reset();

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalTambahInstansi")
        ).hide();

        loadInstansi();
        showNotif("success", "Berhasil Disimpan", "Instansi berhasil ditambahkan.");
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan saat menyimpan.");
    }
});

/* ======================================================
   EDIT INSTANSI
====================================================== */
function openEdit(id){
    const row = INSTANSI_CACHE.find(x => x.id_instansi == id);
    if(!row) return;

    edit_id.value = id;
    edit_nama.value = row.nama_instansi;
    edit_singkatan.value = row.singkatan ?? "";
    edit_status.value = row.status;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalEditInstansi")
    ).show();
}

document.getElementById("formEditInstansi")
.addEventListener("submit", async function(e){
    e.preventDefault();

    const id = edit_id.value;
    const fd = new FormData(this);
    fd.append("_method","PUT");

    try {
        const res = await fetch(`${API}/${id}`,{
            method:"POST",
            credentials:"same-origin",
            body: fd,
            headers:{ "X-CSRF-TOKEN": getCsrfToken() }
        });

        if(!res.ok) throw new Error("Gagal memperbarui instansi.");

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalEditInstansi")
        ).hide();

        loadInstansi();
        showNotif("success", "Berhasil Diperbarui", "Data instansi berhasil diperbarui.");
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan saat update.");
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

        loadInstansi();
        showNotif("success", "Berhasil Dihapus", "Instansi berhasil dihapus.");
        deleteTargetId = null;
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan saat hapus.");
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

        openLayanan(currentInstansi);
        loadInstansi();
        showNotif("success", "Berhasil", "Layanan berhasil dihapus.");
        deleteLayananId = null;
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
});

/* ======================================================
   KELOLA LAYANAN
====================================================== */
async function openLayanan(id){
    currentInstansi = id;

    const res = await fetch(`${API}/${id}/layanan`, { credentials:"same-origin" });
    const { data } = await res.json();

    layananList.innerHTML = "";

    data.forEach(l=>{
        layananList.innerHTML += `
        <div class="d-flex gap-2 align-items-center p-2 rounded-3 border bg-white">
            <input class="form-control sa-input-modern" value="${escapeHtml(l.nama_layanan)}" disabled>
            <button class="btn btn-light btn-sm sa-action-btn text-danger"
                onclick="openHapusLayananModal(${l.id_layanan}, '${String(l.nama_layanan ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'")}')">
                <i class="bi bi-trash3"></i>
            </button>
        </div>`;
    });

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalKelolaLayanan")
    ).show();
}

btnTambahLayanan.onclick = async ()=>{
    if(!inputLayananBaru.value) return;

    try {
        const res = await fetch(`${API}/${currentInstansi}/layanan`,{
            method:"POST",
            credentials:"same-origin",
            headers:{ "X-CSRF-TOKEN": getCsrfToken() },
            body:new URLSearchParams({ nama_layanan:inputLayananBaru.value })
        });

        if(!res.ok) throw new Error("Gagal menambah layanan.");

        inputLayananBaru.value="";
        openLayanan(currentInstansi);

        showNotif("success", "Berhasil", "Layanan berhasil ditambahkan.");
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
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