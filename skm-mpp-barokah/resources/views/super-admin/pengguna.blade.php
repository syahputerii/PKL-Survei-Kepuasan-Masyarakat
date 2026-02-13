{{-- resources/views/super-admin/pengguna.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
@php
    function initials_user($text) {
        $words = preg_split('/\s+/', trim((string)$text));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach ($take as $w) { $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini ?: 'U');
    }
@endphp

{{-- =========================
   FIX CSS (seperti instansi)
   - Card rounded bawah ikut (overflow-hidden)
   - Kolom pertama & terakhir tidak mepet (aksi tidak kepotong)
========================= --}}
<style>
.card.rounded-4.overflow-hidden{
    border-radius: 1rem !important;
}

/* Biar tombol 3 titik (kolom aksi) tidak kepotong karena mepet kanan */
.table-modern th:first-child,
.table-modern td:first-child {
  padding-left: 1.25rem !important;
}

.table-modern th:last-child,
.table-modern td:last-child {
  padding-right: 1.25rem !important;
}

/* Optional: tombol aksi biar manis */
.table-modern .btn-icon{
  border-radius: .75rem;
}
</style>

{{-- PAGE HEADER --}}
<div class="page-header mb-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="mb-0 fw-semibold text-dark">Manajemen Pengguna</h4>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary-main btn-sm btn-elev"
                    type="button"
                    data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Admin
            </button>
        </div>
    </div>
</div>

{{-- ✅ Sama seperti instansi: rounded-4 overflow-hidden --}}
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
                <form class="d-flex" role="search" aria-label="Cari pengguna" id="formCariPengguna">
                    <div class="input-group input-group-sm input-group-modern">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               id="searchPengguna"
                               class="form-control border-start-0"
                               placeholder="Cari nama, email, instansi..."
                               aria-label="Cari pengguna">
                    </div>
                </form>

                <button class="btn btn-light btn-sm btn-elev" type="button"
                        data-bs-toggle="modal" data-bs-target="#modalInfoFilter">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Pengguna</th>
                <th class="col-meta">Instansi</th>
                <th class="col-meta">Status</th>
                <th class="col-action text-end">Aksi</th>
            </tr>
            </thead>
            <tbody id="penggunaTableBody">
            </tbody>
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
                    Saat ini filter menggunakan kolom pencarian (nama/email/instansi).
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
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formTambahAdmin">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input name="name" type="text" class="form-control form-control-modern" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input name="email" type="email" class="form-control form-control-modern" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input id="tambah_password" name="password" type="password" class="form-control form-control-modern">
                                <button class="btn btn-light" type="button" id="btnToggleTambahPass">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instansi</label>
                            <select id="tambah_instansi_id" name="instansi_id" class="form-select form-control-modern" required>
                                <option value="" selected disabled>Memuat instansi...</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="is_active" class="form-select form-control-modern">
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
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
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formEditAdmin">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama</label>
                            <input id="edit_name" name="name" class="form-control form-control-modern" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input id="edit_email" name="email" type="email" class="form-control form-control-modern" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input id="edit_password" name="password" type="password" class="form-control form-control-modern" placeholder="Kosongkan jika tidak diubah">
                                <button class="btn btn-light" type="button" id="btnToggleEditPass">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instansi</label>
                            <select id="edit_instansi_id" name="instansi_id" class="form-select form-control-modern" required>
                                <option value="" disabled>Pilih instansi...</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select id="edit_is_active" name="is_active" class="form-select form-control-modern">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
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
                    Ubah status user <span class="fw-semibold" id="toggle_name">User</span>?
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-main btn-elev" id="btnConfirmToggleStatus">
                    Ya, Ubah
                </button>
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
                    Reset password untuk <span class="fw-semibold" id="reset_name">User</span> menjadi <b>admin123</b>?
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning btn-elev" id="btnConfirmResetPassword">
                    Ya, Reset
                </button>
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
                    Anda yakin ingin menghapus <span class="fw-semibold" id="hapus_name">User</span>?
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-elev" id="btnConfirmHapusAdmin">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL NOTIF (SUKSES / GAGAL) - sama seperti instansi --}}
<div class="modal fade" id="modalNotif" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">
      <div class="modal-body text-center p-4">

        <div id="notifIcon"
             class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
             style="width:64px;height:64px;">
          <i id="notifIconInner" class="bi" style="font-size:28px;"></i>
        </div>

        <h5 class="fw-bold mb-2" id="notifTitle">Berhasil</h5>
        <p class="text-muted mb-3" id="notifMessage">Data berhasil diproses.</p>

        <button type="button" class="btn btn-primary-main w-100" data-bs-dismiss="modal">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

const API_USERS = "/api/super-admin/pengguna";
const API_INSTANSI = "/api/super-admin/instansi";
const CSRF = "{{ csrf_token() }}";

let USERS_CACHE = [];      // cache list users dari API
let INSTANSI_CACHE = [];   // cache instansi
let toggleTargetId = null;
let resetTargetId = null;
let deleteTargetId = null;

/* ======================================================
   NOTIF MODAL (SUKSES / GAGAL)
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
   ✅ FIX DROPDOWN agar tidak ke-clip walau overflow-hidden
====================================================== */
function reinitDropdowns(){
  document.querySelectorAll('#penggunaTableBody [data-bs-toggle="dropdown"]').forEach(btn=>{
    bootstrap.Dropdown.getOrCreateInstance(btn, {
      boundary: 'viewport',
      popperConfig: { strategy: 'fixed' }
    });
  });
}

/* ======================================================
   LOAD INSTANSI (untuk dropdown modal)
====================================================== */
async function loadInstansi(){
    const res = await fetch(API_INSTANSI, { credentials:"same-origin" });
    const json = await res.json();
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

/* ======================================================
   LOAD USERS
====================================================== */
async function loadUsers(){
    const res = await fetch(API_USERS, { credentials:"same-origin" });
    const json = await res.json();

    // paginate API kamu -> json.data.data
    USERS_CACHE = json?.data?.data ? json.data.data : [];
    applyUserFilter();
}

/* ======================================================
   RENDER USERS TABLE
====================================================== */
function renderUsersTable(data){
    const tbody = document.getElementById("penggunaTableBody");
    tbody.innerHTML = "";

    let total = 0, aktif = 0, nonaktif = 0;

    data.forEach((u, idx) => {
        total++;
        const isActive = (u.is_active === undefined || u.is_active === null) ? 1 : parseInt(u.is_active);
        if(isActive === 1) aktif++; else nonaktif++;

        const namaInstansi = u.nama_instansi ?? "-";
        const avatar = (u.name || "User").trim().split(/\s+/).slice(0,2).map(x=>x[0]).join("").toUpperCase();

        tbody.innerHTML += `
        <tr>
            <td class="text-muted fw-semibold">${idx+1}</td>
            <td>
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-circle avatar-circle--user">${avatar || "U"}</div>
                    <div>
                        <div class="fw-semibold text-dark">${u.name ?? "-"}</div>
                        <div class="text-muted small">${u.email ?? "-"}</div>
                    </div>
                </div>
            </td>
            <td class="fw-semibold">${namaInstansi}</td>
            <td>
                ${isActive === 1
                    ? `<span class="badge-status badge-status--active"><span class="dot dot-success"></span>Aktif</span>`
                    : `<span class="badge-status badge-status--inactive"><span class="dot dot-warning"></span>Nonaktif</span>`
                }
            </td>
            <td class="text-end">
                <div class="dropdown">
                    <button class="btn btn-light btn-sm btn-icon"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <button class="dropdown-item btn-edit"
                                data-id="${u.id}"
                                data-name="${encodeHTML(u.name ?? '')}"
                                data-email="${encodeHTML(u.email ?? '')}"
                                data-instansi="${u.instansi_id ?? ''}"
                                data-active="${isActive}">
                                <i class="bi bi-pencil-square me-2"></i> Edit
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item btn-toggle"
                                data-id="${u.id}"
                                data-name="${encodeHTML(u.name ?? '')}">
                                <i class="bi bi-arrow-repeat me-2"></i>
                                ${isActive === 1 ? 'Nonaktifkan' : 'Aktifkan'}
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item btn-reset"
                                data-id="${u.id}"
                                data-name="${encodeHTML(u.name ?? '')}">
                                <i class="bi bi-key me-2"></i> Reset Password
                            </button>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <button class="dropdown-item text-danger btn-hapus"
                                data-id="${u.id}"
                                data-name="${encodeHTML(u.name ?? '')}">
                                <i class="bi bi-trash3 me-2"></i> Hapus
                            </button>
                        </li>
                    </ul>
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

function encodeHTML(str){
    return String(str).replaceAll('&','&amp;')
                      .replaceAll('<','&lt;')
                      .replaceAll('>','&gt;')
                      .replaceAll('"','&quot;')
                      .replaceAll("'","&#039;");
}

/* ======================================================
   SEARCH / FILTER (client-side, seperti instansi)
====================================================== */
function applyUserFilter(){
    const input = document.getElementById("searchPengguna");
    const keyword = (input?.value || "").trim().toLowerCase();

    if(!keyword){
        renderUsersTable(USERS_CACHE);
        return;
    }

    const filtered = USERS_CACHE.filter(u => {
        const name = (u.name || "").toLowerCase();
        const email = (u.email || "").toLowerCase();
        const instansi = (u.nama_instansi || "").toLowerCase();
        return name.includes(keyword) || email.includes(keyword) || instansi.includes(keyword);
    });

    renderUsersTable(filtered);
}

/* ======================================================
   EVENTS BIND
====================================================== */
function attachEvents(){

    // EDIT
    document.querySelectorAll(".btn-edit").forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            document.getElementById("edit_id").value = id;
            document.getElementById("edit_name").value = btn.dataset.name || "";
            document.getElementById("edit_email").value = btn.dataset.email || "";
            document.getElementById("edit_is_active").value = String(btn.dataset.active ?? "1");

            await loadInstansi();
            fillInstansiSelect(document.getElementById("edit_instansi_id"), btn.dataset.instansi || "");

            bootstrap.Modal.getOrCreateInstance(document.getElementById("modalEditAdmin")).show();
        };
    });

    // TOGGLE STATUS
    document.querySelectorAll(".btn-toggle").forEach(btn => {
        btn.onclick = () => {
            toggleTargetId = btn.dataset.id;
            document.getElementById("toggle_name").textContent = btn.dataset.name || "User";
            bootstrap.Modal.getOrCreateInstance(document.getElementById("modalToggleStatus")).show();
        };
    });

    // RESET
    document.querySelectorAll(".btn-reset").forEach(btn => {
        btn.onclick = () => {
            resetTargetId = btn.dataset.id;
            document.getElementById("reset_name").textContent = btn.dataset.name || "User";
            bootstrap.Modal.getOrCreateInstance(document.getElementById("modalResetPassword")).show();
        };
    });

    // HAPUS
    document.querySelectorAll(".btn-hapus").forEach(btn => {
        btn.onclick = () => {
            deleteTargetId = btn.dataset.id;
            document.getElementById("hapus_name").textContent = btn.dataset.name || "User";
            bootstrap.Modal.getOrCreateInstance(document.getElementById("modalHapusAdmin")).show();
        };
    });
}

/* ======================================================
   BIND SEARCH EVENT (tanpa reload, auto balik jika kosong)
====================================================== */
const formCari = document.getElementById("formCariPengguna");
if(formCari){
    formCari.addEventListener("submit", (e)=> e.preventDefault());
}
const searchInput = document.getElementById("searchPengguna");
if(searchInput){
    searchInput.addEventListener("input", applyUserFilter);
}

/* ======================================================
   SHOW/HIDE PASSWORD
====================================================== */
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
bindTogglePassword("btnToggleEditPass", "edit_password");

/* ======================================================
   SUBMIT TAMBAH
====================================================== */
document.getElementById("modalTambahAdmin").addEventListener("shown.bs.modal", async ()=>{
    await loadInstansi();
    fillInstansiSelect(document.getElementById("tambah_instansi_id"));
});

document.getElementById("formTambahAdmin").addEventListener("submit", async function(e){
    e.preventDefault();

    try{
        const fd = new FormData(this);
        const res = await fetch(API_USERS, {
            method: "POST",
            headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" },
            body: fd
        });

        const json = await res.json().catch(()=> ({}));
        if(!res.ok) throw new Error(json.message || "Gagal menambahkan admin.");

        this.reset();
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalTambahAdmin")).hide();

        await loadUsers();
        showNotif("success", "Berhasil Ditambahkan", "Admin berhasil ditambahkan.");
    }catch(err){
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
});

/* ======================================================
   SUBMIT EDIT
====================================================== */
document.getElementById("formEditAdmin").addEventListener("submit", async function(e){
    e.preventDefault();
    const id = document.getElementById("edit_id").value;

    try{
        const fd = new FormData(this);
        fd.append("_method", "PUT");

        const res = await fetch(`${API_USERS}/${id}`, {
            method:"POST",
            headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" },
            body: fd
        });

        const json = await res.json().catch(()=> ({}));
        if(!res.ok) throw new Error(json.message || "Gagal menyimpan perubahan.");

        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalEditAdmin")).hide();

        await loadUsers();
        showNotif("success", "Berhasil Diperbarui", "Data admin berhasil diperbarui.");
    }catch(err){
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
});

/* ======================================================
   CONFIRM TOGGLE STATUS
====================================================== */
document.getElementById("btnConfirmToggleStatus").addEventListener("click", async ()=>{
    if(!toggleTargetId) return;

    try{
        const res = await fetch(`${API_USERS}/${toggleTargetId}/toggle-status`, {
            method:"PATCH",
            headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" }
        });

        const json = await res.json().catch(()=> ({}));
        if(!res.ok) throw new Error(json.message || "Gagal mengubah status.");

        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalToggleStatus")).hide();

        await loadUsers();
        showNotif("success", "Berhasil", "Status user berhasil diubah.");
        toggleTargetId = null;
    }catch(err){
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
});

/* ======================================================
   CONFIRM RESET PASSWORD
====================================================== */
document.getElementById("btnConfirmResetPassword").addEventListener("click", async ()=>{
    if(!resetTargetId) return;

    try{
        const res = await fetch(`${API_USERS}/${resetTargetId}/reset-password`, {
            method:"POST",
            headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" }
        });

        const json = await res.json().catch(()=> ({}));
        if(!res.ok) throw new Error(json.message || "Gagal reset password.");

        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalResetPassword")).hide();
        showNotif("success", "Berhasil", "Password berhasil direset menjadi admin123.");
        resetTargetId = null;
    }catch(err){
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
});

/* ======================================================
   CONFIRM HAPUS
====================================================== */
document.getElementById("btnConfirmHapusAdmin").addEventListener("click", async ()=>{
    if(!deleteTargetId) return;

    try{
        const fd = new FormData();
        fd.append("_method", "DELETE");

        const res = await fetch(`${API_USERS}/${deleteTargetId}`, {
            method:"POST",
            headers: { "X-CSRF-TOKEN": CSRF, "Accept":"application/json" },
            body: fd
        });

        const json = await res.json().catch(()=> ({}));
        if(!res.ok) throw new Error(json.message || "Gagal menghapus user.");

        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalHapusAdmin")).hide();

        await loadUsers();
        showNotif("success", "Berhasil Dihapus", "User berhasil dihapus.");
        deleteTargetId = null;
    }catch(err){
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
});

/* ======================================================
   INIT
====================================================== */
loadUsers();

});
</script>

@endsection