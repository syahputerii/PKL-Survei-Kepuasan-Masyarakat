{{-- resources/views/super-admin/pertanyaan.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Pertanyaan Kuesioner')
@section('page-title', 'Pertanyaan Kuesioner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h6 class="mb-1">Pertanyaan Kuesioner</h6>
        <p class="text-muted small mb-0">
            Kelola pertanyaan dalam form survei kepuasan masyarakat.
            Perubahan akan otomatis diterapkan ke formulir publik.
        </p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm">
            Pratinjau Pertanyaan
        </button>
        <button class="btn btn-primary-main btn-sm"
                data-bs-toggle="modal" data-bs-target="#modalTambahPertanyaan">
            + Tambah Pertanyaan
        </button>
    </div>
</div>

<div class="card card-hero">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Pertanyaan</th>
                <th style="width: 140px;">Kategori</th>
                <th style="width: 140px;">Jenis Jawaban</th>
                <th style="width: 90px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @for ($i = 1; $i <= 6; $i++)
                <tr>
                    <td>{{ $i }}</td>
                    <td>Bagaimana pendapat Anda tentang aspek pelayanan {{ $i }}?</td>
                    <td>Pelayanan</td>
                    <td>Skala 1–5</td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary me-1"
                                data-bs-toggle="modal" data-bs-target="#modalEditPertanyaan">
                            ✏️
                        </button>
                        <button class="btn btn-sm btn-outline-danger">🗑️</button>
                    </td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: Tambah Pertanyaan --}}
<div class="modal fade" id="modalTambahPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Tambah Pertanyaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Teks Pertanyaan</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" class="form-control" placeholder="Contoh: Waktu Pelayanan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Jawaban</label>
                        <select class="form-select">
                            <option>Skala 1–5 (bintang)</option>
                            <option>Isian singkat</option>
                            <option>Pilihan ganda</option>
                        </select>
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

{{-- MODAL: Edit Pertanyaan (struktur sama, hanya judul beda) --}}
<div class="modal fade" id="modalEditPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Edit Pertanyaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- nanti diisi value pertanyaan yang dipilih --}}
                <form>
                    <div class="mb-3">
                        <label class="form-label">Teks Pertanyaan</label>
                        <textarea class="form-control" rows="3">
Contoh teks pertanyaan yang diedit...
                        </textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" class="form-control" value="Pelayanan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Jawaban</label>
                        <select class="form-select">
                            <option selected>Skala 1–5 (bintang)</option>
                            <option>Isian singkat</option>
                            <option>Pilihan ganda</option>
                        </select>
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