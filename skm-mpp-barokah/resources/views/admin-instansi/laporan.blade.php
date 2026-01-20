@extends('layouts.admin-instansi')
@section('title', 'Laporan - Admin Instansi')
@section('page_title', 'Laporan')

@section('content')
<div class="row g-3">

  <div class="col-12">
    <div class="skm-card p-4">
      <div class="fw-bold mb-3">Buat Laporan</div>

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
          <button class="btn btn-primary w-100" type="submit">Buat Laporan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Total Responden</div>
      <div class="display-6 fw-bold mt-1">{{ $kpi['total_respondents'] }}</div>
      <div class="skm-muted small">Periode: {{ $kpi['period'] }}</div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Rata-rata Nilai IKM</div>
      <div class="display-6 fw-bold mt-1">{{ number_format($kpi['avg_ikm'], 2) }}</div>
      <div class="skm-muted small">Kategori: {{ $kpi['category'] }}</div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Tingkat Respon</div>
      <div class="display-6 fw-bold mt-1">{{ number_format($kpi['response_rate'], 1) }}%</div>
      <div class="skm-muted small">Dari {{ $kpi['sent_count'] }} survei dikirim</div>
    </div>
  </div>

  <div class="col-12 col-lg-7">
    <div class="skm-card p-4 h-100">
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
    <div class="skm-card p-4 h-100">
      <div class="fw-bold mb-2">Distribusi Tingkat Kepuasan</div>
      <div style="height: 320px;">
        <canvas id="chartSatisfaction"></canvas>
      </div>
      <script type="application/json" id="satisfactionData">
        {!! json_encode($chartSatisfaction, JSON_UNESCAPED_UNICODE) !!}
      </script>
    </div>
  </div>

  <div class="col-12">
    <div class="skm-card p-4">
      <div class="fw-bold mb-3">Detail Karakteristik Responden</div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Usia</th>
              <th>Jenis Kelamin</th>
              <th>Pekerjaan</th>
              <th>Pendidikan</th>
              <th>Alamat</th>
              <th>Layanan</th>
              <th>Aksi</th>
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
                  <button type="button" class="btn btn-sm btn-outline-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#modalJawaban"
                          data-responden='@json($r)'>
                    Lihat Jawaban
                  </button>
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center skm-muted py-4">Tidak ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

@push('modals')
<div class="modal fade" id="modalJawaban" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content" style="border-radius: 16px;">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0">Detail Jawaban Responden</h5>
          <div class="skm-muted small" id="jawabanMeta"></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body">
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th style="width:70px;">No</th>
                <th>Pertanyaan</th>
                <th style="width:120px;">Nilai</th>
                <th>Umpan Balik</th>
              </tr>
            </thead>
            <tbody id="jawabanBody">
              <tr><td colspan="4" class="text-center skm-muted py-4">Pilih responden.</td></tr>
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

@endsection