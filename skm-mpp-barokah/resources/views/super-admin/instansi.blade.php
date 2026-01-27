{{-- resources/views/super-admin/instansi.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Data Instansi dan Layanan')
@section('page-title', 'Data Instansi dan Layanan')

@section('content')
@php
    $totalInstansi = $totalInstansi ?? 5;
    $aktifInstansi = $aktifInstansi ?? 5;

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
                <span class="badge badge-soft">Super Admin</span>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-light btn-sm btn-elev" type="button">
                <i class="bi bi-download me-1"></i>
                Export
            </button>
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
                    Total: <span class="fw-semibold text-dark ms-1">{{ $totalInstansi }}</span>
                </span>
                <span class="badge badge-stat">
                    <span class="dot dot-success"></span>
                    Aktif: <span class="fw-semibold text-dark ms-1">{{ $aktifInstansi }}</span>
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
            <tbody>
            @for ($i = 1; $i <= 5; $i++)
                @php $nama = "Dinas Contoh $i"; @endphp
                <tr>
                    <td class="text-muted fw-semibold">{{ $i }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-circle">
                                {{ initials($nama) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">{{ $nama }}</div>
                                <div class="text-muted small">
                                    Terakhir diperbarui: {{ now()->translatedFormat('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <td class="fw-semibold">5</td>

                    <td>
                        <span class="badge-status badge-status--active">
                            <span class="dot dot-success"></span>
                            Aktif
                        </span>
                    </td>

                    <td class="fw-semibold">120</td>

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
                                    <button class="dropdown-item"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalKelolaLayanan">
                                        <i class="bi bi-collection me-2"></i>
                                        Kelola Layanan
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditInstansi">
                                        <i class="bi bi-pencil-square me-2"></i>
                                        Edit Instansi
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item text-danger"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusInstansi">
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
                <form>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Instansi</label>
                            <input type="text" class="form-control form-control-modern" placeholder="Masukkan nama instansi">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Singkatan</label>
                            <input type="text" class="form-control form-control-modern" placeholder="Contoh: Disdukcapil">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Daftar Layanan</label>
                            <textarea class="form-control form-control-modern" rows="4" placeholder="Satu layanan per baris"></textarea>
                            <div class="form-text">Contoh: Pelayanan A (Enter) Pelayanan B</div>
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

{{-- MODAL: Edit Instansi --}}
<div class="modal fade" id="modalEditInstansi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Edit Instansi</h5>
                    <div class="text-muted small">Perubahan akan memengaruhi struktur pelaporan.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
    <form>
        <div class="row g-3">
            <!-- Nama Instansi -->
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Instansi</label>
                <input
                    type="text"
                    class="form-control form-control-modern"
                    placeholder="Masukkan nama instansi"
                    value="Dinas Contoh 1"
                >
            </div>

            <!-- Singkatan -->
            <div class="col-md-4">
                <label class="form-label fw-semibold">Singkatan</label>
                <input
                    type="text"
                    class="form-control form-control-modern"
                    placeholder="Contoh: DC1"
                    value="DC1"
                >
            </div>

            <!-- Status Aktif / Nonaktif -->
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status</label>
                <select class="form-select form-control-modern">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif" selected>Nonaktif</option>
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
                <div class="vstack gap-2">
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="d-flex gap-2 align-items-center p-2 rounded-3 border bg-white">
                            <input type="text" class="form-control form-control-modern" value="Nama Layanan {{ $i }}">
                            <button class="btn btn-light btn-sm btn-icon" type="button" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-light btn-sm btn-icon text-danger" type="button" title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    @endfor
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Tambah Layanan Baru</label>
                    <div class="d-flex gap-2">
                        <input type="text" class="form-control form-control-modern" placeholder="Nama layanan baru">
                        <button class="btn btn-primary-main btn-elev" type="button">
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
@endsection