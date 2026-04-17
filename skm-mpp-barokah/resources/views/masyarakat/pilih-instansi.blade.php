@extends('layouts.masyarakat')

@section('title', 'Pilih Instansi')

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
    const CHANNEL_NAME = 'survey_draft_channel';
    const surveyChannel = new BroadcastChannel(CHANNEL_NAME);

    let instansiData = [];
    let selectedInstansiId = null;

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

    async function initDraftData() {
        try {
            const result = await loadDraft();

            if (result && result.success && result.data && result.data.id_instansi) {
                selectedInstansiId = Number(result.data.id_instansi);
                sessionStorage.setItem('id_instansi', result.data.id_instansi);
            } else {
                const sessionInstansi = sessionStorage.getItem('id_instansi');
                selectedInstansiId = sessionInstansi ? Number(sessionInstansi) : null;
            }
        } catch (err) {
            console.error('Gagal memuat draft instansi', err);
            const sessionInstansi = sessionStorage.getItem('id_instansi');
            selectedInstansiId = sessionInstansi ? Number(sessionInstansi) : null;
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

            instansiData = json.data;
            totalEl.textContent = json.total;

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
                        <div class="instansi-name-main">${item.nama_instansi}</div>
                        ${isSelected ? '<div class="instansi-selected-note">Instansi terpilih sebelumnya</div>' : ''}
                    </div>
                </td>

                <td>
                    <span class="badge-chip instansi-badge-chip">
                        ${item.singkatan ?? '-'}
                    </span>
                </td>

                <td>
                    <span class="instansi-service-count">${item.jenis_pelayanan}</span>
                </td>

                <td class="text-center">
                    <button type="button"
                            class="btn instansi-btn-survey"
                            data-id="${item.id_instansi}"
                            data-nama="${escapeHtml(item.nama_instansi)}">
                        ${isSelected ? 'Lanjut Isi Survei' : 'Isi Survei'}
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
                                <div class="instansi-name-main">${item.nama_instansi}</div>
                                ${isSelected ? '<div class="instansi-selected-note">Instansi terpilih sebelumnya</div>' : ''}
                            </div>
                        </div>

                        <div class="instansi-mobile-meta">
                            <div class="instansi-mobile-meta-item">
                                <span class="instansi-mobile-label">Singkatan</span>
                                <span class="badge-chip instansi-badge-chip">
                                    ${item.singkatan ?? '-'}
                                </span>
                            </div>

                            <div class="instansi-mobile-meta-item">
                                <span class="instansi-mobile-label">Jenis Pelayanan</span>
                                <span class="instansi-service-count">${item.jenis_pelayanan}</span>
                            </div>
                        </div>

                        <button type="button"
                                class="btn instansi-btn-survey w-100 mt-2"
                                data-id="${item.id_instansi}"
                                data-nama="${escapeHtml(item.nama_instansi)}">
                            ${isSelected ? 'Lanjut Isi Survei' : 'Isi Survei'}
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
                    if (isInstansiChanged) {
                        sessionStorage.removeItem('id_layanan');
                        sessionStorage.removeItem('jawaban');
                        sessionStorage.removeItem('ikm_keseluruhan');
                        sessionStorage.removeItem('kritik');
                        sessionStorage.removeItem('saran');
                    }

                    const result = await saveDraft({
                        last_step: 3,
                        id_instansi: idInstansi,
                        id_layanan: isInstansiChanged
                            ? null
                            : (sessionStorage.getItem('id_layanan')
                                ? Number(sessionStorage.getItem('id_layanan'))
                                : null),
                        jawaban_json: isInstansiChanged
                            ? []
                            : (sessionStorage.getItem('jawaban')
                                ? JSON.parse(sessionStorage.getItem('jawaban'))
                                : []),
                        ikm_keseluruhan: isInstansiChanged ? null : undefined,
                        kritik: isInstansiChanged ? null : undefined,
                        saran: isInstansiChanged ? null : undefined
                    });

                    if (!result) {
                        return;
                    }

                    if (!result.success) {
                        alert(result.message || 'Gagal menyimpan pilihan instansi.');
                        return;
                    }

                    selectedInstansiId = idInstansi;

                    sessionStorage.setItem('id_instansi', idInstansi);
                    sessionStorage.setItem('nama_instansi', namaInstansi);

                    if (isInstansiChanged) {
                        sessionStorage.removeItem('id_layanan');
                        sessionStorage.removeItem('jawaban');
                        sessionStorage.removeItem('ikm_keseluruhan');
                        sessionStorage.removeItem('kritik');
                        sessionStorage.removeItem('saran');
                    }

                    window.location.href = "{{ route('masyarakat.survei') }}";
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