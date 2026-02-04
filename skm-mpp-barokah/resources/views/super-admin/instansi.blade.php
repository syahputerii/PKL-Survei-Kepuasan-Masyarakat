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

{{-- PAGE HEADER (konsisten dengan pertanyaan.blade) --}}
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

<div class="card card-elev border-0 rounded-4">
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
                <form class="d-flex" role="search" aria-label="Cari instansi">
                    <div class="input-group input-group-sm input-group-modern">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               class="form-control border-start-0"
                               placeholder="Cari instansi..."
                               aria-label="Cari instansi">
                    </div>
                </form>

                <button class="btn btn-light btn-sm btn-elev" type="button">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-responsive" style="overflow: visible;">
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

    <div class="card-footer bg-white border-0 rounded-bottom-4 d-flex justify-content-between align-items-center py-3">
        <button class="btn btn-outline-secondary btn-sm" type="button">
            <i class="bi bi-info-circle me-1"></i>
            Kebijakan Data
        </button>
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
                <button type="button" class="btn btn-danger btn-elev">
                    <i class="bi bi-trash3 me-1"></i>
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

const API = "/api/super-admin/instansi";
let currentInstansi = null;


/* ======================================================
   LOAD DATA INSTANSI
====================================================== */
async function loadInstansi() {

    const res = await fetch(API, { credentials:"same-origin" });
    const { data } = await res.json();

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
        .forEach(b => b.onclick = () => hapusInstansi(b.dataset.id));
}


/* ======================================================
   TAMBAH INSTANSI
====================================================== */
document.getElementById("formTambahInstansi")
.addEventListener("submit", async function(e){

    e.preventDefault();

    await fetch(API,{
        method:"POST",
        body:new FormData(this),
        headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
    });

    this.reset();

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalTambahInstansi")
    ).hide();

    loadInstansi();
});


/* ======================================================
   EDIT INSTANSI (🔥 FIXED TOTAL)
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
    fd.append("_method","PUT"); // 🔥 WAJIB utk Laravel

    await fetch(`${API}/${id}`,{
        method:"POST", // 🔥 bukan PUT
        body: fd,
        headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
    });

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalEditInstansi")
    ).hide();

    loadInstansi();
});


/* ======================================================
   DELETE
====================================================== */
async function hapusInstansi(id){

    if(!confirm("Yakin hapus?")) return;

    await fetch(`${API}/${id}`,{
        method:"DELETE",
        headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
    });

    loadInstansi();
}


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

    await fetch(`${API}/${currentInstansi}/layanan`,{
        method:"POST",
        headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" },
        body:new URLSearchParams({ nama_layanan:inputLayananBaru.value })
    });

    inputLayananBaru.value="";
    openLayanan(currentInstansi);
};


window.hapusLayanan = async function(id){

    await fetch(`/api/super-admin/layanan/${id}`,{
        method:"DELETE",
        headers:{ "X-CSRF-TOKEN":"{{ csrf_token() }}" }
    });

    openLayanan(currentInstansi);
};


/* ======================================================
   INIT
====================================================== */
loadInstansi();

});
</script>


@endsection