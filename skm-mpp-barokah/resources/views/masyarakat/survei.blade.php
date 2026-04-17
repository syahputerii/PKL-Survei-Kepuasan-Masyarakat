@extends('layouts.masyarakat')

@section('title', 'Survei Masyarakat')

@section('content')
<div class="survey-page">
    {{-- HERO --}}
    <div class="survey-hero text-center mb-3">
        <div class="form-step-badge mb-2">Langkah 3 dari 4</div>

        <h4 class="survey-title mb-2">Survei Kepuasan Masyarakat</h4>

        <p class="survey-subtitle mb-1">
            Berikan penilaian Anda terhadap kualitas pelayanan dengan memberikan rating bintang 1–5
            pada setiap pertanyaan berikut. Nilai 1 menunjukkan <strong>sangat tidak puas</strong>,
            sedangkan nilai 5 menunjukkan <strong>sangat puas</strong>.
        </p>

        <p class="survey-note-required mb-0">
            <span class="text-warning fw-bold">*</span> Tanda bintang menunjukkan pertanyaan wajib diisi.
            Semua pertanyaan wajib diisi sebelum melanjutkan ke kritik dan saran.
        </p>
    </div>

    {{-- INFORMASI LAYANAN --}}
    <div class="card survey-card survey-meta-card mb-3">
        <div class="survey-card-body">
            <div class="survey-section-head mb-3">
                <div>
                    <h5 class="mb-0">Informasi Layanan</h5>
                    <small>Pastikan data layanan yang dipilih sudah sesuai</small>
                </div>
            </div>

            <div class="survey-meta-grid">
                <div class="survey-meta-group">
                    <div class="survey-meta-label">Instansi</div>
                    <div class="survey-meta-value" id="namaInstansi">-</div>
                </div>

                <div class="survey-meta-group">
                    <label class="form-label survey-label mb-2" for="layananSelect">
                        Jenis Layanan yang Anda Terima <span class="text-danger">*</span>
                    </label>

                    <div class="survey-select-wrap">
                        <select class="form-select survey-select" name="layanan" id="layananSelect" aria-describedby="layananHelp layananHint">
                            <option value="">Pilih layanan</option>
                        </select>
                    </div>

                    <div class="survey-select-hint mt-1" id="layananHint">
                        Klik kolom untuk melihat daftar layanan yang tersedia.
                    </div>

                    <div id="layananError" class="survey-field-error d-none mt-2">
                        Silakan pilih jenis layanan terlebih dahulu.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KETERANGAN PENILAIAN --}}
    <div class="card survey-card survey-legend-card mb-3">
        <div class="survey-card-body">
            <div class="survey-legend-title mb-2">Keterangan Penilaian</div>

            <div class="survey-legend-strip">
                <div class="legend-inline-item">
                    <span class="legend-stars legend-stars-1">★☆☆☆☆</span>
                    <span class="legend-separator">–</span>
                    <span class="legend-text">Sangat Tidak Puas</span>
                </div>

                <div class="legend-inline-item">
                    <span class="legend-stars legend-stars-2">★★☆☆☆</span>
                    <span class="legend-separator">–</span>
                    <span class="legend-text">Tidak Puas</span>
                </div>

                <div class="legend-inline-item">
                    <span class="legend-stars legend-stars-3">★★★☆☆</span>
                    <span class="legend-separator">–</span>
                    <span class="legend-text">Cukup Puas</span>
                </div>

                <div class="legend-inline-item">
                    <span class="legend-stars legend-stars-4">★★★★☆</span>
                    <span class="legend-separator">–</span>
                    <span class="legend-text">Puas</span>
                </div>

                <div class="legend-inline-item">
                    <span class="legend-stars legend-stars-5">★★★★★</span>
                    <span class="legend-separator">–</span>
                    <span class="legend-text">Sangat Puas</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ERROR --}}
    <div id="surveyError" class="form-error-global d-none mb-3"></div>

    {{-- PERTANYAAN --}}
    <div id="questionContainer" class="survey-question-list"></div>

    {{-- PROGRESS --}}
    <div class="card survey-card survey-progress-summary mt-3 mb-3">
        <div class="survey-card-body survey-progress-body">
            <div class="survey-progress-header">
                <span class="survey-progress-label">Progress Survei</span>
                <span class="survey-progress-count" data-progress-label>0/0 pertanyaan</span>
            </div>

            <div class="progress-container">
                <div class="progress-bar-inner" data-progress-bar style="width: 0%;"></div>
            </div>
        </div>
    </div>

    {{-- BUTTON --}}
    <div class="text-center mt-3 mb-4">
        <a href="{{ route('masyarakat.kritik-saran') }}"
           class="btn btn-survey-next"
           id="btnNextSurvey">
            Lanjut ke kritik &amp; saran
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const container = document.getElementById('questionContainer');
    const layananSelect = document.getElementById('layananSelect');
    const btnNextSurvey = document.getElementById('btnNextSurvey');
    const surveyError = document.getElementById('surveyError');
    const layananError = document.getElementById('layananError');
    const namaInstansiEl = document.getElementById('namaInstansi');

    const DASHBOARD_URL = "{{ route('masyarakat.dashboard') }}";
    const CHANNEL_NAME = 'survey_draft_channel';
    const surveyChannel = new BroadcastChannel(CHANNEL_NAME);

    let totalQuestions = 0;
    let instansiId = null;
    let instansiNama = '-';
    let jawabanDraft = [];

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

    function showGlobalError(message) {
        surveyError.classList.remove('d-none');
        surveyError.innerText = message;
    }

    function hideGlobalError() {
        surveyError.classList.add('d-none');
        surveyError.innerText = '';
    }

    function showLayananError() {
        layananError.classList.remove('d-none');
    }

    function hideLayananError() {
        layananError.classList.add('d-none');
    }

    function clearQuestionErrors() {
        document.querySelectorAll('.survey-question-card').forEach(card => {
            card.classList.remove('error');
        });
    }

    function markIncompleteQuestions() {
        document.querySelectorAll('.survey-question-card').forEach(card => {
            const input = card.querySelector('.rating-input');
            if (input && Number(input.value) === 0) {
                card.classList.add('error');
            } else {
                card.classList.remove('error');
            }
        });
    }

    function clearSurveyStepSessionOnly() {
        sessionStorage.removeItem('id_layanan');
        sessionStorage.removeItem('jawaban');
    }

    async function initDraftData() {
        try {
            const result = await loadDraft();

            if (result && result.success && result.data) {
                const d = result.data;

                const sessionInstansiId = sessionStorage.getItem('id_instansi');
                const draftInstansiId = d.id_instansi ? String(d.id_instansi) : null;

                instansiId = d.id_instansi ?? sessionInstansiId;
                instansiNama = sessionStorage.getItem('nama_instansi') ?? '-';

                if (d.id_instansi) {
                    sessionStorage.setItem('id_instansi', d.id_instansi);
                }

                if (
                    sessionInstansiId &&
                    draftInstansiId &&
                    sessionInstansiId !== draftInstansiId
                ) {
                    clearSurveyStepSessionOnly();
                    jawabanDraft = [];
                } else {
                    if (d.id_layanan) {
                        sessionStorage.setItem('id_layanan', d.id_layanan);
                    } else {
                        sessionStorage.removeItem('id_layanan');
                    }

                    if (d.jawaban_json && Array.isArray(d.jawaban_json)) {
                        jawabanDraft = d.jawaban_json;
                        sessionStorage.setItem('jawaban', JSON.stringify(jawabanDraft));
                    } else {
                        const jawabanSession = sessionStorage.getItem('jawaban');
                        if (jawabanSession) {
                            try {
                                jawabanDraft = JSON.parse(jawabanSession);
                            } catch (e) {
                                jawabanDraft = [];
                            }
                        } else {
                            jawabanDraft = [];
                        }
                    }
                }
            } else {
                instansiId = sessionStorage.getItem('id_instansi');
                instansiNama = sessionStorage.getItem('nama_instansi') ?? '-';

                const jawabanSession = sessionStorage.getItem('jawaban');
                if (jawabanSession) {
                    try {
                        jawabanDraft = JSON.parse(jawabanSession);
                    } catch (e) {
                        jawabanDraft = [];
                    }
                }
            }
        } catch (error) {
            console.error('Gagal load draft', error);

            instansiId = sessionStorage.getItem('id_instansi');
            instansiNama = sessionStorage.getItem('nama_instansi') ?? '-';

            const jawabanSession = sessionStorage.getItem('jawaban');
            if (jawabanSession) {
                try {
                    jawabanDraft = JSON.parse(jawabanSession);
                } catch (e) {
                    jawabanDraft = [];
                }
            }
        }

        namaInstansiEl.innerText = instansiNama ?? '-';
    }

    async function loadLayanan() {
        if (!instansiId) {
            console.warn('id_instansi tidak ditemukan');
            return;
        }

        const res = await fetch(`/api/layanan/${instansiId}`, {
            credentials: 'same-origin'
        });

        if (!res.ok) {
            console.error('Gagal load layanan');
            return;
        }

        const json = await res.json();

        layananSelect.innerHTML = `<option value="">Pilih layanan</option>`;

        json.data.forEach(l => {
            layananSelect.innerHTML += `
                <option value="${l.id_layanan}">
                    ${l.nama_layanan}
                </option>
            `;
        });

        const selectedLayanan = sessionStorage.getItem('id_layanan');
        if (selectedLayanan) {
            layananSelect.value = selectedLayanan;
        }
    }

    function getRatingText(val) {
        switch (Number(val)) {
            case 1: return 'Sangat Tidak Puas';
            case 2: return 'Tidak Puas';
            case 3: return 'Cukup Puas';
            case 4: return 'Puas';
            case 5: return 'Sangat Puas';
            default: return '';
        }
    }

    function getRatingClass(val) {
        switch (Number(val)) {
            case 1: return 'rating-badge-simple is-1';
            case 2: return 'rating-badge-simple is-2';
            case 3: return 'rating-badge-simple is-3';
            case 4: return 'rating-badge-simple is-4';
            case 5: return 'rating-badge-simple is-5';
            default: return 'rating-badge-simple is-empty';
        }
    }

    async function loadQuestions() {
        const res = await fetch('/api/pertanyaan', {
            credentials: 'same-origin'
        });

        if (!res.ok) {
            console.error('Gagal load pertanyaan');
            return;
        }

        const json = await res.json();

        totalQuestions = json.total;
        container.innerHTML = '';

        json.data.forEach((q, index) => {
            const jawabanExisting = jawabanDraft.find(j => Number(j.id_pertanyaan) === Number(q.id_pertanyaan));
            const nilaiExisting = jawabanExisting ? Number(jawabanExisting.nilai) : 0;

            container.insertAdjacentHTML('beforeend', `
    <div class="card survey-card survey-question-card">
        <div class="survey-card-body survey-question-body">
            <div class="survey-question-top">
                <div class="survey-question-number">Pertanyaan ${index + 1}</div>
            </div>

            <div class="survey-question-text">
                ${index + 1}. ${q.teks} <span class="question-required-star">*</span>
            </div>

            <div class="survey-rating-row">
                <div class="star-rating" data-id="${q.id_pertanyaan}" aria-label="Penilaian bintang">
                    ${[1,2,3,4,5].map(v =>
                        `<button type="button" class="survey-star ${v <= nilaiExisting ? 'active' : ''}" data-value="${v}" title="${v} bintang" aria-label="${v} bintang">★</button>`
                    ).join('')}
                </div>

                <div class="${getRatingClass(nilaiExisting)}" data-rating-badge="${q.id_pertanyaan}">
                    ${getRatingText(nilaiExisting)}
                </div>
            </div>

            <input
                type="hidden"
                class="rating-input"
                data-id="${q.id_pertanyaan}"
                value="${nilaiExisting}">
        </div>
    </div>
`);
        });

        initStars();
        updateProgress();
    }

    function getAllJawaban() {
        return [...document.querySelectorAll('.rating-input')].map(r => ({
            id_pertanyaan: Number(r.dataset.id),
            nilai: Number(r.value)
        }));
    }

    async function saveSurveyDraft() {
        const jawaban = getAllJawaban();

        jawabanDraft = jawaban;

        sessionStorage.setItem('jawaban', JSON.stringify(jawaban));

        if (instansiId) {
            sessionStorage.setItem('id_instansi', instansiId);
        }

        if (layananSelect.value) {
            sessionStorage.setItem('id_layanan', layananSelect.value);
        } else {
            sessionStorage.removeItem('id_layanan');
        }

        return await saveDraft({
            last_step: 4,
            id_instansi: instansiId ? Number(instansiId) : null,
            id_layanan: layananSelect.value ? Number(layananSelect.value) : null,
            jawaban_json: jawaban
        });
    }

    function updateRatingBadge(qid, val) {
        const badge = document.querySelector(`[data-rating-badge="${qid}"]`);
        if (!badge) return;

        badge.className = getRatingClass(val);
        badge.innerText = getRatingText(val);
    }

    function initStars() {
        document.querySelectorAll('.star-rating').forEach(box => {
            const qid = box.dataset.id;

            box.querySelectorAll('.survey-star').forEach(star => {
                star.addEventListener('click', async () => {
                    const val = Number(star.dataset.value);

                    box.querySelectorAll('.survey-star').forEach(s => {
                        s.classList.toggle('active', Number(s.dataset.value) <= val);
                    });

                    document.querySelector(`.rating-input[data-id="${qid}"]`).value = val;
                    updateRatingBadge(qid, val);
                    updateProgress();
                    hideGlobalError();

                    const card = box.closest('.survey-question-card');
                    if (card) {
                        card.classList.remove('error');
                    }

                    try {
                        const result = await saveSurveyDraft();
                        if (!result) return;
                    } catch (e) {
                        console.error('Gagal autosave jawaban', e);
                    }
                });
            });
        });
    }

    function updateProgress() {
        const filled = [...document.querySelectorAll('.rating-input')]
            .filter(i => Number(i.value) > 0).length;

        document.querySelector('[data-progress-label]').innerText =
            `${filled}/${totalQuestions} pertanyaan`;

        document.querySelector('[data-progress-bar]').style.width =
            totalQuestions ? `${(filled / totalQuestions) * 100}%` : '0%';
    }

    layananSelect.addEventListener('change', async function () {
        hideLayananError();
        hideGlobalError();

        try {
            const result = await saveSurveyDraft();
            if (!result) return;
        } catch (e) {
            console.error('Gagal autosave layanan', e);
        }
    });

    btnNextSurvey.addEventListener('click', async function (e) {
        e.preventDefault();

        hideGlobalError();
        hideLayananError();
        clearQuestionErrors();

        if (!layananSelect.value) {
            showLayananError();
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        const incomplete = [...document.querySelectorAll('.rating-input')]
            .some(r => Number(r.value) === 0);

        if (incomplete) {
            markIncompleteQuestions();
            showGlobalError('Masih ada pertanyaan bertanda * yang belum diisi. Silakan lengkapi terlebih dahulu.');
            surveyError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        try {
            const result = await saveSurveyDraft();

            if (!result) {
                return;
            }

            if (!result.success) {
                showGlobalError('Gagal menyimpan draft survei.');
                surveyError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            window.location.href = btnNextSurvey.getAttribute('href');
        } catch (err) {
            console.error(err);
            showGlobalError('Terjadi kesalahan saat menyimpan draft.');
            surveyError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    await initDraftData();
    await loadLayanan();
    await loadQuestions();
});
</script>
@endsection