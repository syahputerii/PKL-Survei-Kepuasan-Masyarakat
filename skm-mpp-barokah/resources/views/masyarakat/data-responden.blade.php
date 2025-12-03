@extends('layouts.masyarakat')

@section('title', 'Data Responden')

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold">Selamat Datang</h4>
    <p class="text-muted mb-0">
        Terima kasih telah meluangkan waktu untuk mengisi Survei Kepuasan Masyarakat.
        Pendapat Anda sangat berharga bagi peningkatan kualitas pelayanan publik.
    </p>
</div>

<div class="card card-hero mb-4">
    <div class="d-flex align-items-center mb-3">
        <span class="me-2 fs-4">👤</span>
        <h5 class="mb-0 fw-semibold">Data Diri Responden</h5>
    </div>

    <form action="{{ route('masyarakat.pilih-instansi') }}" method="get">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap*</label>
                <input type="text" class="form-control" name="nama" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Umur*</label>
                <input type="number" class="form-control" name="umur" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Jenis Kelamin*</label>
                <select class="form-select" name="jenis_kelamin" required>
                    <option value="" selected disabled>Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Pendidikan Terakhir*</label>
                <select class="form-select" name="pendidikan" required>
                    <option value="" selected disabled>Pilih pendidikan terakhir</option>
                    <option>SMA/Sederajat</option>
                    <option>D3</option>
                    <option>S1</option>
                    <option>S2</option>
                    <option>Lainnya</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Pekerjaan*</label>
            <input type="text" class="form-control" name="pekerjaan" required>
        </div>

        <div class="text-hint">
            *Semua data wajib diisi sebelum melanjutkan isi survei
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary-main">
                Selanjutnya
            </button>
        </div>
    </form>
</div>
@endsection