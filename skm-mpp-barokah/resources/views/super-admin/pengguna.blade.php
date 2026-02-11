{{-- resources/views/super-admin/pengguna.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
@php
    // fallback aman jika controller belum mengirim
    $totalAdmin = $totalAdmin ?? 0;
    $aktifAdmin = $aktifAdmin ?? 0;
    $nonaktifAdmin = $nonaktifAdmin ?? 0;
    $q = $q ?? '';

    function initials_user($name){
        $words = preg_split('/\s+/', trim((string)$name));
        $take = array_slice($words, 0, 2);
        $ini = '';
        foreach($take as $w){ $ini .= mb_substr($w, 0, 1); }
        return mb_strtoupper($ini ?: 'U');
    }
@endphp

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
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahAdmin">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Admin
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
                {{-- Search GET --}}
                <form class="d-flex" method="GET" action="{{ url('/super-admin/pengguna') }}" role="search" aria-label="Cari pengguna">
                    <div class="input-group input-group-sm input-group-modern">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ $q }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama, email, instansi..."
                               aria-label="Cari pengguna">
                    </div>
                </form>

                <button class="btn btn-light btn-sm btn-elev" type="button" disabled
                        title="Filter belum diaktifkan (butuh kolom role/instansi/status)">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-scroll-x">
        <div class="table-responsive table-responsive-visible">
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
                @forelse ($users as $i => $u)
                    <tr>
                        <td class="text-muted fw-semibold">
                            {{ ($users->currentPage() - 1) * $users->perPage() + $i + 1 }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle avatar-circle--user">
                                    {{ initials_user($u->name ?? 'User') }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $u->name }}</div>
                                    <div class="text-muted small">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- karena tabel users kamu belum punya instansi_id --}}
                        <td class="fw-semibold">-</td>

                        {{-- karena belum punya is_active --}}
                        <td>
                            <span class="badge-status badge-status--active">
                                <span class="dot dot-success"></span>
                                Aktif
                            </span>
                        </td>

                        <td class="col-action text-end">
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
                                        <button class="dropdown-item btn-edit"
                                                type="button"
                                                data-id="{{ $u->id }}"
                                                data-name="{{ $u->name }}"
                                                data-email="{{ $u->email }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditAdmin">
                                            <i class="bi bi-pencil-square me-2"></i>
                                            Edit
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item btn-reset"
                                                type="button"
                                                data-id="{{ $u->id }}"
                                                data-name="{{ $u->name }}"
                                                data-email="{{ $u->email }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalResetPassword">
                                            <i class="bi bi-key me-2"></i>
                                            Reset Password
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button class="dropdown-item text-danger btn-hapus"
                                                type="button"
                                                data-id="{{ $u->id }}"
                                                data-name="{{ $u->name }}"
                                                data-email="{{ $u->email }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapusAdmin">
                                            <i class="bi bi-trash3 me-2"></i>
                                            Hapus
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Tidak ada data pengguna.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="p-3">
        @if(isset($users) && method_exists($users, 'links'))
            {{ $users->links() }}
        @endif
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
                {{-- nanti arahkan ke route store --}}
                <form id="formTambahAdmin" method="POST" action="{{ url('/super-admin/pengguna') }}">
                    @csrf
                    <div class="row g-3 mb-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input name="name" type="text" class="form-control form-control-modern" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input name="email" type="email" class="form-control form-control-modern" placeholder="nama@contoh.go.id" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kata Sandi</label>
                            <input name="password" type="password" class="form-control form-control-modern" placeholder="********">
                            <div class="small text-muted mt-1">Kosongkan untuk default password (misal: admin123).</div>
                        </div>

                        {{-- instansi & status masih dummy karena kolom belum ada --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instansi</label>
                            <select class="form-select form-control-modern" disabled>
                                <option>Pilih instansi...</option>
                            </select>
                            <div class="small text-muted mt-1">Butuh kolom instansi_id dan tabel instansi.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select form-control-modern" disabled>
                                <option>Aktif</option>
                                <option>Nonaktif</option>
                            </select>
                            <div class="small text-muted mt-1">Butuh kolom is_active.</div>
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
                    <div class="text-muted small">Perbarui informasi akun admin.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                {{-- action akan di-set via JS sesuai user id --}}
                <form id="formEditAdmin" method="POST" action="#">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="id" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-modern" name="name" id="edit_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control form-control-modern" name="email" id="edit_email" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password (opsional)</label>
                            <input type="password" class="form-control form-control-modern" name="password" placeholder="Kosongkan jika tidak diubah">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instansi</label>
                            <select class="form-select form-control-modern" disabled>
                                <option>-</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select form-control-modern" disabled>
                                <option>Aktif</option>
                                <option>Nonaktif</option>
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
                    Reset password untuk <span class="fw-semibold" id="reset_name">admin</span>?
                    Password baru akan diset ke <span class="fw-semibold">admin123</span>.
                </div>
            </div>

            <div class="modal-footer border-0">
                <form id="formResetPassword" method="POST" action="#">
                    @csrf
                </form>

                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formResetPassword" class="btn btn-warning btn-elev">Ya, Reset</button>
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
                    Anda yakin ingin menghapus akun <span class="fw-semibold" id="hapus_name">admin</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </div>
            </div>

            <div class="modal-footer border-0">
                <form id="formHapusAdmin" method="POST" action="#">
                    @csrf
                    @method('DELETE')
                </form>

                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formHapusAdmin" class="btn btn-danger btn-elev">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

{{-- Script kecil untuk mengisi modal edit/reset/hapus --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('formEditAdmin');
    const resetForm = document.getElementById('formResetPassword');
    const hapusForm = document.getElementById('formHapusAdmin');

    // Edit
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const name = btn.dataset.name || '';
            const email = btn.dataset.email || '';

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;

            // sesuaikan route sesuai web.php kamu
            editForm.action = `/super-admin/pengguna/${id}`;
        });
    });

    // Reset password
    document.querySelectorAll('.btn-reset').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const name = btn.dataset.name || 'admin';

            document.getElementById('reset_name').textContent = name;

            // sesuaikan route sesuai web.php kamu
            resetForm.action = `/super-admin/pengguna/${id}/reset-password`;
        });
    });

    // Hapus
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const name = btn.dataset.name || 'admin';

            document.getElementById('hapus_name').textContent = name;

            // sesuaikan route sesuai web.php kamu
            hapusForm.action = `/super-admin/pengguna/${id}`;
        });
    });
});
</script>
@endsection