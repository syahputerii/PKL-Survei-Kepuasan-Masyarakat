@extends('layouts.masyarakat')

@section('title', 'Data Responden')

@section('content')
<div class="respondent-page">
    {{-- HERO --}}
    <div class="survey-hero text-center mb-3">
        <div class="form-step-badge mb-2">Langkah 1 dari 4</div>

        <h4 class="respondent-title mb-2">Data Diri Responden</h4>

        <p class="respondent-subtitle mb-0">
            Terima kasih telah meluangkan waktu untuk mengisi Survei Kepuasan Masyarakat.
            Data yang Anda berikan bersifat rahasia dan hanya digunakan untuk keperluan analisis.
        </p>
    </div>

    {{-- CARD FORM --}}
    <div class="card respondent-card mb-4">
        <div class="respondent-card-body">
            <div class="respondent-section-head mb-3">
                <div>
                    <h5 class="mb-0">Informasi Responden</h5>
                    <small>Mohon isi data diri dengan lengkap dan benar</small>
                </div>
            </div>

            <form id="formDataResponden">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="respondent-field">
                            <label for="nama" class="form-label respondent-label">
                                Nama Lengkap<span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control respondent-input"
                                   name="nama"
                                   id="nama"
                                   placeholder="Contoh: Budi Santoso"
                                   autocomplete="off">
                            <div class="invalid-feedback" data-default="Nama lengkap wajib diisi.">
                                Nama lengkap wajib diisi.
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="respondent-field">
                            <label for="umur" class="form-label respondent-label">
                                Umur<span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   class="form-control respondent-input"
                                   name="umur"
                                   id="umur"
                                   min="1"
                                   placeholder="Contoh: 17">
                            <div class="invalid-feedback" data-default="Umur wajib diisi dengan angka yang valid.">
                                Umur wajib diisi dengan angka yang valid.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="respondent-field">
                            <label for="jenis_kelamin" class="form-label respondent-label">
                                Jenis Kelamin<span class="text-danger">*</span>
                            </label>
                            <div class="respondent-select-wrap">
                                <select class="form-select respondent-input"
                                        name="jenis_kelamin"
                                        id="jenis_kelamin">
                                    <option value="" selected disabled>Pilih jenis kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="invalid-feedback" data-default="Jenis kelamin wajib dipilih.">
                                Jenis kelamin wajib dipilih.
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="respondent-field">
                            <label for="pendidikan" class="form-label respondent-label">
                                Pendidikan Terakhir<span class="text-danger">*</span>
                            </label>
                            <div class="respondent-select-wrap">
                                <select class="form-select respondent-input"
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
                            <div class="invalid-feedback" data-default="Pendidikan terakhir wajib dipilih.">
                                Pendidikan terakhir wajib dipilih.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="respondent-field">
                        <label for="pekerjaan" class="form-label respondent-label">
                            Pekerjaan<span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control respondent-input"
                               name="pekerjaan"
                               id="pekerjaan"
                               placeholder="Contoh: Pegawai swasta, Pedagang, Ibu rumah tangga">
                        <div class="invalid-feedback" data-default="Pekerjaan wajib diisi.">
                            Pekerjaan wajib diisi.
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="respondent-field">
                        <label for="alamat" class="form-label respondent-label">
                            Alamat<span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control respondent-input respondent-textarea"
                                  name="alamat"
                                  id="alamat"
                                  rows="3"
                                  placeholder="Contoh: Jl. Merdeka No. 10, RT 02/RW 03, Kel. X, Kec. Y, Kota Z"></textarea>
                        <div class="invalid-feedback" data-default="Alamat wajib diisi.">
                            Alamat wajib diisi.
                        </div>
                    </div>
                </div>

                <div class="respondent-note mt-2">
                    <span class="respondent-note-icon">*</span>
                    Semua data wajib diisi sebelum melanjutkan ke tahap berikutnya.
                </div>

                <div class="text-center mt-3">
                    <button type="submit" class="btn respondent-btn-next">
                        Selanjutnya
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const form = document.getElementById('formDataResponden');
    const fields = ['nama','umur','jenis_kelamin','pendidikan','pekerjaan','alamat'];

    const DASHBOARD_URL = "{{ route('masyarakat.dashboard') }}";
    const CHANNEL_NAME = 'survey_draft_channel';
    const surveyChannel = new BroadcastChannel(CHANNEL_NAME);

    function forceRedirectToDashboard(message) {
        showSyncInfoModal(message || 'Draft sudah tidak dapat digunakan.', function () {
            window.location.href = DASHBOARD_URL;
        });
    }

    surveyChannel.onmessage = function (event) {
        const currentDraftToken = getDraftToken();

        if (!event.data || !currentDraftToken) return;

        if (
            event.data.type === 'SURVEY_SUBMITTED' &&
            event.data.draftToken === currentDraftToken
        ) {
            clearDraftToken();
            forceRedirectToDashboard('Survei ini sudah dikirim.');
        }
    };

     function resetErrors() {
        fields.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;

            el.classList.remove('is-invalid');

            const wrapper = el.closest('.col-md-6') || el.closest('.mb-3');
            const fb = wrapper ? wrapper.querySelector('.invalid-feedback') : null;

            if (fb && fb.dataset.default) {
                fb.textContent = fb.dataset.default;
            }
        });
    }

    function setError(fieldId, message) {
        const el = document.getElementById(fieldId);
        if (!el) return;

        el.classList.add('is-invalid');

        const wrapper = el.closest('.col-md-6') || el.closest('.mb-3');
        const fb = wrapper ? wrapper.querySelector('.invalid-feedback') : null;

        if (fb && message) {
            fb.textContent = message;
        }
    }

    function normalizeInput(value) {
        return String(value || '').trim().replace(/\s+/g, ' ');
    }

    function fillForm(data) {
        if (!data) return;

        document.getElementById('nama').value = data.nama_lengkap ?? '';
        document.getElementById('umur').value = data.usia ?? '';
        document.getElementById('jenis_kelamin').value = data.jenis_kelamin ?? '';
        document.getElementById('pendidikan').value = data.pendidikan_terakhir ?? '';
        document.getElementById('pekerjaan').value = data.pekerjaan ?? '';
        document.getElementById('alamat').value = data.alamat ?? '';
    }

     async function loadExistingDraft() {
        try {
            const result = await loadDraft();

            if (result && result.success && result.data) {
                fillForm(result.data);
            }
        } catch (err) {
            console.error('Gagal memuat draft responden', err);
        }
    }

    await loadExistingDraft();

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        resetErrors();

        const data = {
            nama_lengkap: normalizeInput(document.getElementById('nama').value),
            usia: document.getElementById('umur').value,
            jenis_kelamin: document.getElementById('jenis_kelamin').value,
            pendidikan_terakhir: document.getElementById('pendidikan').value,
            pekerjaan: normalizeInput(document.getElementById('pekerjaan').value),
            alamat: normalizeInput(document.getElementById('alamat').value)
        };

        let isValid = true;

         if (!data.nama_lengkap) {
            setError('nama', 'Nama lengkap wajib diisi.');
            isValid = false;
        }

       if (!data.usia || Number(data.usia) < 17 || Number(data.usia) > 100) {
            setError('umur', 'Umur harus diisi antara 17 sampai 100 tahun.');
            isValid = false;
        }

         if (!data.jenis_kelamin) {
            setError('jenis_kelamin', 'Jenis kelamin wajib dipilih.');
            isValid = false;
        }

        if (!data.pendidikan_terakhir) {
            setError('pendidikan', 'Pendidikan terakhir wajib dipilih.');
            isValid = false;
        }

        if (!data.pekerjaan) {
            setError('pekerjaan', 'Pekerjaan wajib diisi.');
            isValid = false;
        }

        if (!data.alamat) {
            setError('alamat', 'Alamat wajib diisi.');
            isValid = false;
        }
        if (!isValid) {
            return;
        }

        try {
            const result = await saveDraft({
                last_step: 1,
                nama_lengkap: data.nama_lengkap,
                usia: Number(data.usia),
                jenis_kelamin: data.jenis_kelamin,
                pendidikan_terakhir: data.pendidikan_terakhir,
                pekerjaan: data.pekerjaan,
                alamat: data.alamat
            });

             if (!result) {
                return;
            }

            if (!result.success) {
                alert(result.message || 'Gagal menyimpan draft data responden.');
                return;
            }

            sessionStorage.setItem('nama_responden', data.nama_lengkap);

            window.location.href = "{{ route('masyarakat.pilih-instansi') }}";

        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan koneksi/server. Silakan coba lagi.');
        }
    });
});
</script>
@endsection