@extends('layouts.masyarakat')

@section('title', 'Kritik & Saran')

@section('content')
<div class="mb-4 text-center">
    <div class="form-step-label mb-1">
        Langkah 4 dari 4
    </div>

    <h4 class="fw-bold mb-2">Kritik &amp; Saran</h4>
    <p class="text-muted mb-0">
        Sampaikan kritik dan saran Anda untuk peningkatan kualitas pelayanan.
    </p>
</div>

{{-- Nama instansi --}}
<div class="card card-hero mb-4">
    <h5 class="text-center mb-0" id="namaInstansiText">Memuat instansi...</h5>
</div>

<form id="formKritikSaran" action="#" method="post">
    @csrf

    {{-- Kepuasan keseluruhan --}}
    <div class="card card-hero mb-4">
        <h6 class="mb-2">
            Kepuasan Keseluruhan<span class="text-danger">*</span>
        </h6>

        <div class="star-rating mb-1" id="overallRatingStars">
            <span class="star" data-value="1">★</span>
            <span class="star" data-value="2">★</span>
            <span class="star" data-value="3">★</span>
            <span class="star" data-value="4">★</span>
            <span class="star" data-value="5">★</span>
        </div>

        <input type="hidden"
               name="kepuasan_keseluruhan"
               id="overallRatingInput"
               value="0">

        <div class="text-hint mt-1">
            Berikan penilaian kepuasan keseluruhan terhadap pelayanan.
        </div>

        <div id="overallError" class="feedback-error mt-1 d-none">
            Silakan pilih tingkat kepuasan keseluruhan terlebih dahulu.
        </div>
    </div>

    {{-- Kritik --}}
    <div class="card card-hero mb-4">
        <h6 class="mb-2">Kritik</h6>
        <textarea class="form-control"
                  id="kritik"
                  rows="4"
                  maxlength="500"
                  placeholder="Tulis kritik Anda (opsional)"></textarea>
        <div id="kritikCounter" class="feedback-counter mt-1">
            Kritik bersifat opsional 0/500 karakter
        </div>
    </div>

    {{-- Saran --}}
    <div class="card card-hero mb-4">
        <h6 class="mb-2">Saran</h6>
        <textarea class="form-control"
                  id="saran"
                  rows="4"
                  maxlength="500"
                  placeholder="Tulis saran Anda (opsional)"></textarea>
        <div id="saranCounter" class="feedback-counter mt-1">
            Saran bersifat opsional 0/500 karakter
        </div>
    </div>

    <div class="text-center">
        <button type="button"
                class="btn btn-primary-main"
                id="btnKirimSurvei">
            Kirim Survei
        </button>
    </div>
</form>

{{-- Modal Pop Up Sukses --}}
<div class="modal fade" id="successModal" tabindex="-1"
     aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body text-center p-4">

                <div class="success-icon mb-3 mx-auto">
                    <span>✔</span>
                </div>

                <h4 class="fw-bold mb-3" id="successModalLabel">
                    Survei Berhasil Dikirim!
                </h4>
                <p class="mb-1">
                    Terima kasih atas partisipasi Anda dalam survei kepuasan masyarakat.
                </p>
                <p class="mb-3">
                    Masukan Anda sangat berharga untuk peningkatan kualitas pelayanan.
                </p>
                <div class="text-hint mb-4">
                    Silakan klik tombol di bawah ini untuk kembali ke halaman utama.
                </div>

                <a href="{{ route('masyarakat.dashboard') }}"
                   class="btn btn-primary-main w-100"
                   id="btnTutupSuccess">
                    Tutup
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const namaInstansiText = document.getElementById('namaInstansiText');

    const starContainer = document.getElementById('overallRatingStars');
    const stars = starContainer ? starContainer.querySelectorAll('.star') : [];
    const ratingInput = document.getElementById('overallRatingInput');
    const overallError = document.getElementById('overallError');

    const kritik = document.getElementById('kritik');
    const saran = document.getElementById('saran');
    const kritikCounter = document.getElementById('kritikCounter');
    const saranCounter = document.getElementById('saranCounter');

    const btnKirim = document.getElementById('btnKirimSurvei');
    const btnTutupSuccess = document.getElementById('btnTutupSuccess');

    const modalEl = document.getElementById('successModal');
    const bootstrapModal = modalEl ? new bootstrap.Modal(modalEl) : null;

    const maxChars = 500;

    function setOverallRating(value) {
        stars.forEach(star => {
            const v = Number(star.dataset.value);
            star.classList.toggle('active', v <= value);
        });

        ratingInput.value = value;
    }

    function updateCounter(textarea, counterEl, label) {
        if (!textarea || !counterEl) return;

        let val = textarea.value || '';
        if (val.length > maxChars) {
            val = val.substring(0, maxChars);
            textarea.value = val;
        }

        counterEl.textContent = `${label} ${val.length}/${maxChars} karakter`;
    }

    function hideOverallError() {
        overallError.classList.add('d-none');
    }

    function showOverallError() {
        overallError.classList.remove('d-none');
    }

    async function saveFinalDraft() {
        return await saveDraft({
            last_step: 4,
            ikm_keseluruhan: Number(ratingInput.value || 0) || null,
            kritik: kritik?.value?.trim() || null,
            saran: saran?.value?.trim() || null
        });
    }

    async function initDraftData() {
        try {
            const result = await loadDraft();

            let namaInstansi = sessionStorage.getItem('nama_instansi');

            if (result.success && result.data) {
                const d = result.data;

                if (d.ikm_keseluruhan) {
                    setOverallRating(Number(d.ikm_keseluruhan));
                }

                if (kritik) {
                    kritik.value = d.kritik ?? '';
                }

                if (saran) {
                    saran.value = d.saran ?? '';
                }
            }

            namaInstansiText.textContent = namaInstansi ? namaInstansi : 'Instansi belum dipilih';
        } catch (err) {
            console.error('Gagal memuat draft kritik-saran', err);

            const namaInstansi = sessionStorage.getItem('nama_instansi');
            namaInstansiText.textContent = namaInstansi ? namaInstansi : 'Instansi belum dipilih';
        }
    }

    // ====== STAR HANDLER ======
    stars.forEach(star => {
        star.addEventListener('click', async function () {
            const value = Number(this.dataset.value);
            setOverallRating(value);
            hideOverallError();

            try {
                await saveFinalDraft();
            } catch (err) {
                console.error('Gagal autosave rating keseluruhan', err);
            }
        });
    });

    // ====== COUNTER ======
    kritik?.addEventListener('input', debounce(async () => {
        updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional');

        try {
            await saveFinalDraft();
        } catch (err) {
            console.error('Gagal autosave kritik', err);
        }
    }, 500));

    saran?.addEventListener('input', debounce(async () => {
        updateCounter(saran, saranCounter, 'Saran bersifat opsional');

        try {
            await saveFinalDraft();
        } catch (err) {
            console.error('Gagal autosave saran', err);
        }
    }, 500));

    updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional');
    updateCounter(saran, saranCounter, 'Saran bersifat opsional');

    // ====== SUBMIT FINAL DARI DRAFT ======
    btnKirim?.addEventListener('click', async function () {
        const ratingValue = Number(ratingInput.value || 0);

        if (!ratingValue) {
            showOverallError();
            starContainer?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        btnKirim.disabled = true;
        btnKirim.textContent = 'Mengirim...';

        try {
            // simpan draft terakhir dulu
            await saveFinalDraft();

            // submit dari draft
            const result = await submitDraft();

            if (!result.success) {
                alert(result.message || 'Gagal mengirim survei.');
                return;
            }

            // bersihkan token & session
            clearDraftToken();
            sessionStorage.removeItem('id_instansi');
            sessionStorage.removeItem('nama_instansi');
            sessionStorage.removeItem('id_layanan');
            sessionStorage.removeItem('jawaban');
            sessionStorage.removeItem('nama_responden');

            bootstrapModal?.show();

        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan jaringan/server.');
        } finally {
            btnKirim.disabled = false;
            btnKirim.textContent = 'Kirim Survei';
        }
    });

    btnTutupSuccess?.addEventListener('click', function () {
        clearDraftToken();
        sessionStorage.clear();
    });

    await initDraftData();
});
</script>
@endsection