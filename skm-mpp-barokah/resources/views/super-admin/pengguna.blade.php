{{-- resources/views/super-admin/pengguna.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Admin Instansi</h6>
    <button class="btn btn-primary-main btn-sm"
            data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
        + Tambah Admin
    </button>
</div>

<div class="card card-hero mb-3">
    <div class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0">🔍</span>
                <input type="text" class="form-control border-start-0"
                       placeholder="cari berdasarkan nama, email, instansi...">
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
                <th>Pengguna</th>
                <th>Instansi</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 120px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @for ($i = 1; $i <= 6; $i++)
                <tr>
                    <td>{{ $i }}</td>
                    <td>Admin {{ $i }} <br><span class="text-muted small">admin{{ $i }}@contoh.go.id</span></td>
                    <td>Dinas Contoh {{ $i }}</td>
                    <td>
                        <span class="badge bg-success-subtle text-success">Aktif</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary me-1">
                            ✏️
                        </button>
                        <button class="btn btn-sm btn-outline-warning me-1">
                            🔐
                        </button>
                        <button class="btn btn-sm btn-outline-danger">
                            🗑️
                        </button>
                    </td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: Tambah Admin --}}
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Tambah Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Pengguna</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kata Sandi</label>
                            <input type="password" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instansi</label>
                            <select class="form-select">
                                <option>Pilih instansi...</option>
                                <option>Disdukcapil</option>
                                <option>Dinkes</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select">
                                <option>Aktif</option>
                                <option>Nonaktif</option>
                            </select>
                        </div>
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
@endsection