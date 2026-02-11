@extends('layouts.admin-instansi')
@section('title', 'Laporan - Admin Instansi')
@section('page_title', 'Laporan')

@section('content')
<div class="admin-laporan">
  <div class="row g-3">

    {{-- BUAT LAPORAN --}}
    <div class="col-12">
      <div class="skm-card p-4 wf-soft">
        <div class="wf-title mb-2">Buat Laporan</div>

        <form id="formBuatLaporan" method="GET" action="{{ route('admin-instansi.laporan') }}" class="row g-3 align-items-end">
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
            <select class="form-select" name="format" id="selectFormat">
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

    {{-- KPI --}}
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
          {!! json_encode($chartService ?? ['labels'=>[], 'values'=>[]], JSON_UNESCAPED_UNICODE) !!}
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
          {!! json_encode($chartSatisfaction ?? ['labels'=>[], 'values'=>[]], JSON_UNESCAPED_UNICODE) !!}
        </script>
      </div>
    </div>

    {{-- DETAIL RESPONDEN --}}
    <div class="col-12">
      <div class="skm-card p-4 wf-soft">
        <div class="fw-bold mb-3">Detail Karakteristik Responden</div>

        <div class="wf-table-toolbar">
          <div class="left-tools">
            <span class="wf-pill"><i class="bi bi-funnel me-1"></i> Filter</span>
            <span class="wf-pill"><i class="bi bi-calendar3 me-1"></i> {{ $kpi['period'] ?? 'Semua periode' }}</span>
          </div>

          <div class="right-tools">
            <input type="text"
                   class="form-control form-control-sm"
                   id="respondentSearch"
                   placeholder="Cari nama/alamat/layanan..."
                   style="min-width:260px;">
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
                <th class="col-aksi">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($respondents ?? [] as $r)
                <tr>
                  <td class="fw-semibold">{{ $r['name'] ?? '-' }}</td>
                  <td>{{ $r['age'] ?? '-' }}</td>
                  <td>{{ $r['gender'] ?? '-' }}</td>
                  <td>{{ $r['job'] ?? '-' }}</td>
                  <td>{{ $r['education'] ?? '-' }}</td>
                  <td>{{ $r['address'] ?? '-' }}</td>
                  <td>{{ $r['service'] ?? '-' }}</td>
                  <td class="col-aksi">
                    <button type="button"
                            class="btn btn-sm btn-outline-secondary btn-lihat-jawaban"
                            data-bs-toggle="modal"
                            data-bs-target="#modalJawaban"
                            data-responden='@json($r)'>
                      <i class="bi bi-eye"></i>
                      <span>Lihat Jawaban</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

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

  {{-- MODAL --}}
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
    document.addEventListener('DOMContentLoaded', function () {

      // ===== TAMBAHAN: Redirect export ke API =====
      // Tetap pakai halaman laporan yang lama, tapi submit diarahkan ke:
      // /api/admin-instansi/laporan/export?format=pdf|xls|xlsx&start_date=...&end_date=...
      const form = document.getElementById('formBuatLaporan');
      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();

          const params = new URLSearchParams(new FormData(form));

          // kompatibilitas: kalau user pilih "csv", kita mapping ke "xls"
          // (karena controller validate: pdf|xls|xlsx)
          const fmt = (params.get('format') || 'pdf').toLowerCase();
          if (fmt === 'csv') params.set('format', 'xls');

          const url = `/api/admin-instansi/laporan/export?${params.toString()}`;
          window.open(url, '_blank'); // download di tab baru
        });
      }

      // ===== Modal Jawaban =====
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

          const filledAt = data.filled_at ? ` • Diisi: ${data.filled_at}` : '';
          metaEl.textContent = `${data.name || '-'} • ${data.service || '-'}${filledAt}`;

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

      // ===== Search client-side =====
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

      // ===== Chart.js =====
      function safeParseJson(id){
        try { return JSON.parse(document.getElementById(id).textContent || '{}'); }
        catch(e){ return {}; }
      }

      const serviceData = safeParseJson('serviceData');
      const satData     = safeParseJson('satisfactionData');

      if (window.Chart) {
        const ctx1 = document.getElementById('chartService');
        if (ctx1) {
          new Chart(ctx1, {
            type: 'bar',
            data: {
              labels: serviceData.labels || [],
              datasets: [{ label: 'Nilai', data: serviceData.values || [] }]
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
              datasets: [{ data: satData.values || [] }]
            },
            options: { responsive: true, maintainAspectRatio: false }
          });
        }
      }
    });
  </script>
  @endpush

</div>
@endsection