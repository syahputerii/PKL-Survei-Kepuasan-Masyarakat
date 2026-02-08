{{-- resources/views/super-admin/instansi.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Data Instansi dan Layanan')
@section('page-title', 'Data Instansi dan Layanan')

@section('content')
@php
    // helper inisial avatar
    function initials($text) {
        $words = preg_split('/\s+/', trim($text));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach ($take as $w) { $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini);
    }
@endphp

{{-- =========================
   FIX CSS (langsung di halaman)
   - Card rounded bawah ikut (overflow-hidden)
   - Kolom pertama & terakhir tidak mepet (aksi tidak kepotong)
========================= --}}
<style>
/* Biar isi card mengikuti rounded (bawah tidak runcing) */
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

/* Optional: bikin tombol aksi tidak terlalu mepet */
.table-modern .btn-icon{
  border-radius: .75rem;
}
</style>

{{-- PAGE HEADER --}}
<div class="page-header mb-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="mb-0 fw-semibold text-dark">Data Instansi & Layanan</h4>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary-main btn-sm btn-elev"
                    type="button"
                    data-bs-toggle="modal" data-bs-target="#modalTambahInstansi">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Instansi
            </button>
        </div>
    </div>
</div>

{{-- ✅ FIX: tambahkan overflow-hidden agar sudut bawah rounded --}}
<div class="card card-elev border-0 rounded-4 overflow-hidden">
    <div class="card-body pb-0">
        {{-- Toolbar --}}
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
            <div class="d-flex flex-wrap gap-2">
                <span class="badge badge-stat">
                    <span class="dot dot-info"></span>
                    Total: <span id="totalInstansi" class="fw-semibold text-dark ms-1">0</span>
                </span>
                <span class="badge badge-stat">
                    <span class="dot dot-success"></span>
                    Aktif: <span id="aktifInstansi" class="fw-semibold text-dark ms-1">0</span>
                </span>
            </div>

            <div class="d-flex gap-2 align-items-center">
                {{-- ✅ Tambah id form & input agar bisa di-bind JS --}}
                <form class="d-flex" role="search" aria-label="Cari instansi" id="formCariInstansi">
                    <div class="input-group input-group-sm input-group-modern">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               id="searchInstansi"
                               class="form-control border-start-0"
                               placeholder="Cari instansi..."
                               aria-label="Cari instansi">
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Table --}}
    {{-- ✅ FIX: hilangkan style overflow: visible; --}}
    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Nama Instansi</th>
                <th class="col-meta">Jumlah Layanan</th>
                <th class="col-meta">Status</th>
                <th class="col-meta">Total Survei</th>
                <th class="col-action text-end">Aksi</th>
            </tr>
            </thead>
            <tbody id="instansiTableBody">
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: Tambah Instansi --}}
<div class="modal fade" id="modalTambahInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Tambah Instansi</h5>
                    <div class="text-muted small">Lengkapi informasi instansi dan daftar layanan.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formTambahInstansi">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Instansi</label>
                            <input type="text" name="nama_instansi" class="form-control form-control-modern" placeholder="Masukkan nama instansi" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Singkatan</label>
                            <input type="text" name="singkatan" class="form-control form-control-modern" placeholder="Contoh: Disdukcapil">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Daftar Layanan</label>
                            <textarea name="layanan" class="form-control form-control-modern" rows="4" placeholder="Satu layanan per baris" required></textarea>
                            <div class="form-text">Contoh: Pelayanan A (Enter) Pelayanan B</div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formTambahInstansi" class="btn btn-primary-main btn-elev">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Edit Instansi --}}
<div class="modal fade" id="modalEditInstansi" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content border-0 rounded-4">

<div class="modal-header border-0 pb-0">
    <div>
        <h5 class="modal-title fw-semibold">Edit Instansi</h5>
        <div class="text-muted small">Perubahan akan memengaruhi struktur pelaporan.</div>
    </div>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body pt-3">

<form id="formEditInstansi">

    {{-- WAJIB supaya tahu id mana yg diedit --}}
    <input type="hidden" name="id_instansi" id="edit_id">

    <div class="row g-3">

        <div class="col-md-8">
            <label class="form-label fw-semibold">Nama Instansi</label>
            <input name="nama_instansi"
                   id="edit_nama"
                   class="form-control form-control-modern"
                   required>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Singkatan</label>
            <input name="singkatan"
                   id="edit_singkatan"
                   class="form-control form-control-modern">
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="status"
                    id="edit_status"
                    class="form-select form-control-modern">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

    </div>

</form>

</div>

<div class="modal-footer border-0">

    <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>

    {{-- 🔥 WAJIB submit form --}}
    <button type="submit"
            form="formEditInstansi"
            class="btn btn-primary-main btn-elev">
        Simpan Perubahan
    </button>

</div>

</div>
</div>
</div>

{{-- MODAL: Kelola Layanan --}}
<div class="modal fade" id="modalKelolaLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Kelola Layanan</h5>
                    <div class="text-muted small">Tambah, ubah, atau hapus layanan pada instansi terpilih.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">

                {{-- nanti diisi JS --}}
                <div id="layananList" class="vstack gap-2"></div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Tambah Layanan Baru</label>
                    <div class="d-flex gap-2">
                        <input id="inputLayananBaru" class="form-control form-control-modern">
                        <button id="btnTambahLayanan" class="btn btn-primary-main btn-elev">
                            <i class="bi bi-plus-lg me-1"></i>Tambah
                        </button>
                    </div>
                </div>

            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Hapus --}}
<div class="modal fade" id="modalHapusInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-3 mb-0">
                    Anda yakin ingin menghapus instansi ini? Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-elev" id="btnConfirmHapusInstansi">
                    <i class="bi bi-trash3 me-1"></i>
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Notifikasi Sukses/Gagal (POPUP) --}}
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

const API = "/api/super-admin/instansi";
let currentInstansi = null;

/* ✅ Tambahan untuk filter (tanpa mengubah fitur lain) */
let INSTANSI_CACHE = []; // simpan data instansi dari API (asli)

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
   ✅ FIX DROPDOWN: agar menu dropdown tidak ke-clip
   meskipun card pakai overflow-hidden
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
   ✅ RENDER TABLE (dipakai load & filter)
   (tidak mengubah logic lama, hanya memindahkan render ke fungsi)
====================================================== */
function renderInstansiTable(data){

    const tbody = document.getElementById("instansiTableBody");
    tbody.innerHTML = "";

    let total = 0;
    let aktif = 0;

    data.forEach((item,i)=>{

        total++;
        if(item.status === "aktif") aktif++;

        tbody.innerHTML += `
        <tr>
            <td>${i+1}</td>
            <td>${item.nama_instansi}</td>
            <td>${item.total_layanan}</td>

            <td>
                <span class="badge ${item.status==='aktif'?'bg-success':'bg-secondary'}">
                    ${item.status}
                </span>
            </td>

            <td>${item.total_survei}</td>

            <td class="text-end">
                <div class="dropdown">
                    <button class="btn btn-light btn-sm btn-icon"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                        <li>
                            <button class="dropdown-item btn-kelola"
                                data-id="${item.id_instansi}">
                                <i class="bi bi-collection me-2"></i>
                                Kelola Layanan
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item btn-edit"
                                data-id="${item.id_instansi}">
                                <i class="bi bi-pencil-square me-2"></i>
                                Edit Instansi
                            </button>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <button class="dropdown-item text-danger btn-hapus"
                                data-id="${item.id_instansi}">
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
   ✅ FILTER INSTANSI (client-side)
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
   LOAD DATA INSTANSI
====================================================== */
async function loadInstansi() {

    const res = await fetch(API, { credentials:"same-origin" });
    const { data } = await res.json();

    // ✅ simpan cache untuk kebutuhan filter
    INSTANSI_CACHE = Array.isArray(data) ? data : [];

    // ✅ render sesuai kondisi search saat ini
    applyInstansiFilter();
}

/* ======================================================
   ✅ BIND SEARCH EVENT (tanpa mengubah fitur lain)
====================================================== */
const formCari = document.getElementById("formCariInstansi");
if(formCari){
    // cegah Enter reload halaman
    formCari.addEventListener("submit", (e)=> e.preventDefault());
}

const searchInput = document.getElementById("searchInstansi");
if(searchInput){
    // filter realtime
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
            body:new FormData(this),
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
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
async function openEdit(id){

    const res = await fetch(API);
    const { data } = await res.json();

    const row = data.find(x=>x.id_instansi==id);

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
            body: fd,
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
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
   DELETE (Modal)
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
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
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
   KELOLA LAYANAN
====================================================== */
async function openLayanan(id){

    currentInstansi = id;

    const res = await fetch(`${API}/${id}/layanan`);
    const { data } = await res.json();

    layananList.innerHTML = "";

    data.forEach(l=>{
        layananList.innerHTML += `
        <div class="d-flex gap-2 align-items-center p-2 rounded-3 border bg-white">
            <input class="form-control form-control-modern" value="${l.nama_layanan}" disabled>
            <button class="btn btn-light btn-sm btn-icon text-danger"
                onclick="hapusLayanan(${l.id_layanan})">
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
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" },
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

window.hapusLayanan = async function(id){

    try {
        const res = await fetch(`/api/super-admin/layanan/${id}`,{
            method:"DELETE",
            headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
        });

        if(!res.ok) throw new Error("Gagal menghapus layanan.");

        openLayanan(currentInstansi);
        showNotif("success", "Berhasil", "Layanan berhasil dihapus.");
    } catch (err) {
        console.error(err);
        showNotif("error", "Gagal", err.message || "Terjadi kesalahan.");
    }
};

/* ======================================================
   INIT
====================================================== */
loadInstansi();

});
</script>

@endsection