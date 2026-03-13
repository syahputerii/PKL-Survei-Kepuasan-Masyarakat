@extends('layouts.masyarakat')

@section('title', 'Survei Kepuasan Masyarakat')

@section('content')

{{-- HEADER --}}
<div class="mb-4 text-center">
    <div class="form-step-label mb-1">Langkah 3 dari 4</div>
    <h4 class="fw-bold mb-1">Survei Kepuasan Masyarakat</h4>
    <p class="survey-subtitle mb-0">
        Berikan penilaian Anda terhadap kualitas pelayanan dengan memberikan rating bintang 1–5
        pada setiap pertanyaan berikut. Nilai 1 menunjukkan <strong>sangat tidak puas</strong>,
        sedangkan nilai 5 menunjukkan <strong>sangat puas</strong>.
    </p>
    <p class="survey-note-required mt-1 mb-0">
        <span class="text-danger">*</span> Semua pertanyaan wajib diisi sebelum melanjutkan ke kritik dan saran.
    </p>
</div>

{{-- INSTANSI & JENIS LAYANAN (VERTIKAL) --}}
<div class="card card-hero survey-meta-card mb-4">
    <div class="mb-3">
        <div class="survey-meta-label">Instansi</div>
        <div class="survey-meta-value" id="namaInstansi">-</div>
    </div>

    <div>
        <label class="form-label mb-1" for="layananSelect">
            Jenis Layanan yang Anda Terima <span class="text-danger">*</span>
        </label>
        <select class="form-select" name="layanan" id="layananSelect">
            <option value="">Pilih layanan</option>
        </select>

        <div class="survey-help-text mt-1" id="layananHelp">
            Pilih jenis layanan yang paling sesuai dengan keperluan Anda.
        </div>

        <div id="layananError" class="survey-field-error d-none">
            Silakan pilih jenis layanan terlebih dahulu.
        </div>
    </div>
</div>

{{-- KETERANGAN PENILAIAN --}}
<div class="card card-hero survey-legend-card mb-4">
    <div class="survey-legend-label">Keterangan Penilaian</div>
    <div class="survey-legend-list">
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★☆☆☆☆</span>
            <span>Sangat Tidak Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★☆☆☆</span>
            <span>Tidak Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★★☆☆</span>
            <span>Cukup Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★★★☆</span>
            <span>Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★★★★</span>
            <span>Sangat Puas</span>
        </div>
    </div>
</div>

{{-- PERTANYAAN SURVEI --}}
<div id="questionContainer"></div>

{{-- PROGRESS SURVEI --}}
<div class="card card-hero survey-progress-summary mb-3">
    <div class="survey-progress-header">
        <span class="survey-progress-label">Progress Survei</span>
        <span class="survey-progress-count" data-progress-label>
            0/0 pertanyaan
        </span>
    </div>
    <div class="progress-container">
        <div class="progress-bar-inner" data-progress-bar style="width: 0%;"></div>
    </div>
</div>

{{-- pesan error global --}}
<div id="surveyError" class="form-error-global text-center d-none"></div>

<div class="text-center mt-3 mb-5">
    <a href="{{ route('masyarakat.kritik-saran') }}"
       class="btn btn-primary-main"
       id="btnNextSurvey">
        Lanjut ke kritik &amp; saran
    </a>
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

    let totalQuestions = 0;
    let instansiId = null;
    let instansiNama = '-';
    let jawabanDraft = [];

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

    async function initDraftData() {
        try {
            const result = await loadDraft();

            if (result.success && result.data) {
                const d = result.data;

                instansiId = d.id_instansi ?? sessionStorage.getItem('id_instansi');
                instansiNama = sessionStorage.getItem('nama_instansi') ?? '-';

                if (d.id_instansi) {
                    sessionStorage.setItem('id_instansi', d.id_instansi);
                }

                if (d.id_layanan) {
                    sessionStorage.setItem('id_layanan', d.id_layanan);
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
                <div class="card card-hero survey-question-card">
                    <div class="mb-2 fw-semibold">
                        ${index + 1}. ${q.teks}
                    </div>

                    <div class="star-rating" data-id="${q.id_pertanyaan}">
                        ${[1,2,3,4,5].map(v =>
                            `<span class="star ${v <= nilaiExisting ? 'active' : ''}" data-value="${v}">★</span>`
                        ).join('')}
                    </div>

                    <input type="hidden"
                        class="rating-input"
                        data-id="${q.id_pertanyaan}"
                        value="${nilaiExisting}">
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
        }

        return await saveDraft({
            last_step: 3,
            id_instansi: instansiId ? Number(instansiId) : null,
            id_layanan: layananSelect.value ? Number(layananSelect.value) : null,
            jawaban_json: jawaban
        });
    }

    function initStars() {
        document.querySelectorAll('.star-rating').forEach(box => {
            const qid = box.dataset.id;

            box.querySelectorAll('.star').forEach(star => {
                star.addEventListener('click', async () => {
                    const val = Number(star.dataset.value);

                    box.querySelectorAll('.star').forEach(s => {
                        s.classList.toggle('active', Number(s.dataset.value) <= val);
                    });

                    document.querySelector(`.rating-input[data-id="${qid}"]`).value = val;

                    updateProgress();
                    hideGlobalError();

                    try {
                        await saveSurveyDraft();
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
            await saveSurveyDraft();
        } catch (e) {
            console.error('Gagal autosave layanan', e);
        }
    });

    btnNextSurvey.addEventListener('click', async function (e) {
        e.preventDefault();

        hideGlobalError();
        hideLayananError();

        if (!layananSelect.value) {
            showLayananError();
            showGlobalError('Silakan pilih jenis layanan terlebih dahulu.');
            return;
        }

        const incomplete = [...document.querySelectorAll('.rating-input')]
            .some(r => Number(r.value) === 0);

        if (incomplete) {
            showGlobalError('Masih ada pertanyaan yang belum diisi.');
            return;
        }

        try {
            const result = await saveSurveyDraft();

            if (!result.success) {
                showGlobalError('Gagal menyimpan draft survei.');
                return;
            }

            window.location.href = btnNextSurvey.getAttribute('href');
        } catch (err) {
            console.error(err);
            showGlobalError('Terjadi kesalahan saat menyimpan draft.');
        }
    });

    await initDraftData();
    await loadLayanan();
    await loadQuestions();
});
</script>
@endsection