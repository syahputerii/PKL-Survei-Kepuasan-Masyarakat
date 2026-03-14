@extends('layouts.admin-instansi')
@section('title', 'Laporan - Admin Instansi')
@section('page_title', 'Laporan')

@push('styles')
<style>
  :root{
    --ai-primary: #1d4ed8;
    --ai-secondary: #3b82f6;
    --ai-accent: #06b6d4;
    --ai-success: #10b981;
    --ai-warning: #f59e0b;
    --ai-danger: #ef4444;
    --ai-info: #0ea5e9;
    --ai-dark: #0f172a;
    --ai-text: #334155;
    --ai-muted: #64748b;
    --ai-border: rgba(148, 163, 184, 0.18);
    --ai-soft-bg: #f8fbff;
  }

  body{
    background: linear-gradient(180deg, #f5f9ff 0%, #eef5ff 100%);
  }

  .admin-laporan{
    position: relative;
  }

  .laporan-hero{
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    padding: 28px;
    background:
      radial-gradient(circle at top right, rgba(255,255,255,.30), transparent 30%),
      radial-gradient(circle at bottom left, rgba(255,255,255,.18), transparent 28%),
      linear-gradient(135deg, #1d4ed8 0%, #2563eb 45%, #06b6d4 100%);
    color: #fff;
    box-shadow: 0 18px 45px rgba(37, 99, 235, 0.22);
  }

  .laporan-hero::before{
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    top: -80px;
    right: -70px;
  }

  .laporan-hero::after{
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
    bottom: -70px;
    left: -60px;
  }

  .hero-badge{
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    background: rgba(255,255,255,.16);
    color: #fff;
    border: 1px solid rgba(255,255,255,.18);
    backdrop-filter: blur(6px);
    border-radius: 999px;
    padding: .55rem .95rem;
    font-size: .84rem;
    font-weight: 600;
    margin-bottom: 1rem;
    position: relative;
    z-index: 2;
  }

  .hero-title{
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: .2px;
    margin-bottom: .4rem;
    position: relative;
    z-index: 2;
  }

  .hero-subtitle{
    color: rgba(255,255,255,.88);
    max-width: 760px;
    line-height: 1.6;
    position: relative;
    z-index: 2;
  }

  .skm-card{
    position: relative;
    border-radius: 22px;
    background: rgba(255,255,255,.88);
    border: 1px solid var(--ai-border);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    backdrop-filter: blur(8px);
    transition: all .28s ease;
    overflow: hidden;
  }

  .skm-card:hover{
    transform: translateY(-4px);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.10);
  }

  .wf-soft::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 5px;
    background: linear-gradient(90deg, var(--ai-primary), var(--ai-accent));
  }

  .wf-title{
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--ai-dark);
  }

  .wf-subtitle{
    color: var(--ai-muted);
    font-size: .9rem;
  }

  .form-label{
    font-weight: 700;
    color: #1e293b;
    margin-bottom: .45rem;
  }

  .form-control,
  .form-select{
    border-radius: 14px;
    border: 1px solid #dbe4f0;
    min-height: 48px;
    padding: .75rem .95rem;
    color: #1e293b;
    box-shadow: none !important;
    background: #fff;
  }

  .form-control:focus,
  .form-select:focus{
    border-color: #93c5fd;
    box-shadow: 0 0 0 .2rem rgba(59,130,246,.12) !important;
  }

  .btn{
    border-radius: 14px;
    font-weight: 700;
  }

  .btn-primary{
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    box-shadow: 0 12px 24px rgba(37,99,235,.14);
  }

  .btn-primary:hover{
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
    border: none;
  }

  .btn-secondary{
    background: linear-gradient(135deg, #475569, #64748b);
    border: none;
    color: #fff;
  }

  .btn-secondary:hover{
    background: linear-gradient(135deg, #334155, #475569);
    color: #fff;
  }

  .btn-outline-secondary{
    border: 1px solid #d7deea;
    color: #475569;
    background: #fff;
  }

  .btn-outline-secondary:hover{
    background: #f8fafc;
    color: #1e293b;
    border-color: #cfd8e3;
  }

  .wf-kpi{
    color: #fff;
    border: none;
  }

  .wf-kpi::before{
    display: none;
  }

  .wf-kpi.kpi-total{
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);
    box-shadow: 0 16px 35px rgba(37, 99, 235, .18);
  }

  .wf-kpi.kpi-avg{
    background: linear-gradient(135deg, #0f766e 0%, #14b8a6 55%, #2dd4bf 100%);
    box-shadow: 0 16px 35px rgba(20, 184, 166, .16);
  }

  .wf-kpi.kpi-rate{
    background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 50%, #a78bfa 100%);
    box-shadow: 0 16px 35px rgba(139, 92, 246, .16);
  }

  .kpi-label{
    font-size: .92rem;
    font-weight: 600;
    opacity: .95;
  }

  .kpi-value{
    font-size: 2.8rem;
    font-weight: 800;
    line-height: 1;
    margin: .75rem 0 .45rem;
    letter-spacing: -.02em;
  }

  .kpi-foot{
    color: rgba(255,255,255,.9);
    font-size: .92rem;
    line-height: 1.55;
  }

  .section-title{
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--ai-dark);
  }

  .section-subtitle{
    color: var(--ai-muted);
    font-size: .9rem;
  }

  .chart-card{
    background:
      radial-gradient(circle at top right, rgba(14,165,233,.06), transparent 24%),
      linear-gradient(180deg, rgba(255,255,255,.98) 0%, rgba(248,250,252,.98) 100%);
  }

  .wf-table-toolbar{
    padding: 14px 16px;
    border-radius: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border: 1px solid #e2e8f0;
  }

  .wf-pill{
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .48rem .82rem;
    border-radius: 999px;
    font-size: .8rem;
    font-weight: 700;
    background: #eff6ff;
    color: var(--ai-primary);
    border: 1px solid #dbeafe;
  }

  .table-responsive{
    border-radius: 18px;
  }

  .table{
    margin-bottom: 0;
  }

  .table thead th{
    background: #f8fbff;
    color: #334155;
    font-size: .9rem;
    font-weight: 800;
    padding: 1rem .95rem;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
  }

  .table tbody td{
    padding: 1rem .95rem;
    color: #334155;
    border-color: #eef2f7;
    vertical-align: middle;
  }

  .table tbody tr{
    transition: .2s ease;
  }

  .table tbody tr:hover{
    background: #f9fbff;
  }

  .respondent-row td:first-child{
    font-weight: 700;
  }

  .col-aksi{
    min-width: 170px;
  }

  .btn-lihat-jawaban{
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    border: none;
    border-radius: 12px;
    padding: .6rem .85rem;
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    color: #1d4ed8;
    font-weight: 700;
    transition: .2s ease;
  }

  .btn-lihat-jawaban:hover{
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
  }

  .pagination-wrap .btn,
  #paginationContainer .btn{
    border-radius: 12px;
    min-width: 38px;
  }

  .modal-modern .modal-content{
    border: 0;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 24px 70px rgba(15,23,42,.18);
  }

  .modal-modern .modal-header{
    position: relative;
    border-bottom: 1px solid rgba(0,0,0,.05);
    padding: 18px 20px;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
  }

  .modal-modern .modal-header::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 5px;
    background: linear-gradient(90deg, var(--ai-primary), var(--ai-accent));
  }

  .modal-modern .modal-body{
    padding: 20px;
    background: #fff;
  }

  .modal-modern .modal-footer{
    border-top: 1px solid rgba(0,0,0,.05);
    padding: 16px 20px;
    background: #fcfdff;
  }

  .detail-card{
    height: 100%;
    border-radius: 18px;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border: 1px solid #e2e8f0;
    padding: 18px;
  }

  .detail-card-title{
    font-weight: 800;
    color: var(--ai-dark);
    margin-bottom: 1rem;
  }

  .detail-item{
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: .6rem 0;
    border-bottom: 1px dashed #e2e8f0;
  }

  .detail-item strong{
    color: #1e293b;
    min-width: 120px;
  }

  .detail-item span{
    color: var(--ai-text);
    text-align: right;
  }

  .feedback-box{
    min-height: 70px;
    border-radius: 14px;
    background: #f8fbff;
    border: 1px solid #e2e8f0;
    padding: 12px 14px;
    color: var(--ai-text);
    line-height: 1.6;
  }

  .table-detail thead th{
    background: #f8fbff;
  }

  .nilai-badge{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    padding: .45rem .7rem;
    border-radius: 999px;
    font-size: .82rem;
    font-weight: 800;
    border: 1px solid transparent;
  }

  .nilai-1{
    background: #fee2e2;
    color: #b91c1c;
    border-color: #fecaca;
  }

  .nilai-2{
    background: #ffedd5;
    color: #c2410c;
    border-color: #fdba74;
  }

  .nilai-3{
    background: #fef3c7;
    color: #b45309;
    border-color: #fde68a;
  }

  .nilai-4{
    background: #dcfce7;
    color: #15803d;
    border-color: #bbf7d0;
  }

  .btn-close-soft{
    border: 1px solid #d7deea;
    background: #fff;
    color: #475569;
    border-radius: 14px;
    padding: .75rem 1rem;
    font-weight: 700;
  }

  .btn-close-soft:hover{
    background: #f8fafc;
    color: #1e293b;
  }

  @media (max-width: 991.98px){
    .hero-title{
      font-size: 1.3rem;
    }

    .kpi-value{
      font-size: 2.3rem;
    }
  }
</style>
@endpush

@section('content')
<div class="admin-laporan">
  <div class="row g-4">

    <div class="col-12">
      <div class="laporan-hero">
        <div class="hero-badge">
          <i class="bi bi-file-earmark-bar-graph-fill"></i>
          Laporan Admin Instansi
        </div>
        <div class="hero-title">Buat dan Pantau Laporan Survei dengan Lebih Interaktif</div>
      </div>
    </div>

    <div class="col-12">
      <div class="skm-card p-4 wf-soft">
        <div class="wf-title mb-1">Buat Laporan</div>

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
              <option value="xls">XLS</option>
            </select>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
              <button
                class="btn btn-primary btn-sm px-3"
                type="submit"
                id="btnTerapkanFilter">
                <i class="bi bi-funnel me-1"></i> Terapkan
              </button>

              <button
                class="btn btn-outline-secondary btn-sm px-3"
                type="button"
                id="btnResetFilter">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
              </button>

              <button
                class="btn btn-secondary btn-sm px-3"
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
      <div class="skm-card p-4 h-100 wf-kpi kpi-total">
        <div class="kpi-label">Total Responden</div>
        <div class="kpi-value" id="kpiTotalRespondents">0</div>
        <div class="kpi-foot" id="kpiPeriod">Periode: Semua periode</div>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="skm-card p-4 h-100 wf-kpi kpi-avg">
        <div class="kpi-label">Rata-rata Nilai IKM</div>
        <div class="kpi-value" id="kpiAvgIkm">0.00</div>
        <div class="kpi-foot" id="kpiCategory">Kategori: Belum ada data</div>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="skm-card p-4 h-100 wf-kpi kpi-rate">
        <div class="kpi-label">Tingkat Respon</div>
        <div class="kpi-value" id="kpiResponseRate">0.0%</div>
        <div class="kpi-foot" id="kpiSentCount">Dari 0 survei dikirim</div>
      </div>
    </div>

    <div class="col-12 col-lg-7">
      <div class="skm-card p-4 h-100 wf-soft chart-card">
        <div class="section-title mb-1">Kinerja per Jenis Layanan</div>
        <div class="section-subtitle mb-3">Perbandingan nilai IKM berdasarkan masing-masing layanan.</div>
        <div style="height: 320px;">
          <canvas id="chartService"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-5">
      <div class="skm-card p-4 h-100 wf-soft chart-card">
        <div class="section-title mb-1">Distribusi Tingkat Kepuasan</div>
        <div class="section-subtitle mb-3">Sebaran tingkat kepuasan responden pada periode terpilih.</div>
        <div style="height: 320px;">
          <canvas id="chartSatisfaction"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="skm-card p-4 wf-soft">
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
              style="min-width:260px;"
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
  <div class="modal fade modal-modern" id="modalJawaban" tabindex="-1" aria-hidden="true">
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
                  <div class="fw-semibold mb-2">Kritik</div>
                  <div id="kritikText" class="feedback-box">-</div>
                </div>

                <div class="mt-3">
                  <div class="fw-semibold mb-2">Saran</div>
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

      let serviceChart = null;
      let satisfactionChart = null;
      let searchTimer = null;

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
              borderRadius: 10,
              borderSkipped: false
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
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
                  color: '#64748b'
                }
              },
              y: {
                beginAtZero: true,
                max: 100,
                grid: {
                  color: 'rgba(148, 163, 184, 0.12)',
                  drawBorder: false
                },
                ticks: {
                  color: '#64748b'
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
                  padding: 16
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

      btnExport?.addEventListener('click', function () {
        const formData = new FormData(formFilter);
        const params = new URLSearchParams();

        const startDate = formData.get('start_date');
        const endDate = formData.get('end_date');
        const format = formData.get('format') || 'pdf';

        if (startDate) params.set('start_date', startDate);
        if (endDate) params.set('end_date', endDate);
        params.set('format', format);

        window.open(`/api/admin-instansi/laporan/export?${params.toString()}`, '_blank');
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