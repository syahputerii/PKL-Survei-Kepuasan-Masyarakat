{{-- resources/views/super-admin/pengguna.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
@php
    $totalAdmin = $totalAdmin ?? 6;
    $aktifAdmin = $aktifAdmin ?? 6;
    $nonaktifAdmin = $nonaktifAdmin ?? 0;

    function initials_user($name){
        $words = preg_split('/\s+/', trim($name));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach($take as $w){ $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini);
    }
@endphp

{{-- PAGE HEADER --}}
<div class="page-header mb-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="mb-0 fw-semibold text-dark">Manajemen Pengguna</h4>
                <span class="badge badge-soft">Super Admin</span>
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

<div class="card card-elev border-0 rounded-4">
    <div class="card-body pb-0">
        {{-- Toolbar --}}
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
            <div class="d-flex flex-wrap gap-2">
                <span class="badge badge-stat">
                    <span class="dot dot-info"></span>
                    Total: <span class="fw-semibold text-dark ms-1">{{ $totalAdmin }}</span>
                </span>
                <span class="badge badge-stat">
                    <span class="dot dot-success"></span>
                    Aktif: <span class="fw-semibold text-dark ms-1">{{ $aktifAdmin }}</span>
                </span>
                <span class="badge badge-stat">
                    <span class="dot dot-warning"></span>
                    Nonaktif: <span class="fw-semibold text-dark ms-1">{{ $nonaktifAdmin }}</span>
                </span>
            </div>

            <div class="d-flex gap-2 align-items-center">
                <form class="d-flex" role="search" aria-label="Cari pengguna">
                    <div class="input-group input-group-sm input-group-modern">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               class="form-control border-start-0"
                               placeholder="Cari nama, email, instansi..."
                               aria-label="Cari pengguna">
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
            <tbody>
            @for ($i = 1; $i <= 6; $i++)
                @php
                    $nama = "Admin $i";
                    $email = "admin{$i}@contoh.go.id";
                    $instansi = "Dinas Contoh $i";
                    $isAktif = true; // ganti sesuai data asli
                @endphp
                <tr>
                    <td class="text-muted fw-semibold">{{ $i }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-circle avatar-circle--user">
                                {{ initials_user($nama) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">{{ $nama }}</div>
                                <div class="text-muted small">{{ $email }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="fw-semibold">{{ $instansi }}</td>

                    <td>
                        @if($isAktif)
                            <span class="badge-status badge-status--active">
                                <span class="dot dot-success"></span>
                                Aktif
                            </span>
                        @else
                            <span class="badge-status badge-status--inactive">
                                <span class="dot dot-warning"></span>
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <td class="text-end">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm btn-icon"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="Menu aksi">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <button class="dropdown-item" type="button"
                                            data-bs-toggle="modal" data-bs-target="#modalEditAdmin">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item" type="button"
                                            data-bs-toggle="modal" data-bs-target="#modalResetPassword">
                                        <i class="bi bi-key me-2"></i>
                                        Reset Password
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button"
                                            data-bs-toggle="modal" data-bs-target="#modalHapusAdmin">
                                        <i class="bi bi-trash3 me-2"></i>
                                        Hapus
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-0 rounded-bottom-4 d-flex justify-content-between align-items-center py-3">
        <button class="btn btn-outline-secondary btn-sm" type="button">
            <i class="bi bi-shield-check me-1"></i>
            Kebijakan Akses
        </button>
    </div>
</div>

{{-- MODAL: Tambah Admin --}}
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Tambah Admin</h5>
                    <div class="text-muted small">Buat akun admin untuk instansi terkait.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form>
                    <div class="row g-3 mb-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-modern" placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control form-control-modern" placeholder="nama@contoh.go.id">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Pengguna</label>
                            <input type="text" class="form-control form-control-modern" placeholder="username">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kata Sandi</label>
                            <input type="password" class="form-control form-control-modern" placeholder="********">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instansi</label>
                            <select class="form-select form-control-modern">
                                <option>Pilih instansi...</option>
                                <option>Disdukcapil</option>
                                <option>Dinkes</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select form-control-modern">
                                <option>Aktif</option>
                                <option>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-main btn-elev">Simpan</button>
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
                    <div class="text-muted small">Perbarui informasi akun admin.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-modern" value="Admin 1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control form-control-modern" value="admin1@contoh.go.id">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instansi</label>
                            <select class="form-select form-control-modern">
                                <option selected>Dinas Contoh 1</option>
                                <option>Dinas Contoh 2</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select form-control-modern">
                                <option selected>Aktif</option>
                                <option>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-main btn-elev">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Reset Password --}}
<div class="modal fade" id="modalResetPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Reset Password</h5>
                    <div class="text-muted small">Pastikan kebijakan keamanan dipatuhi.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-3 mb-0">
                    Reset password untuk admin ini? Password baru dapat dikirim melalui email atau ditampilkan sekali.
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning btn-elev">Ya, Reset</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Hapus Admin --}}
<div class="modal fade" id="modalHapusAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">Hapus Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-3 mb-0">
                    Anda yakin ingin menghapus akun admin ini? Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-elev">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection