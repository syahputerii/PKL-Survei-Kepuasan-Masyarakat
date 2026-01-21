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
    <form id="formDataResponden">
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

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const fields = ['nama','umur','jenis_kelamin','pendidikan','pekerjaan'];
        let firstInvalid = null;

        // reset invalid
        fields.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.remove('is-invalid');
        });

        const data = {
            nama: document.getElementById('nama').value.trim(),
            umur: document.getElementById('umur').value,
            jenis_kelamin: document.getElementById('jenis_kelamin').value,
            pendidikan: document.getElementById('pendidikan').value,
            pekerjaan: document.getElementById('pekerjaan').value.trim()
        };

        // VALIDASI FRONTEND
        if (!data.nama) firstInvalid = document.getElementById('nama');
        else if (!data.umur || Number(data.umur) <= 0) firstInvalid = document.getElementById('umur');
        else if (!data.jenis_kelamin) firstInvalid = document.getElementById('jenis_kelamin');
        else if (!data.pendidikan) firstInvalid = document.getElementById('pendidikan');
        else if (!data.pekerjaan) firstInvalid = document.getElementById('pekerjaan');

        if (firstInvalid) {
            firstInvalid.classList.add('is-invalid');
            firstInvalid.focus();
            return;
        }

        // KIRIM KE API
        try {
            const res = await fetch('/api/responden', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
                },
                body: JSON.stringify(data)
            });

            const json = await res.json();

            if (json.success) {
                sessionStorage.setItem('id_responden', json.id_responden);
                window.location.href = "{{ route('masyarakat.pilih-instansi') }}";
            } else {
                alert('Gagal menyimpan data responden');
            }

        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan server');
        }
    });
});
</script>
@endsection
