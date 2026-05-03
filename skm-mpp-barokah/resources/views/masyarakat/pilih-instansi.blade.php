@extends('layouts.masyarakat')

@section('title', 'Pilih Instansi')

@php
    /*
        Data QR dibuat sekali pakai.
        Setelah halaman ini dibuka, session QR akan otomatis dibersihkan oleh pull().
        Tujuannya agar ketika user membuka link biasa, instansi tidak tetap otomatis terpilih dari QR lama.
    */
    $qrAutoSelectInstansi = session()->pull('qr_auto_select_instansi', session()->has('qr_id_instansi'));
    $qrIdInstansi = $qrAutoSelectInstansi ? session()->pull('qr_id_instansi') : null;
    $qrNamaInstansi = $qrAutoSelectInstansi ? session()->pull('qr_nama_instansi') : null;
@endphp

@section('content')
<div class="instansi-page-modern">
    {{-- HERO --}}
    <div class="survey-hero text-center mb-3">
        <div class="form-step-badge mb-2">Langkah 2 dari 4</div>

        <h4 class="instansi-hero-title mb-2">Pilih Instansi</h4>

        <p class="instansi-hero-subtitle mb-0">
            Silakan memilih instansi yang ingin Anda berikan penilaian pelayanannya.
            Jenis pelayanan spesifik akan dipilih pada tahap berikutnya.
        </p>
    </div>

    {{-- CARD --}}
    <div class="card instansi-card-modern">
        <div class="instansi-card-body">
            <div class="instansi-card-head mb-3">
                <div>
                    <h5 class="mb-0">Daftar Instansi</h5>
                </div>
            </div>

            <div class="instansi-toolbar-modern">
                <div class="instansi-count-modern">
                    Menampilkan <span id="totalInstansi">0</span> instansi terdaftar.
                </div>

                <div class="instansi-search-modern">
                    <input type="text"
                           id="searchInstansi"
                           class="form-control instansi-search-input"
                           placeholder="Cari nama instansi...">
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table instansi-table-modern align-middle" id="tableInstansi">
                    <thead>
                        <tr>
                            <th style="width: 70px;" class="text-center">No</th>
                            <th>Nama Instansi</th>
                            <th style="width: 170px;">Singkatan</th>
                            <th style="width: 180px;">Jenis Pelayanan</th>
                            <th style="width: 180px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="instansiBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="instansi-footer-note text-center mt-3">
        Jika instansi yang Anda cari belum tercantum, silakan menghubungi petugas di loket informasi.
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const tbody = document.getElementById('instansiBody');
    const totalEl = document.getElementById('totalInstansi');
    const searchInput = document.getElementById('searchInstansi');

    const DASHBOARD_URL = "{{ route('masyarakat.dashboard') }}";
    const SURVEI_URL = "{{ route('masyarakat.survei') }}";

    const QR_INSTANSI_ACTIVE = @json((bool) $qrAutoSelectInstansi);
    const QR_INSTANSI_ID = @json($qrIdInstansi);
    const QR_NAMA_INSTANSI = @json($qrNamaInstansi);

    const CHANNEL_NAME = 'survey_draft_channel';
    const surveyChannel = new BroadcastChannel(CHANNEL_NAME);

    let instansiData = [];
    let selectedInstansiId = null;
    let selectedFromQr = false;

    function forceRedirectToDashboard(message) {
        showSyncInfoModal(message || 'Draft sudah tidak dapat digunakan.', function () {
            window.location.href = DASHBOARD_URL;
        });
    }

    function clearSurveyStepSession() {
        sessionStorage.removeItem('id_layanan');
        sessionStorage.removeItem('jawaban');
        sessionStorage.removeItem('ikm_keseluruhan');
        sessionStorage.removeItem('kritik');
        sessionStorage.removeItem('saran');
    }

    function hasActiveDraftToken() {
        if (typeof getDraftToken !== 'function') {
            return false;
        }

        const token = getDraftToken();
        return !!token;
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

    async function saveQrInstansiToDraft(idInstansi, namaInstansi, existingDraftData = null) {
        if (!idInstansi) {
            return;
        }

        const existingInstansi = existingDraftData && existingDraftData.id_instansi
            ? Number(existingDraftData.id_instansi)
            : null;

        const isInstansiChanged =
            existingInstansi !== null &&
            Number(existingInstansi) !== Number(idInstansi);

        let payload = {
            last_step: 2,
            id_instansi: Number(idInstansi)
        };

        if (isInstansiChanged) {
            clearSurveyStepSession();

            payload = {
                last_step: 2,
                id_instansi: Number(idInstansi),
                id_layanan: null,
                jawaban_json: [],
                ikm_keseluruhan: null,
                kritik: null,
                saran: null
            };
        }

        try {
            if (typeof saveDraft === 'function') {
                await saveDraft(payload);
            }
        } catch (err) {
            console.error('Gagal menyimpan instansi dari QR ke draft', err);
        }

        selectedInstansiId = Number(idInstansi);
        selectedFromQr = true;

        sessionStorage.setItem('id_instansi', String(idInstansi));

        if (namaInstansi) {
            sessionStorage.setItem('nama_instansi', namaInstansi);
        }

        if (isInstansiChanged) {
            clearSurveyStepSession();
        }
    }

    async function initDraftData() {
        try {
            const result = await loadDraft();
            const draftData = result && result.success && result.data ? result.data : null;

            if (QR_INSTANSI_ACTIVE && QR_INSTANSI_ID) {
                await saveQrInstansiToDraft(QR_INSTANSI_ID, QR_NAMA_INSTANSI, draftData);
                return;
            }

            if (draftData && draftData.id_instansi) {
                selectedInstansiId = Number(draftData.id_instansi);
                selectedFromQr = false;

                sessionStorage.setItem('id_instansi', String(draftData.id_instansi));
                return;
            }

            if (hasActiveDraftToken()) {
                const sessionInstansi = sessionStorage.getItem('id_instansi');
                selectedInstansiId = sessionInstansi ? Number(sessionInstansi) : null;
                selectedFromQr = false;
                return;
            }

            selectedInstansiId = null;
            selectedFromQr = false;

            sessionStorage.removeItem('id_instansi');
            sessionStorage.removeItem('nama_instansi');

        } catch (err) {
            console.error('Gagal memuat draft instansi', err);

            if (QR_INSTANSI_ACTIVE && QR_INSTANSI_ID) {
                await saveQrInstansiToDraft(QR_INSTANSI_ID, QR_NAMA_INSTANSI, null);
                return;
            }

            if (hasActiveDraftToken()) {
                const sessionInstansi = sessionStorage.getItem('id_instansi');
                selectedInstansiId = sessionInstansi ? Number(sessionInstansi) : null;
                selectedFromQr = false;
                return;
            }

            selectedInstansiId = null;
            selectedFromQr = false;

            sessionStorage.removeItem('id_instansi');
            sessionStorage.removeItem('nama_instansi');
        }
    }

    async function loadInstansi() {
    try {
        const res = await fetch('/api/instansi', {
            credentials: 'same-origin'
        });

        if (!res.ok) {
            throw new Error('Server error: ' + res.status);
        }

        const json = await res.json();

        if (!json.success) {
            alert('Gagal memuat data instansi');
            return;
        }

        instansiData = json.data || [];

        /*
            Jangan di-sort berdasarkan instansi terpilih.
            Biarkan urutan tetap sesuai urutan default dari API/database.
            Jadi jika Bank Kalsel awalnya nomor 2, tetap nomor 2.
        */

        totalEl.textContent = json.total ?? instansiData.length;

        renderTable(instansiData);

    } catch (err) {
        console.error(err);
        alert('Error memuat instansi');
    }
}

    function isMobileView() {
        return window.innerWidth <= 767.98;
    }

    function getFilteredInstansi() {
        const keyword = searchInput.value.toLowerCase().trim();

        return instansiData.filter(item =>
            (item.nama_instansi || '').toLowerCase().includes(keyword)
        );
    }

    function selectedNote(isSelected) {
        if (!isSelected) {
            return '';
        }

        if (selectedFromQr) {
            return '<div class="instansi-selected-note">Instansi dari QR Code</div>';
        }

        return '<div class="instansi-selected-note">Instansi terpilih sebelumnya</div>';
    }

    function buttonLabel(isSelected) {
        if (!isSelected) {
            return 'Isi Survei';
        }

        if (selectedFromQr) {
            return 'Lanjutkan Survei';
        }

        return 'Lanjut Isi Survei';
    }

    function renderTable(data) {
        tbody.innerHTML = '';

        if (!data.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-4">
                        Tidak ada instansi yang cocok dengan pencarian.
                    </td>
                </tr>
            `;
            return;
        }

        if (isMobileView()) {
            renderMobileTable(data);
        } else {
            renderDesktopTable(data);
        }

        bindInstansiButtons();
    }

    function renderDesktopTable(data) {
        data.forEach((item, index) => {
            const isSelected = selectedInstansiId === Number(item.id_instansi);

            const tr = document.createElement('tr');

            if (isSelected) {
                tr.classList.add('instansi-row-selected');
            }

            tr.innerHTML = `
                <td class="text-center">
                    <span class="instansi-row-number">${index + 1}</span>
                </td>

                <td>
                    <div class="instansi-name-cell">
                        <div class="instansi-name-main">${escapeHtml(item.nama_instansi)}</div>
                        ${selectedNote(isSelected)}
                    </div>
                </td>

                <td>
                    <span class="badge-chip instansi-badge-chip">
                        ${escapeHtml(item.singkatan ?? '-')}
                    </span>
                </td>

                <td>
                    <span class="instansi-service-count">${escapeHtml(item.jenis_pelayanan ?? '-')}</span>
                </td>

                <td class="text-center">
                    <button type="button"
                            class="btn instansi-btn-survey"
                            data-id="${item.id_instansi}"
                            data-nama="${escapeHtml(item.nama_instansi)}">
                        ${buttonLabel(isSelected)}
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
        });
    }

    function renderMobileTable(data) {
        data.forEach((item, index) => {
            const isSelected = selectedInstansiId === Number(item.id_instansi);

            const tr = document.createElement('tr');

            if (isSelected) {
                tr.classList.add('instansi-row-selected');
            }

            tr.classList.add('instansi-mobile-row');

            tr.innerHTML = `
                <td colspan="5" class="p-0">
                    <div class="instansi-mobile-card">
                        <div class="instansi-mobile-top">
                            <span class="instansi-row-number">${index + 1}</span>

                            <div class="instansi-name-cell flex-grow-1">
                                <div class="instansi-name-main">${escapeHtml(item.nama_instansi)}</div>
                                ${selectedNote(isSelected)}
                            </div>
                        </div>

                        <div class="instansi-mobile-meta">
                            <div class="instansi-mobile-meta-item">
                                <span class="instansi-mobile-label">Singkatan</span>
                                <span class="badge-chip instansi-badge-chip">
                                    ${escapeHtml(item.singkatan ?? '-')}
                                </span>
                            </div>

                            <div class="instansi-mobile-meta-item">
                                <span class="instansi-mobile-label">Jenis Pelayanan</span>
                                <span class="instansi-service-count">${escapeHtml(item.jenis_pelayanan ?? '-')}</span>
                            </div>
                        </div>

                        <button type="button"
                                class="btn instansi-btn-survey w-100 mt-2"
                                data-id="${item.id_instansi}"
                                data-nama="${escapeHtml(item.nama_instansi)}">
                            ${buttonLabel(isSelected)}
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(tr);
        });
    }

    function bindInstansiButtons() {
        document.querySelectorAll('.instansi-btn-survey').forEach(button => {
            button.addEventListener('click', async function () {
                const idInstansi = Number(this.dataset.id);
                const namaInstansi = this.dataset.nama;

                const isInstansiChanged =
                    selectedInstansiId !== null &&
                    Number(selectedInstansiId) !== Number(idInstansi);

                try {
                    let payload = {
                        last_step: 3,
                        id_instansi: idInstansi
                    };

                    if (isInstansiChanged) {
                        clearSurveyStepSession();

                        payload = {
                            last_step: 3,
                            id_instansi: idInstansi,
                            id_layanan: null,
                            jawaban_json: [],
                            ikm_keseluruhan: null,
                            kritik: null,
                            saran: null
                        };
                    }

                    const result = await saveDraft(payload);

                    if (!result) {
                        return;
                    }

                    if (!result.success) {
                        alert(result.message || 'Gagal menyimpan pilihan instansi.');
                        return;
                    }

                    selectedInstansiId = idInstansi;
                    selectedFromQr = false;

                    sessionStorage.setItem('id_instansi', String(idInstansi));
                    sessionStorage.setItem('nama_instansi', namaInstansi);

                    if (isInstansiChanged) {
                        clearSurveyStepSession();
                    }

                    window.location.href = SURVEI_URL;
                } catch (err) {
                    console.error(err);
                    alert('Terjadi kesalahan saat menyimpan pilihan instansi.');
                }
            });
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    searchInput.addEventListener('keyup', function () {
        renderTable(getFilteredInstansi());
    });

    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            renderTable(getFilteredInstansi());
        }, 150);
    });

    await initDraftData();
    await loadInstansi();
});
</script>
@endsection