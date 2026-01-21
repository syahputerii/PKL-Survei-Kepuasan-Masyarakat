@extends('layouts.admin-instansi')
@section('title', 'Laporan - Admin Instansi')
@section('page_title', 'Laporan')

@push('styles')
<style>
  /* --- mengikuti nuansa wireframe (abu-abu, rounded, shadow halus) --- */
  .skm-card {
    border-radius: 14px;
  }

  .wf-title{
    font-weight: 800;
    letter-spacing: .2px;
  }

  .wf-subtitle{
    font-size: .85rem;
    color: rgba(0,0,0,.55);
  }

  .wf-soft{
    background: #f3f4f6 !important;
    border: 1px solid rgba(0,0,0,.06) !important;
  }

  .wf-kpi .kpi-label{
    font-size:.85rem;
    color: rgba(0,0,0,.6);
    margin-bottom:.2rem;
  }

  .wf-kpi .kpi-value{
    font-size: 2.2rem;
    font-weight: 900;
    line-height: 1.1;
  }

  .wf-kpi .kpi-foot{
    font-size:.85rem;
    color: rgba(0,0,0,.55);
    margin-top:.3rem;
  }

  .wf-table-toolbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    margin-bottom: .75rem;
  }

  .wf-table-toolbar .left-tools{
    display:flex;
    gap:8px;
    align-items:center;
    flex-wrap:wrap;
  }

  .wf-table-toolbar .right-tools{
    display:flex;
    gap:8px;
    align-items:center;
    flex-wrap:wrap;
  }

  .wf-pill{
    padding:.35rem .6rem;
    border-radius:999px;
    background:#f3f4f6;
    border:1px solid rgba(0,0,0,.06);
    font-size:.85rem;
    font-weight:600;
    color: rgba(0,0,0,.65);
  }

  .wf-modal .modal-content{
    border:0;
    border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,.2);
  }
  .wf-modal .modal-header{
    border-bottom:1px solid rgba(0,0,0,.06);
  }
  .wf-modal .modal-footer{
    border-top:1px solid rgba(0,0,0,.06);
  }
</style>
@endpush

@php
  /**
   * ✅ DATA DUMMY
   * Kalau controller belum mengirim data / masih 0, halaman tetap bisa demo.
   * Kalau controller sudah mengirim data beneran, data dummy tidak dipakai.
   */

  $kpi = $kpi ?? [
    'total_respondents' => 6,
    'avg_ikm' => 87.35,
    'category' => 'Sangat Baik',
    'response_rate' => 42.9,
    'sent_count' => 14,
    'period' => '01/01/2026 - 21/01/2026',
  ];

  $chartService = $chartService ?? [
    'labels' => ['Perizinan', 'Kesehatan', 'Pendidikan', 'Administrasi', 'Lainnya'],
    'values' => [88, 82, 90, 85, 79],
  ];

  $chartSatisfaction = $chartSatisfaction ?? [
    'labels' => ['Sangat Puas', 'Puas', 'Cukup', 'Kurang'],
    'values' => [3, 2, 1, 0],
  ];

  $respondents = $respondents ?? [
    [
      'name' => 'Nadia Putri',
      'age' => 25,
      'gender' => 'Perempuan',
      'job' => 'Mahasiswa',
      'education' => 'S1',
      'address' => 'Jl. Mawar No. 12',
      'service' => 'Perizinan',
      'filled_at' => '2026-01-20 10:12',
      'answers' => [
        ['q' => 'Kejelasan informasi layanan', 'value' => 4, 'feedback' => 'Informasi jelas, mudah dipahami.'],
        ['q' => 'Kecepatan pelayanan', 'value' => 5, 'feedback' => 'Sangat cepat.'],
        ['q' => 'Keramahan petugas', 'value' => 4, 'feedback' => 'Ramah dan membantu.'],
        ['q' => 'Kesesuaian biaya', 'value' => 4, 'feedback' => 'Sesuai, transparan.'],
      ],
    ],
    [
      'name' => 'Rizky Hidayat',
      'age' => 31,
      'gender' => 'Laki-laki',
      'job' => 'Karyawan Swasta',
      'education' => 'S1',
      'address' => 'Perum Griya Indah',
      'service' => 'Kesehatan',
      'filled_at' => '2026-01-18 14:40',
      'answers' => [
        ['q' => 'Kejelasan informasi layanan', 'value' => 3, 'feedback' => 'Sudah cukup jelas.'],
        ['q' => 'Kecepatan pelayanan', 'value' => 4, 'feedback' => 'Lumayan cepat.'],
        ['q' => 'Keramahan petugas', 'value' => 5, 'feedback' => 'Sangat ramah.'],
        ['q' => 'Kesesuaian biaya', 'value' => 4, 'feedback' => 'Biaya sesuai.'],
      ],
    ],
    [
      'name' => 'Siti Aulia',
      'age' => 28,
      'gender' => 'Perempuan',
      'job' => 'Wiraswasta',
      'education' => 'SMA',
      'address' => 'Jl. Kenanga RT 03',
      'service' => 'Administrasi',
      'filled_at' => '2026-01-16 09:25',
      'answers' => [
        ['q' => 'Kejelasan informasi layanan', 'value' => 4, 'feedback' => 'Oke.'],
        ['q' => 'Kecepatan pelayanan', 'value' => 3, 'feedback' => 'Bisa lebih cepat.'],
        ['q' => 'Keramahan petugas', 'value' => 4, 'feedback' => 'Baik.'],
        ['q' => 'Kesesuaian biaya', 'value' => 5, 'feedback' => 'Transparan dan sesuai.'],
      ],
    ],
    [
      'name' => 'Dimas Pratama',
      'age' => 36,
      'gender' => 'Laki-laki',
      'job' => 'PNS',
      'education' => 'S2',
      'address' => 'Kompleks Melati',
      'service' => 'Pendidikan',
      'filled_at' => '2026-01-14 13:02',
      'answers' => [
        ['q' => 'Kejelasan informasi layanan', 'value' => 5, 'feedback' => 'Sangat jelas.'],
        ['q' => 'Kecepatan pelayanan', 'value' => 4, 'feedback' => 'Cepat.'],
        ['q' => 'Keramahan petugas', 'value' => 4, 'feedback' => 'Cukup ramah.'],
        ['q' => 'Kesesuaian biaya', 'value' => 4, 'feedback' => 'Sesuai.'],
      ],
    ],
    [
      'name' => 'Putri Shafira',
      'age' => 23,
      'gender' => 'Perempuan',
      'job' => 'Freelancer',
      'education' => 'S1',
      'address' => 'Jl. Anggrek No. 8',
      'service' => 'Perizinan',
      'filled_at' => '2026-01-13 16:17',
      'answers' => [
        ['q' => 'Kejelasan informasi layanan', 'value' => 4, 'feedback' => 'Ok.'],
        ['q' => 'Kecepatan pelayanan', 'value' => 4, 'feedback' => 'Cukup cepat.'],
        ['q' => 'Keramahan petugas', 'value' => 5, 'feedback' => 'Sangat baik.'],
        ['q' => 'Kesesuaian biaya', 'value' => 4, 'feedback' => 'Sesuai.'],
      ],
    ],
    [
      'name' => 'Agus Santoso',
      'age' => 40,
      'gender' => 'Laki-laki',
      'job' => 'Pedagang',
      'education' => 'SMP',
      'address' => 'Pasar Baru Blok C',
      'service' => 'Lainnya',
      'filled_at' => '2026-01-12 11:05',
      'answers' => [
        ['q' => 'Kejelasan informasi layanan', 'value' => 3, 'feedback' => 'Masih kurang detail.'],
        ['q' => 'Kecepatan pelayanan', 'value' => 4, 'feedback' => 'Baik.'],
        ['q' => 'Keramahan petugas', 'value' => 4, 'feedback' => 'Baik.'],
        ['q' => 'Kesesuaian biaya', 'value' => 4, 'feedback' => 'Sesuai.'],
      ],
    ],
  ];
@endphp

@section('content')
<div class="row g-3">

  {{-- BUAT LAPORAN (sesuai wireframe: baris atas, tombol kecil, area abu) --}}
  <div class="col-12">
    <div class="skm-card p-4 wf-soft">
      <div class="wf-title mb-2">Buat Laporan</div>

      <form method="GET" action="{{ route('admin-instansi.laporan') }}" class="row g-3 align-items-end">
        <div class="col-12 col-md-3">
          <label class="form-label fw-semibold">Tanggal Mulai</label>
          <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label fw-semibold">Tanggal Akhir</label>
          <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label fw-semibold">Format File</label>
          <select class="form-select" name="format">
            <option value="pdf" @selected(request('format')==='pdf')>PDF</option>
            <option value="xlsx" @selected(request('format')==='xlsx')>XLSX</option>
            <option value="csv" @selected(request('format')==='csv')>CSV</option>
          </select>
        </div>

        <div class="col-12 col-md-3">
          <button class="btn btn-secondary w-100" type="submit">
            <i class="bi bi-download me-1"></i> Buat Laporan
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- KPI (3 card) --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100 wf-kpi">
      <div class="kpi-label">Total Responden</div>
      <div class="kpi-value">{{ $kpi['total_respondents'] ?? 0 }}</div>
      <div class="kpi-foot">Periode: {{ $kpi['period'] ?? 'Semua periode' }}</div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100 wf-kpi">
      <div class="kpi-label">Rata-rata Nilai IKM</div>
      <div class="kpi-value">{{ number_format($kpi['avg_ikm'] ?? 0, 2) }}</div>
      <div class="kpi-foot">Kategori: {{ $kpi['category'] ?? 'Belum ada data' }}</div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100 wf-kpi">
      <div class="kpi-label">Tingkat Respon</div>
      <div class="kpi-value">{{ number_format($kpi['response_rate'] ?? 0, 1) }}%</div>
      <div class="kpi-foot">Dari {{ $kpi['sent_count'] ?? 0 }} survei dikirim</div>
    </div>
  </div>

  {{-- CHARTS --}}
  <div class="col-12 col-lg-7">
    <div class="skm-card p-4 h-100 wf-soft">
      <div class="fw-bold mb-2">Kinerja per Jenis Layanan</div>
      <div style="height: 320px;">
        <canvas id="chartService"></canvas>
      </div>
      <script type="application/json" id="serviceData">
        {!! json_encode($chartService, JSON_UNESCAPED_UNICODE) !!}
      </script>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="skm-card p-4 h-100 wf-soft">
      <div class="fw-bold mb-2">Distribusi Tingkat Kepuasan</div>
      <div style="height: 320px;">
        <canvas id="chartSatisfaction"></canvas>
      </div>
      <script type="application/json" id="satisfactionData">
        {!! json_encode($chartSatisfaction, JSON_UNESCAPED_UNICODE) !!}
      </script>
    </div>
  </div>

  {{-- DETAIL RESPONDEN + toolbar (mirip wireframe ada filter/search/pagination sederhana) --}}
  <div class="col-12">
    <div class="skm-card p-4 wf-soft">
      <div class="fw-bold mb-3">Detail Karakteristik Responden</div>

      <div class="wf-table-toolbar">
        <div class="left-tools">
          <span class="wf-pill"><i class="bi bi-funnel me-1"></i> Filter</span>
          <span class="wf-pill"><i class="bi bi-calendar3 me-1"></i> {{ $kpi['period'] ?? 'Semua periode' }}</span>
        </div>

        <div class="right-tools">
          <input type="text" class="form-control form-control-sm" id="respondentSearch" placeholder="Cari nama/alamat/layanan..." style="min-width:260px;">
          <span class="wf-pill">10 / Halaman</span>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle" id="respondentTable">
          <thead class="table-light">
            <tr>
              <th>Nama</th>
              <th>Usia</th>
              <th>Jenis Kelamin</th>
              <th>Pekerjaan</th>
              <th>Pendidikan</th>
              <th>Alamat</th>
              <th>Layanan</th>
              <th style="width:140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($respondents as $r)
              <tr>
                <td class="fw-semibold">{{ $r['name'] }}</td>
                <td>{{ $r['age'] }}</td>
                <td>{{ $r['gender'] }}</td>
                <td>{{ $r['job'] }}</td>
                <td>{{ $r['education'] }}</td>
                <td>{{ $r['address'] }}</td>
                <td>{{ $r['service'] }}</td>
                <td>
                  <button type="button" class="btn btn-sm btn-outline-secondary w-100"
                          data-bs-toggle="modal"
                          data-bs-target="#modalJawaban"
                          data-responden='@json($r)'>
                    <i class="bi bi-eye me-1"></i> Lihat Jawaban
                  </button>
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- (UI pagination dummy) --}}
      <div class="d-flex justify-content-end gap-1 mt-2">
        <button class="btn btn-sm btn-outline-secondary" type="button" disabled>1</button>
        <button class="btn btn-sm btn-outline-secondary" type="button" disabled>2</button>
        <button class="btn btn-sm btn-outline-secondary" type="button" disabled>3</button>
        <span class="wf-pill">...</span>
        <span class="wf-pill">10</span>
        <span class="wf-pill">Halaman</span>
      </div>
    </div>
  </div>

</div>

{{-- MODAL DETAIL JAWABAN (sesuai wireframe) --}}
@push('modals')
<div class="modal fade wf-modal" id="modalJawaban" tabindex="-1" aria-hidden="true">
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
        <div class="table-responsive">
          <table class="table align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:70px;">No</th>
                <th>Pertanyaan</th>
                <th style="width:120px;">Nilai</th>
                <th>Umpan Balik</th>
              </tr>
            </thead>
            <tbody id="jawabanBody">
              <tr><td colspan="4" class="text-center text-muted py-4">Pilih responden.</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-outline-secondary w-100" data-bs-dismiss="modal" type="button">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endpush

@push('scripts')
<script>
  // ===========================
  // 1) Lihat Jawaban (Modal)
  // ===========================
  document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalJawaban');
    const metaEl  = document.getElementById('jawabanMeta');
    const bodyEl  = document.getElementById('jawabanBody');

    if (modalEl) {
      modalEl.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;

        let data = {};
        try {
          data = JSON.parse(btn.getAttribute('data-responden') || '{}');
        } catch (e) {
          data = {};
        }

        // meta
        const filledAt = data.filled_at ? ` • Diisi: ${data.filled_at}` : '';
        metaEl.textContent = `${data.name || '-'} • ${data.service || '-'}${filledAt}`;

        // table
        const answers = Array.isArray(data.answers) ? data.answers : [];
        if (!answers.length) {
          bodyEl.innerHTML = `<tr><td colspan="4" class="text-center text-muted py-4">Tidak ada jawaban.</td></tr>`;
          return;
        }

        bodyEl.innerHTML = answers.map((a, idx) => `
          <tr>
            <td>${idx + 1}</td>
            <td class="fw-semibold">${a.q ?? '-'}</td>
            <td>${a.value ?? '-'}</td>
            <td>${a.feedback ?? '-'}</td>
          </tr>
        `).join('');
      });
    }

    // ===========================
    // 2) Search sederhana (client-side)
    // ===========================
    const searchInput = document.getElementById('respondentSearch');
    const table = document.getElementById('respondentTable');
    if (searchInput && table) {
      searchInput.addEventListener('input', function () {
        const q = (this.value || '').toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(tr => {
          const text = tr.innerText.toLowerCase();
          tr.style.display = text.includes(q) ? '' : 'none';
        });
      });
    }

    // ===========================
    // 3) Chart.js (kalau tersedia)
    // ===========================
    function safeParseJson(id){
      try { return JSON.parse(document.getElementById(id).textContent || '{}'); }
      catch(e){ return {}; }
    }

    const serviceData = safeParseJson('serviceData');
    const satData     = safeParseJson('satisfactionData');

    // Chart hanya dibuat kalau Chart.js ada
    if (window.Chart) {
      const ctx1 = document.getElementById('chartService');
      if (ctx1) {
        new Chart(ctx1, {
          type: 'bar',
          data: {
            labels: serviceData.labels || [],
            datasets: [{
              label: 'Nilai',
              data: serviceData.values || []
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, max: 100 } }
          }
        });
      }

      const ctx2 = document.getElementById('chartSatisfaction');
      if (ctx2) {
        new Chart(ctx2, {
          type: 'doughnut',
          data: {
            labels: satData.labels || [],
            datasets: [{
              data: satData.values || []
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false
          }
        });
      }
    }
  });
</script>
@endpush

@endsection