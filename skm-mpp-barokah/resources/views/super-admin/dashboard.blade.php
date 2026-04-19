@extends('layouts.super-admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $periode = request('periode', 'bulanan');
    $p = 0;

    $heroPath = public_path('images/hero-skm.jpg');
    $hasHeroImg = file_exists($heroPath);
    $heroBg = asset('images/hero-skm.jpg');

    $today = now()->format('Y-m-d');
@endphp

<div class="sa-dashboard-v2 sa-dashboard-v2-compact">
    <div id="saDashboardMarker" class="d-none"></div>

    <div class="sa-dashboard-wrap">

        {{-- HERO --}}
        <div
            @class(['ikm-hero', 'sa-hero', 'no-img' => !$hasHeroImg])
            @style([
                "background-image: url($heroBg)" => $hasHeroImg,
            ])
        >
            <div class="ikm-hero-overlay"></div>

            <div class="ikm-hero-content">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                    <div>
                        <div class="sa-hero-kicker">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard Super Admin
                        </div>

                        <h2 class="sa-hero-title mb-2">Ringkasan Kinerja Survei</h2>

                        <div id="saDashboardError" class="small text-warning mt-2"></div>
                        <div id="saPublicSettingMessage" class="small text-info mt-2"></div>
                    </div>

                    {{-- FILTER PERIODE --}}
                    <div class="sa-filter-chip d-flex align-items-center gap-2">
                        <span class="small text-white-50 d-none d-sm-inline">Periode</span>

                        <select id="saPeriodeSelect" name="periode" class="form-select form-select-sm">
                            <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="triwulan" {{ $periode === 'triwulan' ? 'selected' : '' }}>Triwulan</option>
                        </select>
                    </div>
                </div>

                <div class="row align-items-center mt-4 g-4">
                    <div class="col-lg-5 sa-score-col">
                        <div class="sa-score-group">
                            <div class="sa-score-wrap">
                                <div class="sa-score-ring" style="--p: {{ $p }};"></div>

                                <div class="sa-score-center">
                                    <div class="score"><span id="saSkorIKM">—</span></div>
                                    <div class="label">Skor IKM</div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 flex-wrap mt-3 sa-score-btn-row">
                                <a href="#" class="btn sa-btn-brand">Lihat Laporan Lengkap</a>
                                <a href="#detail-instansi" class="btn btn-outline-light rounded-pill px-4">Detail Instansi</a>
                            </div>

                            <div class="small mt-3 text-white-50 sa-score-updated">
                                Update terakhir: <span id="saUpdatedAt" class="text-white fw-semibold">—</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="sa-kpi-split">
                            <div class="sa-kpi-col">
                                <div class="sa-glass sa-glass-sm">
                                    <div class="t">Total Survei Dikirim</div>
                                    <div class="v"><span id="saTotalSurvei">—</span></div>
                                </div>

                                <div class="sa-glass sa-glass-sm">
                                    <div class="t">Total Responden</div>
                                    <div class="v"><span id="saTotalResponden">—</span></div>
                                </div>
                            </div>

                            <div class="sa-kpi-col sa-kpi-col-main">
                                <div class="sa-glass sa-glass-lg">
                                    <div class="t">Periode Aktif</div>
                                    <div class="v text-capitalize"><span id="saPeriodeAktif">{{ $periode }}</span></div>
                                    <div class="sa-mini-note">
                                        Periode data yang sedang ditampilkan pada dashboard
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PENGATURAN PUBLIKASI --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="sa-public-card sa-public-card-polished">
                    <div class="sa-public-top">
                        <div class="sa-public-left">
                            <div class="sa-section-kicker">Pengaturan Dashboard Publik</div>
                            <div class="sa-section-title mb-1">Publikasikan Filter ke Dashboard Masyarakat</div>
                        </div>

                        <div class="sa-public-right">
                            <div class="sa-public-action-stack">
                                <label class="sa-switch-card" for="saSyncPublic">
                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input" type="checkbox" id="saSyncPublic">
                                    </div>
                                    <div class="sa-switch-text">
                                        <div class="sa-switch-title">Sinkronkan ke Dashboard Masyarakat</div>
                                        <div class="sa-switch-sub">Aktifkan agar filter periode tampil di dashboard publik</div>
                                    </div>
                                </label>

                                <button id="saSavePublicSettingBtn" type="button" class="btn sa-btn-report sa-btn-public-save">
                                    <i class="bi bi-megaphone me-2"></i>
                                    Simpan Pengaturan
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sa-public-divider"></div>

                    <div class="sa-public-meta-grid">
                        <div class="sa-public-meta-item">
                            <div class="sa-public-meta-label">Status Publik</div>
                            <div class="sa-public-meta-value" id="saPublicStatus">Belum dipublikasikan</div>
                        </div>

                        <div class="sa-public-meta-item">
                            <div class="sa-public-meta-label">Periode Publik</div>
                            <div class="sa-public-meta-value text-capitalize" id="saPublicPeriode">-</div>
                        </div>

                        <div class="sa-public-meta-item sa-public-meta-item-wide">
                            <div class="sa-public-meta-label">Terakhir Dipublikasikan</div>
                            <div class="sa-public-meta-value" id="saPublicPublishedAt">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD GRAFIK --}}
        <div class="row mt-4 g-4 sa-chart-row-compact">
            <div class="col-12 col-xl-4">
                <div class="sa-card-clean h-100">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Peringkat Kinerja Instansi</div>
                                <div class="sa-section-title">Nilai IKM Antar Instansi</div>
                                <div class="sa-chart-note">Menampilkan 10 instansi teratas</div>
                            </div>
                        </div>

                        <div class="sa-chart-box sa-chart-box-compact" id="saChartBoxIkmInstansi">
                            <canvas id="saChartIkmInstansi"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="sa-card-clean h-100">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Tren Kinerja</div>
                                <div class="sa-section-title">Tren Nilai IKM per Periode</div>
                                <div class="sa-chart-note">Sesuai periode aktif yang dipilih</div>
                            </div>
                        </div>

                        <div class="sa-chart-box sa-chart-box-compact" id="saChartBoxTrendIkm">
                            <canvas id="saChartTrendIkm"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="sa-card-clean h-100">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Volume Partisipasi</div>
                                <div class="sa-section-title">Jumlah Responden per Instansi</div>
                                <div class="sa-chart-note">Menampilkan 10 instansi teratas</div>
                            </div>
                        </div>

                        <div class="sa-chart-box sa-chart-box-compact" id="saChartBoxRespondenInstansi">
                            <canvas id="saChartRespondenInstansi"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL DETAIL --}}
        <div class="row mt-4" id="detail-instansi">
            <div class="col-12">
                <div class="sa-card-clean">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Detail Kinerja Tiap Instansi</div>
                                <div class="sa-section-title">Daftar Instansi</div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table sa-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 56px;">No</th>
                                        <th>Nama Instansi</th>
                                        <th style="width: 130px;">Nilai IKM</th>
                                        <th style="width: 130px;">Total Survei</th>
                                        <th style="width: 130px;">Status</th>
                                        <th style="width: 140px;">Responden</th>
                                        <th style="width: 140px;">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody id="saTableInstansiBody">
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Memuat data...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- CARD BUAT LAPORAN --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="sa-card-clean">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Unduh Laporan</div>
                                <div class="sa-section-title">Buat Laporan</div>
                            </div>
                        </div>

                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-lg-3">
                                <label for="saReportStartDate" class="form-label fw-semibold">Tanggal Awal</label>
                                <input type="date" id="saReportStartDate" class="form-control" max="{{ $today }}">
                            </div>

                            <div class="col-12 col-lg-3">
                                <label for="saReportEndDate" class="form-label fw-semibold">Tanggal Akhir</label>
                                <input type="date" id="saReportEndDate" class="form-control" max="{{ $today }}">
                            </div>

                            <div class="col-12 col-md-4 col-lg-2">
                                <label for="saExportFormat" class="form-label fw-semibold">Format</label>
                                <select id="saExportFormat" class="form-select">
                                    <option value="pdf">PDF</option>
                                    <option value="xlsx">XLSX</option>
                                    <option value="csv">CSV</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-4 col-lg-2">
                                <label class="form-label fw-semibold d-none d-md-block">&nbsp;</label>
                                <button id="saReportResetBtn" type="button" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                                    Reset
                                </button>
                            </div>

                            <div class="col-12 col-md-4 col-lg-2">
                                <label class="form-label fw-semibold d-none d-md-block">&nbsp;</label>
                                <button id="saExportBtn" type="button" class="btn sa-btn-report w-100">
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    Buat Laporan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- MODAL RINGKASAN RESPONDEN --}}
<div class="modal fade" id="saRespondenModal" tabindex="-1" aria-labelledby="saRespondenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="saRespondenModalLabel">Ringkasan Responden</h5>
                    <div class="text-muted small mt-1" id="saRespondenModalSubtext">Memuat data...</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <div class="row g-3 mb-4">
                    <div class="col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <div class="text-muted small mb-1">Total Responden</div>
                                <div class="fs-3 fw-bold text-dark" id="saModalTotalResponden">0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Distribusi Usia</h6>
                                <div id="saDistribusiUsia"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Distribusi Jenis Kelamin</h6>
                                <div id="saDistribusiGender"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Distribusi Pendidikan</h6>
                                <div id="saDistribusiPendidikan"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Distribusi Pekerjaan</h6>
                                <div id="saDistribusiPekerjaan"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Distribusi Alamat</h6>
                                <div id="saDistribusiAlamat"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DOWNLOAD BERHASIL --}}
<div class="modal fade modal-modern" id="saDownloadSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content rounded-4 border-0 shadow-sm">
            <div class="modal-header border-0 pb-1 px-4 pt-4">
                <h5 class="modal-title fw-bold mb-0" style="font-size: 1.75rem;">Download Berhasil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body text-center px-4 pt-2 pb-2">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                </div>

                <p class="mb-0 text-muted" id="saDownloadSuccessText" style="font-size: 1rem;">
                    Laporan berhasil didownload.
                </p>
            </div>

            <div class="modal-footer border-0 justify-content-center pt-2 pb-4">
                <button type="button" class="btn btn-primary px-4 py-2" data-bs-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL ALERT / VALIDASI --}}
<div class="modal fade modal-modern" id="saAlertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 320px;">
        <div class="modal-content rounded-4 border-0 shadow-sm">
            <div class="modal-header border-0 px-3 pt-3 pb-0 justify-content-end">
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body text-center px-4 pt-1 pb-2">
                <div class="mb-3">
                    <i id="saAlertModalIcon" class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 2.25rem;"></i>
                </div>

                <p class="mb-0 text-muted" id="saAlertModalText" style="font-size: 0.95rem;">
                    Pesan notifikasi akan tampil di sini.
                </p>
            </div>

            <div class="modal-footer border-0 justify-content-center pt-2 pb-3">
                <button type="button" class="btn btn-primary px-4 py-2" data-bs-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const marker = document.getElementById('saDashboardMarker');
    if (!marker) return;

    const periodeSelect = document.getElementById('saPeriodeSelect');
    const errorBox = document.getElementById('saDashboardError');
    const exportBtn = document.getElementById('saExportBtn');
    const exportFormat = document.getElementById('saExportFormat');
    const reportStartDateEl = document.getElementById('saReportStartDate');
    const reportEndDateEl = document.getElementById('saReportEndDate');
    const reportResetBtn = document.getElementById('saReportResetBtn');

    const syncPublicEl = document.getElementById('saSyncPublic');
    const savePublicBtn = document.getElementById('saSavePublicSettingBtn');
    const publicStatusEl = document.getElementById('saPublicStatus');
    const publicPeriodeEl = document.getElementById('saPublicPeriode');
    const publicPublishedAtEl = document.getElementById('saPublicPublishedAt');
    const publicMsgEl = document.getElementById('saPublicSettingMessage');

    const saDownloadSuccessModalEl = document.getElementById('saDownloadSuccessModal');
    const saDownloadSuccessText = document.getElementById('saDownloadSuccessText');
    const saDownloadSuccessModal = saDownloadSuccessModalEl ? new bootstrap.Modal(saDownloadSuccessModalEl) : null;

    const saAlertModalEl = document.getElementById('saAlertModal');
    const saAlertModalText = document.getElementById('saAlertModalText');
    const saAlertModalIcon = document.getElementById('saAlertModalIcon');
    const saAlertModal = saAlertModalEl ? new bootstrap.Modal(saAlertModalEl) : null;

    let ikmInstansiChart = null;
    let trendIkmChart = null;
    let respondenInstansiChart = null;
    let activeController = null;
    let latestRequestId = 0;

    // Tambahan: tanggal hari ini untuk pembatasan tanggal laporan
    const today = '{{ $today }}';

    function formatDateTime(value) {
        if (!value) return '-';

        const d = new Date(value);
        if (Number.isNaN(d.getTime())) return value;

        return d.toLocaleString('id-ID', {
            dateStyle: 'long',
            timeStyle: 'short'
        }) + ' WITA';
    }

    function showAlertModal(message, type = 'warning') {
        if (!saAlertModal) {
            alert(message);
            return;
        }

        if (saAlertModalText) {
            saAlertModalText.textContent = message;
        }

        if (saAlertModalIcon) {
            saAlertModalIcon.className = 'bi';

            if (type === 'error') {
                saAlertModalIcon.classList.add('bi-x-circle-fill', 'text-danger');
            } else if (type === 'success') {
                saAlertModalIcon.classList.add('bi-check-circle-fill', 'text-success');
            } else {
                saAlertModalIcon.classList.add('bi-exclamation-triangle-fill', 'text-warning');
            }
        }

        saAlertModal.show();
    }

    function setDateMaxLimit() {
        if (reportStartDateEl) {
            reportStartDateEl.setAttribute('max', today);
        }

        if (reportEndDateEl) {
            reportEndDateEl.setAttribute('max', today);
        }
    }

    function validateFutureDate(inputEl, label) {
        if (!inputEl) return true;

        const value = inputEl.value?.trim() || '';

        if (!value) return true;

        if (value > today) {
            inputEl.value = '';
            showAlertModal(`${label} tidak boleh melebihi tanggal hari ini.`, 'warning');
            inputEl.focus();
            return false;
        }

        return true;
    }

    function renderEmptyState(containerId, message) {
        const box = document.getElementById(containerId);
        if (!box) return;

        box.innerHTML = `
            <div class="d-flex align-items-center justify-content-center h-100 text-muted fw-semibold text-center px-3">
                ${message}
            </div>
        `;
    }

    function resetCanvas(containerId, canvasId) {
        const box = document.getElementById(containerId);
        if (!box) return null;

        box.innerHTML = `<canvas id="${canvasId}"></canvas>`;
        return document.getElementById(canvasId);
    }

    function renderDistribusiList(containerId, items, totalResponden = 0) {
        const el = document.getElementById(containerId);
        if (!el) return;

        if (!items || items.length === 0) {
            el.innerHTML = `<div class="text-muted small">Belum ada data</div>`;
            return;
        }

        el.innerHTML = items.map(item => {
            const total = Number(item.total ?? 0);
            const persen = totalResponden > 0 ? ((total / totalResponden) * 100).toFixed(1) : 0;

            return `
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-1">
                        <span class="fw-semibold text-dark">${item.label ?? '-'}</span>
                        <span class="text-muted small text-end">${total} orang (${persen}%)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div
                            class="progress-bar"
                            role="progressbar"
                            style="width: ${persen}%;"
                            aria-valuenow="${persen}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                        ></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function getFilenameFromDisposition(disposition, fallback = 'laporan_super_admin') {
        if (!disposition) return fallback;

        const utf8Match = disposition.match(/filename\*=UTF-8''([^;]+)/i);
        if (utf8Match && utf8Match[1]) {
            return decodeURIComponent(utf8Match[1]);
        }

        const asciiMatch = disposition.match(/filename="?([^"]+)"?/i);
        if (asciiMatch && asciiMatch[1]) {
            return asciiMatch[1];
        }

        return fallback;
    }

    async function loadPublicSetting() {
        try {
            const res = await fetch('/api/super-admin/dashboard/public-setting', {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();
            const d = json.data || {};

            if (syncPublicEl) {
                syncPublicEl.checked = !!d.is_public_sync;
            }

            if (publicStatusEl) {
                publicStatusEl.textContent = d.is_public_sync ? 'Tersinkron ke masyarakat' : 'Hanya untuk Super Admin';
            }

            if (publicPeriodeEl) {
                publicPeriodeEl.textContent = d.public_periode ?? '-';
            }

            if (publicPublishedAtEl) {
                publicPublishedAtEl.textContent = formatDateTime(d.published_at);
            }
        } catch (error) {
            console.error('[PUBLIC SETTING LOAD ERROR]', error);
            if (publicMsgEl) {
                publicMsgEl.textContent = 'Gagal memuat pengaturan publik.';
            }
        }
    }

    async function savePublicSetting() {
        try {
            if (publicMsgEl) {
                publicMsgEl.textContent = 'Menyimpan pengaturan...';
            }

            const payload = {
                public_periode: periodeSelect?.value || 'bulanan',
                is_public_sync: !!syncPublicEl?.checked
            };

            const res = await fetch('/api/super-admin/dashboard/public-setting', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(payload)
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();
            const d = json.data || {};

            if (publicStatusEl) {
                publicStatusEl.textContent = d.is_public_sync ? 'Tersinkron ke masyarakat' : 'Hanya untuk Super Admin';
            }

            if (publicPeriodeEl) {
                publicPeriodeEl.textContent = d.public_periode ?? '-';
            }

            if (publicPublishedAtEl) {
                publicPublishedAtEl.textContent = formatDateTime(d.published_at);
            }

            if (publicMsgEl) {
                publicMsgEl.textContent = json.message || 'Pengaturan berhasil disimpan.';
            }
        } catch (error) {
            console.error('[PUBLIC SETTING SAVE ERROR]', error);
            if (publicMsgEl) {
                publicMsgEl.textContent = 'Gagal menyimpan pengaturan publik.';
            }
        }
    }

    async function loadRespondenInstansi(idInstansi, namaInstansi) {
        const modalEl = document.getElementById('saRespondenModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        const modalTitle = document.getElementById('saRespondenModalLabel');
        const modalSubtext = document.getElementById('saRespondenModalSubtext');
        const totalRespondenEl = document.getElementById('saModalTotalResponden');

        if (modalTitle) {
            modalTitle.textContent = `Ringkasan Responden - ${namaInstansi}`;
        }

        if (modalSubtext) {
            modalSubtext.textContent = 'Memuat data...';
        }

        if (totalRespondenEl) {
            totalRespondenEl.textContent = '0';
        }

        document.getElementById('saDistribusiUsia').innerHTML = '<div class="text-muted small">Memuat...</div>';
        document.getElementById('saDistribusiGender').innerHTML = '<div class="text-muted small">Memuat...</div>';
        document.getElementById('saDistribusiPendidikan').innerHTML = '<div class="text-muted small">Memuat...</div>';
        document.getElementById('saDistribusiPekerjaan').innerHTML = '<div class="text-muted small">Memuat...</div>';
        document.getElementById('saDistribusiAlamat').innerHTML = '<div class="text-muted small">Memuat...</div>';

        modal.show();

        try {
            const periode = periodeSelect?.value || 'bulanan';
            const res = await fetch(`/api/super-admin/dashboard/responden-instansi/${idInstansi}?periode=${encodeURIComponent(periode)}`, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();
            const d = json.data || {};
            const distribusi = d.distribusi || {};
            const totalResponden = Number(d.total_responden ?? 0);

            if (modalSubtext) {
                modalSubtext.textContent = `Ringkasan umum responden untuk ${d.instansi?.nama_instansi ?? namaInstansi}`;
            }

            if (totalRespondenEl) {
                totalRespondenEl.textContent = totalResponden;
            }

            renderDistribusiList('saDistribusiUsia', distribusi.usia || [], totalResponden);
            renderDistribusiList('saDistribusiGender', distribusi.jenis_kelamin || [], totalResponden);
            renderDistribusiList('saDistribusiPendidikan', distribusi.pendidikan || [], totalResponden);
            renderDistribusiList('saDistribusiPekerjaan', distribusi.pekerjaan || [], totalResponden);
            renderDistribusiList('saDistribusiAlamat', distribusi.alamat || [], totalResponden);
        } catch (error) {
            console.error('[RESPONDEN INSTANSI ERROR]', error);

            if (modalSubtext) {
                modalSubtext.textContent = 'Gagal memuat data responden.';
            }

            document.getElementById('saDistribusiUsia').innerHTML = '<div class="text-danger small">Gagal memuat data</div>';
            document.getElementById('saDistribusiGender').innerHTML = '<div class="text-danger small">Gagal memuat data</div>';
            document.getElementById('saDistribusiPendidikan').innerHTML = '<div class="text-danger small">Gagal memuat data</div>';
            document.getElementById('saDistribusiPekerjaan').innerHTML = '<div class="text-danger small">Gagal memuat data</div>';
            document.getElementById('saDistribusiAlamat').innerHTML = '<div class="text-danger small">Gagal memuat data</div>';
        }
    }

    async function loadDashboard() {
        if (!periodeSelect) return;

        const requestId = ++latestRequestId;
        const periode = periodeSelect.value;

        try {
            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();

            const url = `/api/super-admin/dashboard?periode=${encodeURIComponent(periode)}`;

            const res = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                },
                signal: activeController.signal
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();

            if (requestId !== latestRequestId) {
                return;
            }

            const d = json.data || {};
            const cards = d.cards || {};

            const totalSurveiEl = document.getElementById('saTotalSurvei');
            const totalRespondenEl = document.getElementById('saTotalResponden');
            const periodeAktifEl = document.getElementById('saPeriodeAktif');
            const skorIkmEl = document.getElementById('saSkorIKM');
            const updatedAtEl = document.getElementById('saUpdatedAt');
            const ring = document.querySelector('.sa-dashboard-v2 .sa-score-ring');
            const tbody = document.getElementById('saTableInstansiBody');

            if (totalSurveiEl) totalSurveiEl.textContent = cards.total_survei ?? 0;
            if (totalRespondenEl) totalRespondenEl.textContent = cards.total_responden ?? 0;
            if (periodeAktifEl) periodeAktifEl.textContent = d.periode ?? periode;
            if (skorIkmEl) skorIkmEl.textContent = Number(cards.rata_rata_nilai ?? 0).toFixed(2);
            if (updatedAtEl) updatedAtEl.textContent = new Date().toLocaleString('id-ID');

            if (ring) {
                const persen = Math.min(Number(cards.rata_rata_nilai ?? 0), 100);
                ring.style.setProperty('--p', persen);
            }

            if (ikmInstansiChart) {
                ikmInstansiChart.destroy();
                ikmInstansiChart = null;
            }
            if (trendIkmChart) {
                trendIkmChart.destroy();
                trendIkmChart = null;
            }
            if (respondenInstansiChart) {
                respondenInstansiChart.destroy();
                respondenInstansiChart = null;
            }

            const ikmInstansiTop10 = (d.ikm_antar_instansi || []).slice(0, 10);
            const ikmInstansiLabels = ikmInstansiTop10.map(item => item.nama_instansi ?? '-');
            const ikmInstansiValues = ikmInstansiTop10.map(item => Number(item.rata_nilai ?? 0));

            const trendIkmLabels = (d.tren_ikm || []).map(item => item.label ?? '-');
            const trendIkmValues = (d.tren_ikm || []).map(item => Number(item.nilai_ikm ?? 0));

            const respondenTop10 = (d.responden_per_instansi || []).slice(0, 10);
            const respondenLabels = respondenTop10.map(item => item.nama_instansi ?? '-');
            const respondenValues = respondenTop10.map(item => Number(item.total_responden ?? 0));

            const ikmInstansiCanvas = resetCanvas('saChartBoxIkmInstansi', 'saChartIkmInstansi');
            const trendIkmCanvas = resetCanvas('saChartBoxTrendIkm', 'saChartTrendIkm');
            const respondenInstansiCanvas = resetCanvas('saChartBoxRespondenInstansi', 'saChartRespondenInstansi');

            if (!ikmInstansiLabels.length || !ikmInstansiValues.length) {
                renderEmptyState('saChartBoxIkmInstansi', 'Belum ada data nilai IKM antar instansi');
            } else if (ikmInstansiCanvas && typeof Chart !== 'undefined') {
                ikmInstansiChart = new Chart(ikmInstansiCanvas, {
                    type: 'bar',
                    data: {
                        labels: ikmInstansiLabels,
                        datasets: [{
                            label: 'Nilai IKM',
                            data: ikmInstansiValues,
                            backgroundColor: 'rgba(37, 99, 235, 0.85)',
                            borderColor: '#2563eb',
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false,
                            barThickness: 18
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    boxWidth: 12,
                                    color: '#334155',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        return ` Nilai IKM: ${Number(context.raw).toFixed(2)}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.12)',
                                    drawBorder: false
                                }
                            },
                            y: {
                                ticks: {
                                    color: '#334155',
                                    autoSkip: false,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            if (!trendIkmLabels.length || !trendIkmValues.length) {
                renderEmptyState('saChartBoxTrendIkm', 'Belum ada data tren IKM untuk periode ini');
            } else if (trendIkmCanvas && typeof Chart !== 'undefined') {
                trendIkmChart = new Chart(trendIkmCanvas, {
                    type: 'line',
                    data: {
                        labels: trendIkmLabels,
                        datasets: [{
                            label: 'Tren Nilai IKM',
                            data: trendIkmValues,
                            tension: 0.35,
                            fill: true,
                            borderWidth: 2.5,
                            borderColor: '#06b6d4',
                            backgroundColor: 'rgba(6, 182, 212, 0.12)',
                            pointBackgroundColor: '#06b6d4',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    boxWidth: 12,
                                    color: '#334155',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        return ` Nilai IKM: ${Number(context.raw).toFixed(2)}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.10)',
                                    drawBorder: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.12)',
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            if (!respondenLabels.length || !respondenValues.length) {
                renderEmptyState('saChartBoxRespondenInstansi', 'Belum ada data responden per instansi');
            } else if (respondenInstansiCanvas && typeof Chart !== 'undefined') {
                respondenInstansiChart = new Chart(respondenInstansiCanvas, {
                    type: 'bar',
                    data: {
                        labels: respondenLabels,
                        datasets: [{
                            label: 'Jumlah Responden',
                            data: respondenValues,
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderColor: '#10b981',
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false,
                            barThickness: 18
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    boxWidth: 12,
                                    color: '#334155',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        return ` Jumlah Responden: ${context.raw}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#64748b',
                                    precision: 0,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.12)',
                                    drawBorder: false
                                }
                            },
                            y: {
                                ticks: {
                                    color: '#334155',
                                    autoSkip: false,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            if (tbody) {
                tbody.innerHTML = '';

                if (!d.top_instansi || d.top_instansi.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada data
                            </td>
                        </tr>
                    `;
                } else {
                    d.top_instansi.forEach((row, i) => {
                        const nilai = Number(row.rata_nilai ?? 0).toFixed(2);
                        const statusClass = (row.total_survei ?? 0) > 0 ? 'sa-soft-badge' : 'sa-soft-badge warn';
                        const statusText = (row.total_survei ?? 0) > 0 ? 'Aktif' : 'Belum Aktif';

                        tbody.innerHTML += `
                            <tr>
                                <td><span class="sa-rank-badge">${i + 1}</span></td>
                                <td>
                                    <div class="sa-instansi-name">${row.nama_instansi ?? '-'}</div>
                                </td>
                                <td><span class="sa-ikm-pill">${nilai}</span></td>
                                <td>${row.total_survei ?? 0}</td>
                                <td><span class="${statusClass}">${statusText}</span></td>
                                <td>${row.responden ?? 0}</td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary sa-btn-lihat-responden"
                                        data-id="${row.id_instansi ?? ''}"
                                        data-nama="${row.nama_instansi ?? '-'}"
                                    >
                                        <i class="bi bi-people me-1"></i>
                                        Lihat
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }
            }

            if (errorBox) errorBox.textContent = '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('[DASHBOARD ERROR]', error);
            if (errorBox) errorBox.textContent = 'Gagal memuat data dashboard.';
        }
    }

    loadDashboard();
    loadPublicSetting();
    setDateMaxLimit();

    reportStartDateEl?.addEventListener('change', () => {
        validateFutureDate(reportStartDateEl, 'Tanggal awal');
    });

    reportEndDateEl?.addEventListener('change', () => {
        validateFutureDate(reportEndDateEl, 'Tanggal akhir');
    });

    periodeSelect?.addEventListener('change', () => {
        const periode = periodeSelect.value;

        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('periode', periode);
        window.history.replaceState({}, '', currentUrl);

        loadDashboard();
    });

    savePublicBtn?.addEventListener('click', savePublicSetting);

    reportResetBtn?.addEventListener('click', () => {
        if (reportStartDateEl) reportStartDateEl.value = '';
        if (reportEndDateEl) reportEndDateEl.value = '';
        if (exportFormat) exportFormat.value = 'pdf';
        setDateMaxLimit();
    });

    exportBtn?.addEventListener('click', async () => {
        const startDate = reportStartDateEl?.value?.trim() || '';
        const endDate = reportEndDateEl?.value?.trim() || '';
        const format = exportFormat?.value || 'pdf';

        if (!startDate) {
            showAlertModal('Tanggal awal wajib diisi.', 'warning');
            reportStartDateEl?.focus();
            return;
        }

        if (!endDate) {
            showAlertModal('Tanggal akhir wajib diisi.', 'warning');
            reportEndDateEl?.focus();
            return;
        }

        if (startDate > today) {
            showAlertModal('Tanggal awal tidak boleh melebihi tanggal hari ini.', 'warning');
            reportStartDateEl.value = '';
            reportStartDateEl?.focus();
            return;
        }

        if (endDate > today) {
            showAlertModal('Tanggal akhir tidak boleh melebihi tanggal hari ini.', 'warning');
            reportEndDateEl.value = '';
            reportEndDateEl?.focus();
            return;
        }

        if (startDate > endDate) {
            showAlertModal('Tanggal awal tidak boleh lebih besar dari tanggal akhir.', 'warning');
            reportStartDateEl?.focus();
            return;
        }

        const params = new URLSearchParams({
            format,
            start_date: startDate,
            end_date: endDate,
        });

        const url = `/api/super-admin/laporan/export?${params.toString()}`;

        const originalText = exportBtn.innerHTML;
        exportBtn.disabled = true;
        exportBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Memproses...';

        try {
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': '*/*'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mendownload laporan.');
            }

            const blob = await response.blob();

            if (!blob || blob.size === 0) {
                throw new Error('File laporan kosong atau gagal dibuat.');
            }

            const disposition = response.headers.get('Content-Disposition');
            const ext = format === 'pdf' ? 'pdf' : format;
            const fallbackName = `laporan_super_admin_${startDate}_sd_${endDate}.${ext}`;
            const filename = getFilenameFromDisposition(disposition, fallbackName);

            const blobUrl = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.URL.revokeObjectURL(blobUrl);

            if (saDownloadSuccessText) {
                saDownloadSuccessText.textContent = `Laporan periode ${startDate} s/d ${endDate} berhasil didownload.`;
            }

            if (saDownloadSuccessModal) {
                saDownloadSuccessModal.show();
            } else {
                showAlertModal('Laporan berhasil didownload.', 'success');
            }
        } catch (error) {
            console.error(error);
            showAlertModal(error.message || 'Terjadi kesalahan saat mendownload laporan.', 'error');
        } finally {
            exportBtn.disabled = false;
            exportBtn.innerHTML = originalText;
        }
    });

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.sa-btn-lihat-responden');
        if (!btn) return;

        const idInstansi = btn.getAttribute('data-id');
        const namaInstansi = btn.getAttribute('data-nama') || '-';

        if (!idInstansi) {
            console.warn('id_instansi tidak ditemukan pada data tombol.');
            return;
        }

        loadRespondenInstansi(idInstansi, namaInstansi);
    });
});
</script>
@endpush