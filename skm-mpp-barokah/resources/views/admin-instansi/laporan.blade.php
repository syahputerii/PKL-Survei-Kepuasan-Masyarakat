@extends('layouts.admin-instansi')
@section('title', 'Laporan - Admin Instansi')
@section('page_title', 'Laporan')

@section('content')
<div class="admin-laporan ai-report-page">
  <div class="row g-3">

    <div class="col-12">
      <div class="laporan-hero">
        <div class="hero-badge">
          <i class="bi bi-file-earmark-bar-graph-fill"></i>
          Laporan Admin Instansi
        </div>
        <div class="hero-title">Laporan Survei Instansi</div>
      </div>
    </div>

    <div class="col-12">
      <div class="skm-card p-3 wf-soft">
        <div class="wf-title mb-2">Buat Laporan</div>

        <form id="formFilterLaporan" class="row g-3 align-items-end">
          <div class="col-12 col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input
              type="date"
              class="form-control"
              name="start_date"
              id="startDate"
              value="{{ request('start_date') }}"
            >
          </div>

          <div class="col-12 col-md-3">
            <label class="form-label">Tanggal Akhir</label>
            <input
              type="date"
              class="form-control"
              name="end_date"
              id="endDate"
              value="{{ request('end_date') }}"
            >
          </div>

          <div class="col-12 col-md-2">
            <label class="form-label">Format File</label>
            <select class="form-select" name="format" id="selectFormat">
              <option value="pdf">PDF</option>
              <option value="xlsx">XLSX</option>
              <option value="csv">CSV</option>
            </select>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
              <button
                class="btn btn-primary"
                type="submit"
                id="btnTerapkanFilter">
                <i class="bi bi-funnel me-1"></i> Terapkan
              </button>

              <button
                class="btn btn-outline-secondary"
                type="button"
                id="btnResetFilter">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
              </button>

              <button
                class="btn btn-secondary"
                type="button"
                id="btnExport">
                <i class="bi bi-download me-1"></i> Buat Laporan
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="skm-card h-100 wf-kpi kpi-total">
        <div class="kpi-label">Total Responden</div>
        <div class="kpi-value" id="kpiTotalRespondents">0</div>
        <div class="kpi-foot" id="kpiPeriod">Periode: Semua periode</div>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="skm-card h-100 wf-kpi kpi-avg">
        <div class="kpi-label">Rata-rata Nilai IKM</div>
        <div class="kpi-value" id="kpiAvgIkm">0.00</div>
        <div class="kpi-foot" id="kpiCategory">Kategori: Belum ada data</div>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="skm-card h-100 wf-kpi kpi-rate">
        <div class="kpi-label">Tingkat Respon Survei Dikirim</div>
        <div class="kpi-value" id="kpiResponseRate">0.0%</div>
        <div class="kpi-foot" id="kpiSentCount">Dari 0 survei dikirim</div>
      </div>
    </div>

    <div class="col-12 col-lg-7">
      <div class="skm-card p-3 h-100 wf-soft chart-card">
        <div class="section-title mb-1">Kinerja per Jenis Layanan</div>
        <div class="section-subtitle mb-3">Perbandingan nilai IKM berdasarkan masing-masing layanan.</div>
        <div class="laporan-chart-box">
          <canvas id="chartService"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-5">
      <div class="skm-card p-3 h-100 wf-soft chart-card">
        <div class="section-title mb-1">Distribusi Tingkat Kepuasan</div>
        <div class="section-subtitle mb-3">Sebaran tingkat kepuasan responden pada periode terpilih.</div>
        <div class="laporan-chart-box">
          <canvas id="chartSatisfaction"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="skm-card p-3 wf-soft">
        <div class="section-title mb-3">Detail Karakteristik Responden</div>

        <div class="wf-table-toolbar d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
          <div class="left-tools d-flex gap-2 flex-wrap">
            <span class="wf-pill">
              <i class="bi bi-funnel me-1"></i> Filter
            </span>
            <span class="wf-pill" id="tablePeriodPill">
              <i class="bi bi-calendar3 me-1"></i> Semua periode
            </span>
          </div>

          <div class="right-tools d-flex gap-2 align-items-center flex-wrap">
            <input
              type="text"
              class="form-control form-control-sm"
              id="respondentSearch"
              placeholder="Cari nama/alamat/layanan..."
              style="min-width:240px;"
            >
            <span class="wf-pill">10 / Halaman</span>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table align-middle" id="respondentTable">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Usia</th>
                <th>Jenis Kelamin</th>
                <th>Pekerjaan</th>
                <th>Pendidikan</th>
                <th>Alamat</th>
                <th>Layanan</th>
                <th>Nilai IKM</th>
                <th class="col-aksi">Aksi</th>
              </tr>
            </thead>
            <tbody id="respondentTableBody">
              <tr>
                <td colspan="9" class="text-center text-muted py-4">Memuat data...</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
          <div class="text-muted small" id="paginationInfo">Menampilkan 0 data</div>
          <div class="d-flex gap-1" id="paginationContainer"></div>
        </div>
      </div>
    </div>

  </div>

  @push('modals')
  <div class="modal fade modal-modern modal-jawaban-laporan" id="modalJawaban" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title fw-bold mb-0">Detail Jawaban Responden</h5>
            <div class="wf-subtitle" id="jawabanMeta">-</div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3 mb-4">
            <div class="col-12 col-lg-6">
              <div class="detail-card">
                <div class="detail-card-title">Biodata Responden</div>
                <div class="detail-item"><strong>Nama</strong><span id="bioNama">-</span></div>
                <div class="detail-item"><strong>Usia</strong><span id="bioUsia">-</span></div>
                <div class="detail-item"><strong>Jenis Kelamin</strong><span id="bioGender">-</span></div>
                <div class="detail-item"><strong>Pekerjaan</strong><span id="bioPekerjaan">-</span></div>
                <div class="detail-item"><strong>Pendidikan</strong><span id="bioPendidikan">-</span></div>
                <div class="detail-item mb-0"><strong>Alamat</strong><span id="bioAlamat">-</span></div>
              </div>
            </div>

            <div class="col-12 col-lg-6">
              <div class="detail-card">
                <div class="detail-card-title">Informasi Survei</div>
                <div class="detail-item"><strong>Layanan</strong><span id="surveyLayanan">-</span></div>
                <div class="detail-item"><strong>Tanggal Isi</strong><span id="surveyTanggal">-</span></div>

                <div class="mt-3">
                  <div class="detail-card-title mb-2">Kritik</div>
                  <div id="kritikText" class="feedback-box">-</div>
                </div>

                <div class="mt-3">
                  <div class="detail-card-title mb-2">Saran</div>
                  <div id="saranText" class="feedback-box">-</div>
                </div>
              </div>
            </div>
          </div>

          <div class="section-subtitle mb-2">Detail Nilai per Pertanyaan</div>
          <div class="table-responsive">
            <table class="table align-middle table-detail">
              <thead>
                <tr>
                  <th style="width:70px;">No</th>
                  <th>Pertanyaan</th>
                  <th style="width:140px;">Nilai</th>
                </tr>
              </thead>
              <tbody id="jawabanBody">
                <tr>
                  <td colspan="3" class="text-center text-muted py-4">Pilih responden.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn-close-soft" data-bs-dismiss="modal" type="button">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade modal-modern" id="modalDownloadSuccess" tabindex="-1" aria-hidden="true">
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
          <p class="mb-0 text-muted" id="downloadSuccessText" style="font-size: 1rem;">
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

  <div class="modal fade modal-modern" id="modalValidationWarning" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
      <div class="modal-content rounded-4 border-0 shadow-sm">
        <div class="modal-header border-0 pb-1 px-4 pt-4">
          <h5 class="modal-title fw-bold mb-0" style="font-size: 1.75rem;">Validasi Form</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body text-center px-4 pt-2 pb-2">
          <div class="mb-3">
            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 3rem;"></i>
          </div>
          <p class="mb-0 text-muted" id="validationWarningText" style="font-size: 1rem;">
            Tanggal awal wajib diisi.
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
  @endpush

  @push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const formFilter = document.getElementById('formFilterLaporan');
      const btnExport = document.getElementById('btnExport');
      const btnResetFilter = document.getElementById('btnResetFilter');
      const startDateInput = document.getElementById('startDate');
      const endDateInput = document.getElementById('endDate');
      const selectFormat = document.getElementById('selectFormat');
      const searchInput = document.getElementById('respondentSearch');

      const kpiTotalRespondents = document.getElementById('kpiTotalRespondents');
      const kpiAvgIkm = document.getElementById('kpiAvgIkm');
      const kpiPeriod = document.getElementById('kpiPeriod');
      const kpiCategory = document.getElementById('kpiCategory');
      const kpiResponseRate = document.getElementById('kpiResponseRate');
      const kpiSentCount = document.getElementById('kpiSentCount');
      const tablePeriodPill = document.getElementById('tablePeriodPill');

      const respondentTableBody = document.getElementById('respondentTableBody');
      const paginationContainer = document.getElementById('paginationContainer');
      const paginationInfo = document.getElementById('paginationInfo');

      const modalEl = document.getElementById('modalJawaban');
      const jawabanMeta = document.getElementById('jawabanMeta');
      const jawabanBody = document.getElementById('jawabanBody');

      const bioNama = document.getElementById('bioNama');
      const bioUsia = document.getElementById('bioUsia');
      const bioGender = document.getElementById('bioGender');
      const bioPekerjaan = document.getElementById('bioPekerjaan');
      const bioPendidikan = document.getElementById('bioPendidikan');
      const bioAlamat = document.getElementById('bioAlamat');

      const surveyLayanan = document.getElementById('surveyLayanan');
      const surveyTanggal = document.getElementById('surveyTanggal');
      const kritikText = document.getElementById('kritikText');
      const saranText = document.getElementById('saranText');

      const modalDownloadSuccessEl = document.getElementById('modalDownloadSuccess');
      const downloadSuccessText = document.getElementById('downloadSuccessText');
      const downloadSuccessModal = modalDownloadSuccessEl ? new bootstrap.Modal(modalDownloadSuccessEl) : null;

      const modalValidationWarningEl = document.getElementById('modalValidationWarning');
      const validationWarningText = document.getElementById('validationWarningText');
      const validationWarningModal = modalValidationWarningEl ? new bootstrap.Modal(modalValidationWarningEl) : null;

      let serviceChart = null;
      let satisfactionChart = null;
      let searchTimer = null;

      function showValidationWarning(message) {
        if (validationWarningText) {
          validationWarningText.textContent = message || 'Terjadi kesalahan validasi.';
        }

        if (validationWarningModal) {
          validationWarningModal.show();
        } else {
          alert(message || 'Terjadi kesalahan validasi.');
        }
      }

      function getParams(page = 1) {
        const formData = new FormData(formFilter);
        const params = new URLSearchParams();

        const startDate = formData.get('start_date');
        const endDate = formData.get('end_date');
        const search = (searchInput.value || '').trim();

        if (startDate) params.set('start_date', startDate);
        if (endDate) params.set('end_date', endDate);
        if (search) params.set('search', search);
        params.set('page', page);

        return params;
      }

      async function fetchJson(url) {
        const response = await fetch(url, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          credentials: 'same-origin'
        });

        if (!response.ok) {
          throw new Error('Gagal mengambil data');
        }

        return await response.json();
      }

      function formatDateTime(value) {
        if (!value) return '-';
        const date = new Date(value);
        if (isNaN(date.getTime())) return value;
        return date.toLocaleString('id-ID');
      }

      function renderKpi(data) {
        kpiTotalRespondents.textContent = data.total_respondents ?? 0;
        kpiAvgIkm.textContent = Number(data.avg_ikm ?? 0).toFixed(2);
        kpiPeriod.textContent = 'Periode: ' + (data.period ?? 'Semua periode');
        kpiCategory.textContent = 'Kategori: ' + (data.category ?? 'Belum ada data');
        kpiResponseRate.textContent = Number(data.response_rate ?? 0).toFixed(1) + '%';
        kpiSentCount.textContent = 'Dari ' + (data.sent_count ?? 0) + ' survei dikirim';
        tablePeriodPill.innerHTML = '<i class="bi bi-calendar3 me-1"></i> ' + (data.period ?? 'Semua periode');
      }

      function renderServiceChart(data) {
        const ctx = document.getElementById('chartService');
        if (!ctx || !window.Chart) return;

        if (serviceChart) serviceChart.destroy();

        serviceChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: data.labels || [],
            datasets: [{
              label: 'Nilai',
              data: data.values || [],
              backgroundColor: 'rgba(37, 99, 235, 0.85)',
              borderRadius: 8,
              borderSkipped: false
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
              padding: {
                top: 8,
                right: 6,
                left: 2,
                bottom: 0
              }
            },
            plugins: {
              legend: {
                display: false
              }
            },
            scales: {
              x: {
                grid: {
                  display: false
                },
                ticks: {
                  color: '#64748b',
                  font: {
                    size: 11
                  }
                }
              },
              y: {
                beginAtZero: true,
                suggestedMax: 105,
                grid: {
                  color: 'rgba(148, 163, 184, 0.12)',
                  drawBorder: false
                },
                ticks: {
                  color: '#64748b',
                  font: {
                    size: 11
                  }
                }
              }
            }
          }
        });
      }

      function renderSatisfactionChart(data) {
        const ctx = document.getElementById('chartSatisfaction');
        if (!ctx || !window.Chart) return;

        if (satisfactionChart) satisfactionChart.destroy();

        satisfactionChart = new Chart(ctx, {
          type: 'doughnut',
          data: {
            labels: data.labels || [],
            datasets: [{
              data: data.values || [],
              backgroundColor: [
                '#2563eb',
                '#14b8a6',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6'
              ],
              borderWidth: 0
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'bottom',
                labels: {
                  usePointStyle: true,
                  pointStyle: 'circle',
                  color: '#334155',
                  padding: 14,
                  font: {
                    size: 11
                  }
                }
              }
            },
            cutout: '68%'
          }
        });
      }

      function renderRespondents(data) {
        const rows = Array.isArray(data.data) ? data.data : [];

        if (!rows.length) {
          respondentTableBody.innerHTML = `
            <tr>
              <td colspan="9" class="text-center text-muted py-4">Tidak ada data.</td>
            </tr>
          `;
        } else {
          respondentTableBody.innerHTML = rows.map(row => `
            <tr class="respondent-row">
              <td class="fw-semibold">${row.nama ?? '-'}</td>
              <td>${row.usia ?? '-'}</td>
              <td>${row.jenis_kelamin ?? '-'}</td>
              <td>${row.pekerjaan ?? '-'}</td>
              <td>${row.pendidikan ?? '-'}</td>
              <td>${row.alamat ?? '-'}</td>
              <td>${row.nama_layanan ?? '-'}</td>
              <td>${row.nilai_ikm ?? '0.00'}</td>
              <td class="col-aksi">
                <button
                  type="button"
                  class="btn-lihat-jawaban"
                  data-bs-toggle="modal"
                  data-bs-target="#modalJawaban"
                  data-id="${row.id_survei}"
                  title="Klik untuk melihat detail jawaban responden">
                  <i class="bi bi-eye-fill"></i>
                  <span>Lihat Jawaban</span>
                </button>
              </td>
            </tr>
          `).join('');
        }

        const from = data.from ?? 0;
        const to = data.to ?? 0;
        const total = data.total ?? 0;
        paginationInfo.textContent = `Menampilkan ${from}-${to} dari ${total} data`;

        renderPagination(data);
      }

      function renderPagination(data) {
        const current = data.current_page ?? 1;
        const last = data.last_page ?? 1;

        if (last <= 1) {
          paginationContainer.innerHTML = '';
          return;
        }

        let html = '';

        html += `
          <button class="btn btn-sm btn-outline-secondary" type="button" ${current <= 1 ? 'disabled' : ''} data-page="${current - 1}">
            Prev
          </button>
        `;

        for (let i = 1; i <= last; i++) {
          if (i === 1 || i === last || (i >= current - 1 && i <= current + 1)) {
            html += `
              <button class="btn btn-sm ${i === current ? 'btn-primary' : 'btn-outline-secondary'}" type="button" data-page="${i}">
                ${i}
              </button>
            `;
          } else if (i === current - 2 || i === current + 2) {
            html += `<span class="wf-pill">...</span>`;
          }
        }

        paginationContainer.innerHTML = html;

        paginationContainer.querySelectorAll('button[data-page]').forEach(btn => {
          btn.addEventListener('click', function () {
            const page = parseInt(this.getAttribute('data-page'), 10);
            if (page) loadAll(page);
          });
        });
      }

      async function loadSummary(page = 1) {
        const params = getParams(page);
        const data = await fetchJson(`/api/admin-instansi/laporan/summary?${params.toString()}`);
        renderKpi(data);
      }

      async function loadChartService(page = 1) {
        const params = getParams(page);
        const data = await fetchJson(`/api/admin-instansi/laporan/chart-by-service?${params.toString()}`);
        renderServiceChart(data);
      }

      async function loadSatisfaction(page = 1) {
        const params = getParams(page);
        const data = await fetchJson(`/api/admin-instansi/laporan/satisfaction-distribution?${params.toString()}`);
        renderSatisfactionChart(data);
      }

      async function loadRespondents(page = 1) {
        const params = getParams(page);
        const data = await fetchJson(`/api/admin-instansi/laporan/respondents?${params.toString()}`);
        renderRespondents(data);
      }

      async function loadAll(page = 1) {
        respondentTableBody.innerHTML = `
          <tr>
            <td colspan="9" class="text-center text-muted py-4">Memuat data...</td>
          </tr>
        `;

        try {
          await Promise.all([
            loadSummary(page),
            loadChartService(page),
            loadSatisfaction(page),
            loadRespondents(page),
          ]);
        } catch (error) {
          respondentTableBody.innerHTML = `
            <tr>
              <td colspan="9" class="text-center text-danger py-4">Gagal memuat data.</td>
            </tr>
          `;
          console.error(error);
        }
      }

      formFilter?.addEventListener('submit', function (e) {
        e.preventDefault();
        loadAll(1);
      });

      btnResetFilter?.addEventListener('click', function () {
        if (startDateInput) startDateInput.value = '';
        if (endDateInput) endDateInput.value = '';
        if (searchInput) searchInput.value = '';
        if (selectFormat) selectFormat.value = 'pdf';
        loadAll(1);
      });

      searchInput?.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadAll(1), 400);
      });

      function getFilenameFromDisposition(disposition, fallback = 'laporan') {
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

      btnExport?.addEventListener('click', async function () {
        const formData = new FormData(formFilter);
        const params = new URLSearchParams();

        const startDate = formData.get('start_date');
        const endDate = formData.get('end_date');
        const format = formData.get('format') || 'pdf';

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (!startDate) {
          showValidationWarning('Tanggal awal wajib diisi.');
          return;
        }

        if (!endDate) {
          showValidationWarning('Tanggal akhir wajib diisi.');
          return;
        }

        const startDateObj = new Date(startDate);
        const endDateObj = new Date(endDate);

        startDateObj.setHours(0, 0, 0, 0);
        endDateObj.setHours(0, 0, 0, 0);

        if (startDateObj > today) {
          showValidationWarning('Tanggal awal tidak boleh melebihi hari ini.');
          return;
        }

        if (endDateObj > today) {
          showValidationWarning('Tanggal akhir tidak boleh melebihi hari ini.');
          return;
        }

        if (endDateObj < startDateObj) {
          showValidationWarning('Rentang tanggal tidak valid. Tanggal akhir harus sama atau setelah tanggal awal.');
          return;
        }

        params.set('start_date', startDate);
        params.set('end_date', endDate);
        params.set('format', format);

        const originalText = btnExport.innerHTML;
        btnExport.disabled = true;
        btnExport.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Memproses...';

        try {
          const response = await fetch(`/api/admin-instansi/laporan/export?${params.toString()}`, {
            method: 'GET',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            },
            credentials: 'same-origin'
          });

          if (!response.ok) {
            let errorMessage = 'Gagal mendownload laporan.';
            const contentType = response.headers.get('Content-Type') || '';

            if (contentType.includes('application/json')) {
              const errorData = await response.json();

              if (errorData?.errors) {
                const firstError = Object.values(errorData.errors)[0];

                if (Array.isArray(firstError) && firstError.length > 0) {
                  errorMessage = firstError[0];
                } else if (typeof firstError === 'string') {
                  errorMessage = firstError;
                }
              } else if (errorData?.message) {
                errorMessage = errorData.message;
              }
            }

            throw new Error(errorMessage);
          }

          const blob = await response.blob();

          if (!blob || blob.size === 0) {
            throw new Error('File laporan kosong atau gagal dibuat.');
          }

          const disposition = response.headers.get('Content-Disposition');
          const ext = format === 'pdf' ? 'pdf' : format;
          const fallbackName = `laporan_${new Date().toISOString().slice(0, 19).replace(/[-:T]/g, '')}.${ext}`;
          const filename = getFilenameFromDisposition(disposition, fallbackName);

          const blobUrl = window.URL.createObjectURL(blob);
          const link = document.createElement('a');
          link.href = blobUrl;
          link.download = filename;
          document.body.appendChild(link);
          link.click();
          link.remove();
          window.URL.revokeObjectURL(blobUrl);

          if (downloadSuccessText) {
            downloadSuccessText.textContent = 'Laporan berhasil didownload.';
          }

          if (downloadSuccessModal) {
            downloadSuccessModal.show();
          } else {
            alert('Laporan berhasil didownload.');
          }
        } catch (error) {
          console.error(error);
          showValidationWarning(error.message || 'Terjadi kesalahan saat mendownload laporan.');
        } finally {
          btnExport.disabled = false;
          btnExport.innerHTML = originalText;
        }
      });

      modalEl?.addEventListener('show.bs.modal', async function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;

        const id = btn.getAttribute('data-id');
        if (!id) return;

        jawabanMeta.textContent = 'Memuat detail...';

        bioNama.textContent = '-';
        bioUsia.textContent = '-';
        bioGender.textContent = '-';
        bioPekerjaan.textContent = '-';
        bioPendidikan.textContent = '-';
        bioAlamat.textContent = '-';

        surveyLayanan.textContent = '-';
        surveyTanggal.textContent = '-';
        kritikText.textContent = '-';
        saranText.textContent = '-';

        jawabanBody.innerHTML = `
          <tr>
            <td colspan="3" class="text-center text-muted py-4">Memuat data...</td>
          </tr>
        `;

        try {
          const data = await fetchJson(`/api/admin-instansi/laporan/respondents/${id}`);
          const survey = data.data?.survey ?? {};
          const answers = Array.isArray(data.data?.answers) ? data.data.answers : [];

          jawabanMeta.textContent = `${survey.nama ?? '-'} • ${survey.nama_layanan ?? '-'} • ${formatDateTime(survey.created_at)}`;

          bioNama.textContent = survey.nama ?? '-';
          bioUsia.textContent = survey.usia ?? '-';
          bioGender.textContent = survey.jenis_kelamin ?? '-';
          bioPekerjaan.textContent = survey.pekerjaan ?? '-';
          bioPendidikan.textContent = survey.pendidikan ?? '-';
          bioAlamat.textContent = survey.alamat ?? '-';

          surveyLayanan.textContent = survey.nama_layanan ?? '-';
          surveyTanggal.textContent = formatDateTime(survey.created_at);
          kritikText.textContent = survey.kritik ?? '-';
          saranText.textContent = survey.saran ?? '-';

          if (!answers.length) {
            jawabanBody.innerHTML = `
              <tr>
                <td colspan="3" class="text-center text-muted py-4">Tidak ada jawaban.</td>
              </tr>
            `;
            return;
          }

          jawabanBody.innerHTML = answers.map((item, index) => {
            const nilai = Number(item.nilai_bintang ?? 0);
            const badgeClass = `nilai-${nilai}`;
            return `
              <tr>
                <td>${index + 1}</td>
                <td class="fw-semibold">${item.pertanyaan ?? '-'}</td>
                <td>
                  <span class="nilai-badge ${badgeClass}">
                    ${item.nilai_bintang ?? '-'}
                  </span>
                </td>
              </tr>
            `;
          }).join('');
        } catch (error) {
          jawabanMeta.textContent = 'Gagal memuat detail';
          jawabanBody.innerHTML = `
            <tr>
              <td colspan="3" class="text-center text-danger py-4">Gagal memuat detail jawaban.</td>
            </tr>
          `;
          console.error(error);
        }
      });

      loadAll(1);
    });
  </script>
  @endpush
</div>
@endsection