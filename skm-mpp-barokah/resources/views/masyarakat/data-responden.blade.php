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

    <form id="formDataResponden"
          action="{{ route('masyarakat.pilih-instansi') }}"
          method="get">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">
                    Nama Lengkap<span class="text-danger">*</span>
                </label>
                <input type="text"
                       class="form-control"
                       name="nama"
                       id="nama">
            </div>
            <div class="col-md-6">
                <label class="form-label">
                    Umur<span class="text-danger">*</span>
                </label>
                <input type="number"
                       class="form-control"
                       name="umur"
                       id="umur"
                       min="1">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">
                    Jenis Kelamin<span class="text-danger">*</span>
                </label>
                <select class="form-select"
                        name="jenis_kelamin"
                        id="jenis_kelamin">
                    <option value="" selected disabled>Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">
                    Pendidikan Terakhir<span class="text-danger">*</span>
                </label>
                <select class="form-select"
                        name="pendidikan"
                        id="pendidikan">
                    <option value="" selected disabled>Pilih pendidikan terakhir</option>
                    <option value="SMA/Sederajat">SMA/Sederajat</option>
                    <option value="D3">D3</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Pekerjaan<span class="text-danger">*</span>
            </label>
            <input type="text"
                   class="form-control"
                   name="pekerjaan"
                   id="pekerjaan">
        </div>

        <div class="text-hint">
            <span class="text-danger">*</span>
            Semua data wajib diisi sebelum melanjutkan isi survei
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary-main">
                Selanjutnya
            </button>
        </div>
    </form>
</div>
@endsection

{{-- SCRIPT VALIDASI KHUSUS HALAMAN INI --}}
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formDataResponden');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            // reset kelas invalid
            ['nama','umur','jenis_kelamin','pendidikan','pekerjaan'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.remove('is-invalid');
            });

            let pesan = '';

            const nama         = document.getElementById('nama');
            const umur         = document.getElementById('umur');
            const jenisKelamin = document.getElementById('jenis_kelamin');
            const pendidikan   = document.getElementById('pendidikan');
            const pekerjaan    = document.getElementById('pekerjaan');

            if (!nama.value.trim()) {
                pesan += '- Nama lengkap wajib diisi.\n';
                nama.classList.add('is-invalid');
            }

            if (!umur.value || Number(umur.value) <= 0) {
                pesan += '- Umur wajib diisi dengan angka yang valid.\n';
                umur.classList.add('is-invalid');
            }

            if (!jenisKelamin.value) {
                pesan += '- Jenis kelamin wajib dipilih.\n';
                jenisKelamin.classList.add('is-invalid');
            }

            if (!pendidikan.value) {
                pesan += '- Pendidikan terakhir wajib dipilih.\n';
                pendidikan.classList.add('is-invalid');
            }

            if (!pekerjaan.value.trim()) {
                pesan += '- Pekerjaan wajib diisi.\n';
                pekerjaan.classList.add('is-invalid');
            }

            if (pesan !== '') {
                e.preventDefault(); // cegah ke halaman berikutnya
                alert('Data responden belum lengkap:\n\n' + pesan);
            }
        });
    });
</script>
@endsection