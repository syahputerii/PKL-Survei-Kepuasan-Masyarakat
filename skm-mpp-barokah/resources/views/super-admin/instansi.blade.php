{{-- resources/views/super-admin/instansi.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Data Instansi dan Layanan')
@section('page-title', 'Data Instansi dan Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Instansi</h6>
    <button class="btn btn-primary-main btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahInstansi">
        + Tambah Instansi
    </button>
</div>

<div class="card card-hero mb-3">
    <div class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0">🔍</span>
                <input type="text" class="form-control border-start-0"
                       placeholder="Cari instansi...">
            </div>
        </div>
    </div>
</div>

<div class="card card-hero">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama Instansi</th>
                <th style="width: 130px;">Jumlah Layanan</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 120px;">Total Survei</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @for ($i = 1; $i <= 5; $i++)
                <tr>
                    <td>{{ $i }}</td>
                    <td>Dinas Contoh {{ $i }}</td>
                    <td>5</td>
                    <td><span class="badge bg-success-subtle text-success">Aktif</span></td>
                    <td>120</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1"
                                data-bs-toggle="modal" data-bs-target="#modalKelolaLayanan">
                            Kelola Layanan
                        </button>
                        <button class="btn btn-sm btn-outline-danger">
                            Hapus
                        </button>
                    </td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: Tambah Instansi --}}
<div class="modal fade" id="modalTambahInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Tambah Instansi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nama Instansi</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama instansi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Singkatan</label>
                        <input type="text" class="form-control" placeholder="Contoh: Disdukcapil">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Daftar Layanan</label>
                        <textarea class="form-control" rows="3"
                                  placeholder="Bisa diisi satu per baris atau nanti dibuat dynamic list"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-main">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Kelola Layanan (sesuai wireframe halaman 6) --}}
<div class="modal fade" id="modalKelolaLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Kelola Layanan - Nama Instansi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @for ($i = 1; $i <= 4; $i++)
                    <div class="input-group mb-2">
                        <input type="text" class="form-control"
                               value="Nama Layanan {{ $i }}">
                        <button class="btn btn-outline-secondary">✏️</button>
                        <button class="btn btn-outline-danger">🗑️</button>
                    </div>
                @endfor

                <div class="input-group mt-3">
                    <input type="text" class="form-control" placeholder="Nama layanan baru">
                    <button class="btn btn-primary-main btn-sm">+</button>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection