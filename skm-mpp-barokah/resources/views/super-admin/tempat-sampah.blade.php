@extends('layouts.super-admin')

@section('title', 'Arsip Data Terhapus')
@section('page-title', 'Arsip Data Terhapus')

@section('content')
@php
    $instansiTrash   = collect($instansiTrash ?? []);
    $layananTrash    = collect($layananTrash ?? []);
    $pertanyaanTrash = collect($pertanyaanTrash ?? []);
    $penggunaTrash   = collect($penggunaTrash ?? []);

    $retentionDays = $retentionDays ?? config('app.trash_retention_days', 30);

    $stats = [
        'instansi'   => $instansiTrash->count(),
        'layanan'    => $layananTrash->count(),
        'pertanyaan' => $pertanyaanTrash->count(),
        'pengguna'   => $penggunaTrash->count(),
    ];
@endphp

<div class="container-fluid sa-trash-page">
    {{-- HEADER HERO --}}
    <div class="card border-0 shadow-sm mb-4 sa-page-hero sa-trash-hero">
        <div class="card-body">
            <div class="sa-page-hero-inner">
                <div class="sa-page-hero-left">
                    <div class="sa-page-hero-badge">
                        <i class="bi bi-archive me-2"></i>
                        Manajemen Arsip Data Terhapus
                    </div>
                    <h1 class="sa-page-hero-title">Arsip Data Terhapus</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm sa-stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sa-stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <div class="sa-stat-label">Total Instansi</div>
                            <div class="sa-stat-value" id="statInstansi">{{ $stats['instansi'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm sa-stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sa-stat-icon bg-info-subtle text-info">
                            <i class="bi bi-list-ul"></i>
                        </div>
                        <div>
                            <div class="sa-stat-label">Total Layanan</div>
                            <div class="sa-stat-value" id="statLayanan">{{ $stats['layanan'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm sa-stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sa-stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-ui-checks-grid"></i>
                        </div>
                        <div>
                            <div class="sa-stat-label">Total Pertanyaan</div>
                            <div class="sa-stat-value" id="statPertanyaan">{{ $stats['pertanyaan'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm sa-stat-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sa-stat-icon bg-success-subtle text-success">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <div class="sa-stat-label">Total Pengguna</div>
                            <div class="sa-stat-value" id="statPengguna">{{ $stats['pengguna'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel Filter + Tabs --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3">
                <div>
                    <h5 class="mb-1 fw-bold">Data Terhapus</h5>
                    <p class="text-muted mb-0">
                        Arsip data akan otomatis dihapus permanen setelah {{ $retentionDays }} hari.
                    </p>
                </div>

                <div class="sa-search-form">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input
                            type="text"
                            id="trashSearchInput"
                            class="form-control border-start-0"
                            placeholder="Cari data di arsip data terhapus..."
                            autocomplete="off"
                        >
                    </div>
                </div>
            </div>

            <div class="sa-tab-wrapper">
                <button type="button" class="sa-tab-btn active" data-trash-tab="instansi">
                    <i class="bi bi-building me-2"></i>
                    Instansi
                </button>

                <button type="button" class="sa-tab-btn" data-trash-tab="layanan">
                    <i class="bi bi-list-ul me-2"></i>
                    Layanan
                </button>

                <button type="button" class="sa-tab-btn" data-trash-tab="pertanyaan">
                    <i class="bi bi-ui-checks-grid me-2"></i>
                    Pertanyaan
                </button>

                <button type="button" class="sa-tab-btn" data-trash-tab="pengguna">
                    <i class="bi bi-people me-2"></i>
                    Pengguna
                </button>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    <div id="trashAlert" class="alert d-none" role="alert"></div>

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <div>
                    <h5 class="mb-1 fw-bold" id="tableTitle">Daftar Instansi</h5>
                    <small class="text-muted">
                        Total data: <span id="tableTotal">0</span>
                    </small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0 sa-trash-table">
                    <thead id="trashTableHead"></thead>
                    <tbody id="trashTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Pulihkan --}}
<div class="modal fade" id="restoreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered sa-trash-confirm-modal">
        <div class="modal-content">
            <button type="button"
                    class="sa-trash-confirm-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="sa-trash-confirm-body">
                <div class="sa-trash-confirm-label text-success">
                    KONFIRMASI
                </div>

                <h4 class="sa-trash-confirm-title">
                    Pulihkan Data
                </h4>

                <div class="sa-trash-confirm-message sa-trash-confirm-message-success">
                    Apakah Anda yakin ingin memulihkan data ini?
                </div>

                <div class="sa-trash-confirm-actions">
                    <button type="button"
                            class="btn sa-trash-btn-cancel"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="button"
                            class="btn sa-trash-btn-success"
                            id="confirmRestoreBtn">
                        Ya, Pulihkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Hapus Permanen --}}
<div class="modal fade" id="forceDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered sa-trash-confirm-modal">
        <div class="modal-content">
            <button type="button"
                    class="sa-trash-confirm-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="sa-trash-confirm-body">
                <div class="sa-trash-confirm-label text-danger">
                    KONFIRMASI
                </div>

                <h4 class="sa-trash-confirm-title">
                    Hapus Permanen
                </h4>

                <div class="sa-trash-confirm-message sa-trash-confirm-message-danger">
                    Data ini akan dihapus permanen dan tidak dapat dipulihkan kembali.
                    Lanjutkan?
                </div>

                <div class="sa-trash-confirm-actions">
                    <button type="button"
                            class="btn sa-trash-btn-cancel"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="button"
                            class="btn sa-trash-btn-danger"
                            id="confirmForceDeleteBtn">
                        Ya, Hapus Permanen
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let activeTab = 'instansi';
    let searchKeyword = '';
    let selectedJenis = null;
    let selectedId = null;

    const retentionDays = @json($retentionDays);

    let trashData = {
        instansi: @json($instansiTrash),
        layanan: @json($layananTrash),
        pertanyaan: @json($pertanyaanTrash),
        pengguna: @json($penggunaTrash),
    };

    const tabLabels = {
        instansi: 'Instansi',
        layanan: 'Layanan',
        pertanyaan: 'Pertanyaan',
        pengguna: 'Pengguna',
    };

    document.addEventListener('DOMContentLoaded', function () {
        renderCurrentTab();

        document.querySelectorAll('[data-trash-tab]').forEach(button => {
            button.addEventListener('click', function () {
                activeTab = this.dataset.trashTab;

                document.querySelectorAll('[data-trash-tab]').forEach(btn => {
                    btn.classList.remove('active');
                });

                this.classList.add('active');
                renderCurrentTab();
            });
        });

        const searchInput = document.getElementById('trashSearchInput');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                searchKeyword = this.value.toLowerCase().trim();
                renderCurrentTab();
            });
        }

        const confirmRestoreBtn = document.getElementById('confirmRestoreBtn');
        const confirmForceDeleteBtn = document.getElementById('confirmForceDeleteBtn');

        if (confirmRestoreBtn) {
            confirmRestoreBtn.addEventListener('click', function () {
                if (selectedJenis && selectedId) {
                    restoreData(selectedJenis, selectedId);
                }
            });
        }

        if (confirmForceDeleteBtn) {
            confirmForceDeleteBtn.addEventListener('click', function () {
                if (selectedJenis && selectedId) {
                    forceDeleteData(selectedJenis, selectedId);
                }
            });
        }
    });

    function renderCurrentTab() {
        const rows = filterRows(trashData[activeTab] || []);

        document.getElementById('tableTitle').textContent = `Daftar ${tabLabels[activeTab]}`;
        document.getElementById('tableTotal').textContent = rows.length;

        renderTableHead();
        renderTableBody(rows);
    }

    function filterRows(rows) {
        if (!searchKeyword) {
            return rows;
        }

        return rows.filter(row => {
            const text = Object.values(row)
                .filter(value => value !== null && value !== undefined)
                .join(' ')
                .toLowerCase();

            return text.includes(searchKeyword);
        });
    }

    function renderTableHead() {
        const thead = document.getElementById('trashTableHead');

        if (activeTab === 'instansi') {
            thead.innerHTML = `
                <tr>
                    <th>Nama Instansi</th>
                    <th>Singkatan</th>
                    <th>Status</th>
                    <th>Dihapus Oleh</th>
                    <th>Tanggal Dihapus</th>
                    <th>Hapus Otomatis</th>
                    <th class="text-end sa-col-action">Aksi</th>
                </tr>
            `;
        } else if (activeTab === 'layanan') {
            thead.innerHTML = `
                <tr>
                    <th>Nama Layanan</th>
                    <th>Instansi</th>
                    <th>Dihapus Oleh</th>
                    <th>Tanggal Dihapus</th>
                    <th>Hapus Otomatis</th>
                    <th class="text-end sa-col-action">Aksi</th>
                </tr>
            `;
        } else if (activeTab === 'pertanyaan') {
            thead.innerHTML = `
                <tr>
                    <th>Pertanyaan</th>
                    <th>Kategori</th>
                    <th>Jenis Jawaban</th>
                    <th>Dihapus Oleh</th>
                    <th>Tanggal Dihapus</th>
                    <th>Hapus Otomatis</th>
                    <th class="text-end sa-col-action">Aksi</th>
                </tr>
            `;
        } else if (activeTab === 'pengguna') {
            thead.innerHTML = `
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dihapus Oleh</th>
                    <th>Tanggal Dihapus</th>
                    <th>Hapus Otomatis</th>
                    <th class="text-end sa-col-action">Aksi</th>
                </tr>
            `;
        }
    }

    function renderTableBody(rows) {
        const tbody = document.getElementById('trashTableBody');

        if (!rows.length) {
            const colspan = activeTab === 'pengguna' ? 8 : 7;

            tbody.innerHTML = `
                <tr>
                    <td colspan="${colspan}" class="text-center py-5">
                        <div class="sa-empty-state">
                            <div class="sa-empty-icon mb-3">
                                <i class="bi bi-inbox"></i>
                            </div>
                            <h6 class="fw-bold mb-2">Belum ada data terhapus</h6>
                            <p class="text-muted mb-0">Data yang dihapus akan muncul di tab ini.</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = rows.map(row => {
            if (activeTab === 'instansi') {
                return `
                    <tr>
                        <td class="fw-semibold">${escapeHtml(row.nama_instansi ?? '-')}</td>
                        <td>${escapeHtml(row.singkatan ?? '-')}</td>
                        <td>${badgeStatus(row.status)}</td>
                        <td>${escapeHtml(row.deleted_by_name ?? row.deleted_by ?? '-')}</td>
                        <td>${formatDate(row.deleted_at)}</td>
                        <td>${retentionBadge(row)}</td>
                        <td class="text-end">${actionDropdown('instansi', row.id_instansi)}</td>
                    </tr>
                `;
            }

            if (activeTab === 'layanan') {
                return `
                    <tr>
                        <td class="fw-semibold">${escapeHtml(row.nama_layanan ?? '-')}</td>
                        <td>${escapeHtml(row.nama_instansi ?? '-')}</td>
                        <td>${escapeHtml(row.deleted_by_name ?? row.deleted_by ?? '-')}</td>
                        <td>${formatDate(row.deleted_at)}</td>
                        <td>${retentionBadge(row)}</td>
                        <td class="text-end">${actionDropdown('layanan', row.id_layanan)}</td>
                    </tr>
                `;
            }

            if (activeTab === 'pertanyaan') {
                return `
                    <tr>
                        <td class="fw-semibold">${escapeHtml(row.teks_pertanyaan ?? '-')}</td>
                        <td>${escapeHtml(row.nama_kategori ?? '-')}</td>
                        <td>${escapeHtml(row.jenis_jawaban ?? '-')}</td>
                        <td>${escapeHtml(row.deleted_by_name ?? row.deleted_by ?? '-')}</td>
                        <td>${formatDate(row.deleted_at)}</td>
                        <td>${retentionBadge(row)}</td>
                        <td class="text-end">${actionDropdown('pertanyaan', row.id_pertanyaan)}</td>
                    </tr>
                `;
            }

            if (activeTab === 'pengguna') {
                return `
                    <tr>
                        <td class="fw-semibold">${escapeHtml(row.nama_lengkap ?? '-')}</td>
                        <td>${escapeHtml(row.username ?? '-')}</td>
                        <td>${escapeHtml(row.email ?? '-')}</td>
                        <td>
                            <span class="badge rounded-pill text-bg-light border">
                                ${escapeHtml(row.role ?? '-')}
                            </span>
                        </td>
                        <td>${escapeHtml(row.deleted_by_name ?? row.deleted_by ?? '-')}</td>
                        <td>${formatDate(row.deleted_at)}</td>
                        <td>${retentionBadge(row)}</td>
                        <td class="text-end">${actionDropdown('pengguna', row.id_pengguna)}</td>
                    </tr>
                `;
            }

            return '';
        }).join('');
    }

    function actionDropdown(jenis, id) {
        return `
            <div class="dropdown sa-action-dropdown">
                <button
                    class="btn sa-action-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    title="Aksi"
                >
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end sa-action-menu">
                    <li>
                        <button type="button" class="dropdown-item" onclick="openRestoreModal('${jenis}', ${id})">
                            <i class="bi bi-arrow-counterclockwise me-2 text-success"></i>
                            Pulihkan
                        </button>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <button type="button" class="dropdown-item text-danger" onclick="openForceDeleteModal('${jenis}', ${id})">
                            <i class="bi bi-trash3 me-2"></i>
                            Hapus Permanen
                        </button>
                    </li>
                </ul>
            </div>
        `;
    }

    function openRestoreModal(jenis, id) {
        selectedJenis = jenis;
        selectedId = id;

        const modal = new bootstrap.Modal(document.getElementById('restoreModal'));
        modal.show();
    }

    function openForceDeleteModal(jenis, id) {
        selectedJenis = jenis;
        selectedId = id;

        const modal = new bootstrap.Modal(document.getElementById('forceDeleteModal'));
        modal.show();
    }

    async function restoreData(jenis, id) {
        await sendAction(`/api/super-admin/tempat-sampah/${jenis}/${id}/restore`, 'POST', 'restoreModal');
    }

    async function forceDeleteData(jenis, id) {
        await sendAction(`/api/super-admin/tempat-sampah/${jenis}/${id}/force-delete`, 'DELETE', 'forceDeleteModal');
    }

    async function sendAction(url, method, modalId) {
        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const result = await response.json();

            closeModal(modalId);

            if (!response.ok || !result.success) {
                showTrashAlert(result.message || 'Aksi gagal diproses.', 'danger');
                return;
            }

            removeRowFromData(selectedJenis, selectedId);
            updateStats();

            selectedJenis = null;
            selectedId = null;

            showTrashAlert(result.message || 'Aksi berhasil diproses.', 'success');
            renderCurrentTab();

        } catch (error) {
            closeModal(modalId);
            showTrashAlert('Terjadi kesalahan saat memproses aksi.', 'danger');
        }
    }

    function removeRowFromData(jenis, id) {
        const keyMap = {
            instansi: 'id_instansi',
            layanan: 'id_layanan',
            pertanyaan: 'id_pertanyaan',
            pengguna: 'id_pengguna',
        };

        const key = keyMap[jenis];

        trashData[jenis] = (trashData[jenis] || []).filter(row => {
            return Number(row[key]) !== Number(id);
        });
    }

    function updateStats() {
        document.getElementById('statInstansi').textContent = trashData.instansi.length;
        document.getElementById('statLayanan').textContent = trashData.layanan.length;
        document.getElementById('statPertanyaan').textContent = trashData.pertanyaan.length;
        document.getElementById('statPengguna').textContent = trashData.pengguna.length;
    }

    function closeModal(modalId) {
        const modalElement = document.getElementById(modalId);
        const modalInstance = bootstrap.Modal.getInstance(modalElement);

        if (modalInstance) {
            modalInstance.hide();
        }
    }

    function showTrashAlert(message, type) {
        const alert = document.getElementById('trashAlert');

        alert.className = `alert alert-${type}`;
        alert.textContent = message;

        setTimeout(() => {
            alert.className = 'alert d-none';
            alert.textContent = '';
        }, 4000);
    }

    function badgeStatus(status) {
        const value = status || '-';

        if (value === 'aktif') {
            return `<span class="badge rounded-pill text-bg-success-subtle text-success border border-success-subtle">Aktif</span>`;
        }

        if (value === 'nonaktif') {
            return `<span class="badge rounded-pill text-bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>`;
        }

        return `<span class="badge rounded-pill text-bg-light border">${escapeHtml(value)}</span>`;
    }

    function retentionBadge(row) {
        const sisaHari = normalizeDaysLeft(row.sisa_hari, row.deleted_at, row.expired_at);
        const expiredAt = row.expired_at ?? getExpiredAtFromDeletedAt(row.deleted_at);

        if (sisaHari === null || expiredAt === null || expiredAt === undefined) {
            return `
                <div class="d-flex flex-column gap-1">
                    <span class="badge rounded-pill text-bg-light border">-</span>
                    <small class="text-muted">Tidak tersedia</small>
                </div>
            `;
        }

        if (sisaHari <= 0) {
            return `
                <div class="d-flex flex-column gap-1">
                    <span class="badge rounded-pill text-bg-danger-subtle text-danger border border-danger-subtle">
                        Segera dihapus
                    </span>
                    <small class="text-muted">${formatDate(expiredAt)}</small>
                </div>
            `;
        }

        if (sisaHari <= 3) {
            return `
                <div class="d-flex flex-column gap-1">
                    <span class="badge rounded-pill text-bg-warning-subtle text-warning border border-warning-subtle">
                        ${escapeHtml(sisaHari)} hari lagi
                    </span>
                    <small class="text-muted">${formatDate(expiredAt)}</small>
                </div>
            `;
        }

        return `
            <div class="d-flex flex-column gap-1">
                <span class="badge rounded-pill text-bg-info-subtle text-info border border-info-subtle">
                    ${escapeHtml(sisaHari)} hari lagi
                </span>
                <small class="text-muted">${formatDate(expiredAt)}</small>
            </div>
        `;
    }

    function normalizeDaysLeft(sisaHari, deletedAt, expiredAt) {
        if (sisaHari !== null && sisaHari !== undefined && sisaHari !== '') {
            const numberValue = Number(sisaHari);

            if (!Number.isNaN(numberValue)) {
                return Math.max(0, Math.ceil(numberValue));
            }
        }

        const expiredDateValue = expiredAt ?? getExpiredAtFromDeletedAt(deletedAt);

        if (!expiredDateValue) {
            return null;
        }

        const expiredDate = new Date(expiredDateValue);

        if (isNaN(expiredDate.getTime())) {
            return null;
        }

        const now = new Date();
        const diffMs = expiredDate.getTime() - now.getTime();

        if (diffMs <= 0) {
            return 0;
        }

        return Math.ceil(diffMs / (1000 * 60 * 60 * 24));
    }

    function getExpiredAtFromDeletedAt(deletedAt) {
        if (!deletedAt) {
            return null;
        }

        const deletedDate = new Date(deletedAt);

        if (isNaN(deletedDate.getTime())) {
            return null;
        }

        deletedDate.setDate(deletedDate.getDate() + Number(retentionDays));

        return deletedDate.toISOString();
    }

    function formatDate(value) {
        if (!value) {
            return '-';
        }

        const date = new Date(value);

        if (isNaN(date.getTime())) {
            return escapeHtml(value);
        }

        return date.toLocaleString('id-ID', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
</script>
@endsection