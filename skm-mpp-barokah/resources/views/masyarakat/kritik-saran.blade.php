@extends('layouts.masyarakat')

@section('title', 'Kritik & Saran')

@section('content')
<div class="survey-page kritik-saran-page">
    {{-- HERO --}}
    <div class="survey-hero text-center mb-3">
        <div class="form-step-badge mb-2">Langkah 4 dari 4</div>

        <h4 class="survey-title mb-2">Kritik &amp; Saran</h4>

        <p class="survey-subtitle mb-0">
            Sampaikan kritik dan saran Anda untuk peningkatan kualitas pelayanan.
        </p>
    </div>

    <form id="formKritikSaran" action="#" method="post">
        @csrf

        {{-- KEPUASAN KESELURUHAN --}}
        <div class="card survey-card survey-meta-card mb-3">
            <div class="survey-card-body">
                <div class="survey-section-head mb-3">
                    <div>
                        <h5 class="mb-0">Kepuasan Keseluruhan <span class="text-danger">*</span></h5>
                        <small>Berikan nilai akhir untuk pengalaman layanan yang Anda terima</small>
                    </div>
                </div>

                <div class="ks-rating-block">
                    <div class="star-rating ks-star-rating" id="overallRatingStars">
                        <span class="star" data-value="1">★</span>
                        <span class="star" data-value="2">★</span>
                        <span class="star" data-value="3">★</span>
                        <span class="star" data-value="4">★</span>
                        <span class="star" data-value="5">★</span>
                    </div>

                    <div id="overallRatingText" class="ks-rating-text">
                        Belum dipilih
                    </div>
                </div>

                <input type="hidden"
                       name="kepuasan_keseluruhan"
                       id="overallRatingInput"
                       value="0">

                <div class="survey-select-hint mt-2">
                    Nilai 1 menunjukkan <strong>sangat tidak puas</strong>, sedangkan nilai 5 menunjukkan
                    <strong>sangat puas</strong>.
                </div>

                <div id="overallError" class="survey-field-error d-none mt-2">
                    Silakan pilih tingkat kepuasan keseluruhan terlebih dahulu.
                </div>
            </div>
        </div>

        {{-- KRITIK --}}
        <div class="card survey-card survey-meta-card mb-3">
            <div class="survey-card-body">
                <div class="survey-section-head mb-3">
                    <div>
                        <h5 class="mb-0">Kritik</h5>
                        <small>Opsional, isi bila ada masukan terkait kekurangan layanan</small>
                    </div>
                </div>

                <div class="survey-meta-group">
                    <textarea class="form-control ks-textarea"
                              id="kritik"
                              rows="4"
                              maxlength="500"
                              placeholder="Tulis kritik Anda (opsional)"></textarea>
                    <div id="kritikCounter" class="ks-counter mt-2">
                        Kritik bersifat opsional 0/500 karakter
                    </div>
                </div>
            </div>
        </div>

        {{-- SARAN --}}
        <div class="card survey-card survey-meta-card mb-3">
            <div class="survey-card-body">
                <div class="survey-section-head mb-3">
                    <div>
                        <h5 class="mb-0">Saran</h5>
                        <small>Opsional, isi bila ada usulan perbaikan layanan</small>
                    </div>
                </div>

                <div class="survey-meta-group">
                    <textarea class="form-control ks-textarea"
                              id="saran"
                              rows="4"
                              maxlength="500"
                              placeholder="Tulis saran Anda (opsional)"></textarea>
                    <div id="saranCounter" class="ks-counter mt-2">
                        Saran bersifat opsional 0/500 karakter
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3 mb-4">
            <button type="button"
                    class="btn btn-survey-next"
                    id="btnKirimSurvei">
                Kirim Survei
            </button>
        </div>
    </form>

    {{-- Modal Pop Up Sukses --}}
    <div class="modal fade"
         id="successModal"
         tabindex="-1"
         aria-labelledby="successModalLabel"
         aria-hidden="true"
         data-bs-backdrop="static"
         data-bs-keyboard="false">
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
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const starContainer = document.getElementById('overallRatingStars');
    const stars = starContainer ? starContainer.querySelectorAll('.star') : [];
    const ratingInput = document.getElementById('overallRatingInput');
    const overallError = document.getElementById('overallError');
    const overallRatingText = document.getElementById('overallRatingText');

    const kritik = document.getElementById('kritik');
    const saran = document.getElementById('saran');
    const kritikCounter = document.getElementById('kritikCounter');
    const saranCounter = document.getElementById('saranCounter');

    const btnKirim = document.getElementById('btnKirimSurvei');
    const btnTutupSuccess = document.getElementById('btnTutupSuccess');

    const modalEl = document.getElementById('successModal');
    const bootstrapModal = modalEl ? new bootstrap.Modal(modalEl, {
        backdrop: 'static',
        keyboard: false
    }) : null;

    const DASHBOARD_URL = "{{ route('masyarakat.dashboard') }}";
    const CHANNEL_NAME = 'survey_draft_channel';
    const surveyChannel = new BroadcastChannel(CHANNEL_NAME);

    const maxChars = 500;

    function clearSurveySession() {
        sessionStorage.removeItem('id_instansi');
        sessionStorage.removeItem('nama_instansi');
        sessionStorage.removeItem('id_layanan');
        sessionStorage.removeItem('jawaban');
        sessionStorage.removeItem('nama_responden');
        sessionStorage.removeItem('ikm_keseluruhan');
        sessionStorage.removeItem('kritik');
        sessionStorage.removeItem('saran');
    }

    function clearFinalStepSessionOnly() {
        sessionStorage.removeItem('ikm_keseluruhan');
        sessionStorage.removeItem('kritik');
        sessionStorage.removeItem('saran');
    }

    function forceRedirectToDashboard(message) {
        clearDraftToken();
        clearSurveySession();

        showSyncInfoModal(message || 'Survei ini sudah tidak dapat digunakan.', function () {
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
            forceRedirectToDashboard('Survei ini sudah dikirim.');
        }
    };

    modalEl?.addEventListener('hidden.bs.modal', function () {
        clearDraftToken();
        clearSurveySession();
        window.location.href = "{{ route('masyarakat.dashboard') }}";
    });

    function getOverallRatingText(value) {
        switch (Number(value)) {
            case 1: return 'Sangat Tidak Puas';
            case 2: return 'Tidak Puas';
            case 3: return 'Cukup Puas';
            case 4: return 'Puas';
            case 5: return 'Sangat Puas';
            default: return 'Belum dipilih';
        }
    }

    function getOverallRatingClass(value) {
        switch (Number(value)) {
            case 1: return 'ks-rating-text is-1';
            case 2: return 'ks-rating-text is-2';
            case 3: return 'ks-rating-text is-3';
            case 4: return 'ks-rating-text is-4';
            case 5: return 'ks-rating-text is-5';
            default: return 'ks-rating-text';
        }
    }

    function setOverallRating(value) {
        stars.forEach(star => {
            const v = Number(star.dataset.value);
            star.classList.toggle('active', v <= value);
        });

        ratingInput.value = value;

        if (overallRatingText) {
            overallRatingText.className = getOverallRatingClass(value);
            overallRatingText.textContent = getOverallRatingText(value);
        }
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
        const ikmKeseluruhan = Number(ratingInput.value || 0) || null;
        const kritikValue = kritik?.value?.trim() || null;
        const saranValue = saran?.value?.trim() || null;

        if (ikmKeseluruhan !== null) {
            sessionStorage.setItem('ikm_keseluruhan', String(ikmKeseluruhan));
        } else {
            sessionStorage.removeItem('ikm_keseluruhan');
        }

        if (kritikValue) {
            sessionStorage.setItem('kritik', kritikValue);
        } else {
            sessionStorage.removeItem('kritik');
        }

        if (saranValue) {
            sessionStorage.setItem('saran', saranValue);
        } else {
            sessionStorage.removeItem('saran');
        }

        let jawabanJson = [];
        const jawabanSession = sessionStorage.getItem('jawaban');

        if (jawabanSession) {
            try {
                jawabanJson = JSON.parse(jawabanSession);
            } catch (e) {
                jawabanJson = [];
            }
        }

        return await saveDraft({
            last_step: 4,
            id_instansi: sessionStorage.getItem('id_instansi')
                ? Number(sessionStorage.getItem('id_instansi'))
                : null,
            id_layanan: sessionStorage.getItem('id_layanan')
                ? Number(sessionStorage.getItem('id_layanan'))
                : null,
            jawaban_json: jawabanJson,
            ikm_keseluruhan: ikmKeseluruhan,
            kritik: kritikValue,
            saran: saranValue
        });
    }

    async function initDraftData() {
        try {
            const result = await loadDraft();

            if (result && result.success && result.data) {
                const d = result.data;

                const draftIkm = d.ikm_keseluruhan ?? null;
                const draftKritik = d.kritik ?? '';
                const draftSaran = d.saran ?? '';

                if (draftIkm) {
                    setOverallRating(Number(draftIkm));
                    sessionStorage.setItem('ikm_keseluruhan', String(draftIkm));
                } else {
                    setOverallRating(0);
                    sessionStorage.removeItem('ikm_keseluruhan');
                }

                if (kritik) {
                    kritik.value = draftKritik;
                }

                if (saran) {
                    saran.value = draftSaran;
                }

                if (draftKritik) {
                    sessionStorage.setItem('kritik', draftKritik);
                } else {
                    sessionStorage.removeItem('kritik');
                }

                if (draftSaran) {
                    sessionStorage.setItem('saran', draftSaran);
                } else {
                    sessionStorage.removeItem('saran');
                }
            } else {
                clearFinalStepSessionOnly();
                setOverallRating(0);

                if (kritik) {
                    kritik.value = '';
                }

                if (saran) {
                    saran.value = '';
                }
            }
        } catch (err) {
            console.error('Gagal memuat draft kritik-saran', err);

            clearFinalStepSessionOnly();
            setOverallRating(0);

            if (kritik) {
                kritik.value = '';
            }

            if (saran) {
                saran.value = '';
            }
        }
    }

    stars.forEach(star => {
        star.addEventListener('click', async function () {
            const value = Number(this.dataset.value);
            setOverallRating(value);
            hideOverallError();

            try {
                const result = await saveFinalDraft();
                if (!result) return;
            } catch (err) {
                console.error('Gagal autosave rating keseluruhan', err);
            }
        });
    });

    kritik?.addEventListener('input', debounce(async () => {
        updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional');

        try {
            const result = await saveFinalDraft();
            if (!result) return;
        } catch (err) {
            console.error('Gagal autosave kritik', err);
        }
    }, 500));

    saran?.addEventListener('input', debounce(async () => {
        updateCounter(saran, saranCounter, 'Saran bersifat opsional');

        try {
            const result = await saveFinalDraft();
            if (!result) return;
        } catch (err) {
            console.error('Gagal autosave saran', err);
        }
    }, 500));

    updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional');
    updateCounter(saran, saranCounter, 'Saran bersifat opsional');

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
            const saveResult = await saveFinalDraft();
            if (!saveResult) {
                return;
            }

            const result = await submitDraft();

            if (!result.success) {
                alert(result.message || 'Gagal mengirim survei.');
                return;
            }

            surveyChannel.postMessage({
                type: 'SURVEY_SUBMITTED',
                draftToken: result?.data?.draft_token || getDraftToken()
            });

            clearDraftToken();
            clearSurveySession();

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
        clearSurveySession();
    });

    await initDraftData();
    updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional');
    updateCounter(saran, saranCounter, 'Saran bersifat opsional');
});
</script>
@endsection