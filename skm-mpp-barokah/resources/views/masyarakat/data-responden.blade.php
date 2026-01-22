@extends('layouts.masyarakat')

@section('title', 'Data Responden')

@section('content')
<div class="text-center mb-4">
    <div class="form-step-label mb-1">Langkah 1 dari 4</div>
    <h4 class="fw-bold mb-1">Data Diri Responden</h4>
    <p class="text-muted mb-0">
        Terima kasih telah meluangkan waktu untuk mengisi Survei Kepuasan Masyarakat.
        Data yang Anda berikan bersifat rahasia dan hanya digunakan untuk keperluan analisis.
    </p>
</div>

<div class="card card-hero form-card mb-4">
    <div class="mb-3">
        <p class="form-intro mb-0">
            Mohon mengisi seluruh data sesuai kondisi sebenarnya. Data akan diolah secara agregat
            dan tidak digunakan untuk kepentingan selain Survei Kepuasan Masyarakat.
        </p>
    </div>
    <form id="formDataResponden"
          action="{{ route('masyarakat.pilih-instansi') }}"
          method="get">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="nama" class="form-label">
                    Nama Lengkap<span class="text-danger">*</span>
                </label>
                <input type="text"
                       class="form-control"
                       name="nama"
                       id="nama"
                       placeholder="Contoh: Budi Santoso"
                       autocomplete="off">
                <div class="invalid-feedback">
                    Nama lengkap wajib diisi.
                </div>
            </div>
            <div class="col-md-6">
                <label for="umur" class="form-label">
                    Umur<span class="text-danger">*</span>
                </label>
                <input type="number"
                       class="form-control"
                       name="umur"
                       id="umur"
                       min="1"
                       placeholder="Contoh: 35">
                <div class="invalid-feedback">
                    Umur wajib diisi dengan angka yang valid.
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="jenis_kelamin" class="form-label">
                    Jenis Kelamin<span class="text-danger">*</span>
                </label>
                <select class="form-select"
                        name="jenis_kelamin"
                        id="jenis_kelamin">
                    <option value="" selected disabled>Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
                <div class="invalid-feedback">
                    Jenis kelamin wajib dipilih.
                </div>
            </div>
            <div class="col-md-6">
                <label for="pendidikan" class="form-label">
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
                <div class="invalid-feedback">
                    Pendidikan terakhir wajib dipilih.
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="pekerjaan" class="form-label">
                Pekerjaan<span class="text-danger">*</span>
            </label>
            <input type="text"
                   class="form-control"
                   name="pekerjaan"
                   id="pekerjaan"
                   placeholder="Contoh: Pegawai swasta, Pedagang, Ibu rumah tangga">
            <div class="invalid-feedback">
                Pekerjaan wajib diisi.
            </div>
        </div>

        <div class="form-note-required mt-2">
            <span class="text-danger">*</span>
            Semua data wajib diisi sebelum melanjutkan ke tahap berikutnya.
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
            const fields = ['nama','umur','jenis_kelamin','pendidikan','pekerjaan'];
            let firstInvalid = null;

            // reset kelas invalid
            fields.forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.remove('is-invalid');
            });

            const nama         = document.getElementById('nama');
            const umur         = document.getElementById('umur');
            const jenisKelamin = document.getElementById('jenis_kelamin');
            const pendidikan   = document.getElementById('pendidikan');
            const pekerjaan    = document.getElementById('pekerjaan');

            if (!nama.value.trim()) {
                nama.classList.add('is-invalid');
                firstInvalid = firstInvalid || nama;
            }

<<<<<<< Updated upstream
            if (!umur.value || Number(umur.value) <= 0) {
                umur.classList.add('is-invalid');
                firstInvalid = firstInvalid || umur;
            }

            if (!jenisKelamin.value) {
                jenisKelamin.classList.add('is-invalid');
                firstInvalid = firstInvalid || jenisKelamin;
=======
            if (!res.ok) {
                alert(json.message || 'Terjadi kesalahan. Silakan coba lagi.');
                return;
            }

            if (json.success) {
                sessionStorage.setItem('id_responden', json.id_responden);
                window.location.href = "{{ route('masyarakat.pilih-instansi') }}";
            } else {
                alert(json.message || 'Gagal menyimpan data responden');
>>>>>>> Stashed changes
            }

            if (!pendidikan.value) {
                pendidikan.classList.add('is-invalid');
                firstInvalid = firstInvalid || pendidikan;
            }

            if (!pekerjaan.value.trim()) {
                pekerjaan.classList.add('is-invalid');
                firstInvalid = firstInvalid || pekerjaan;
            }

            if (firstInvalid) {
                e.preventDefault(); // jangan lanjut
                firstInvalid.focus();
            }
        });
    });
</script>
@endsection
