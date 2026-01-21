@extends('layouts.admin-instansi')
@section('title', 'Daftar Penerima - Admin Instansi')
@section('page_title', 'Daftar Penerima')

@section('content')
<div class="skm-card p-4">

  <form method="GET" action="{{ route('admin-instansi.penerima') }}" class="row g-3 align-items-end">
    <div class="col-12 col-md-3">
      <label class="form-label fw-semibold">Status</label>
      <select class="form-select" name="status">
        <option value="">Semua</option>
        <option value="sent" @selected(request('status')==='sent')>Sudah dikirim</option>
        <option value="not_filled" @selected(request('status')==='not_filled')>Belum diisi</option>
        <option value="filled" @selected(request('status')==='filled')>Sudah isi</option>
      </select>
    </div>

    <div class="col-12 col-md-3">
      <label class="form-label fw-semibold">Tanggal Mulai</label>
      <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
    </div>

    <div class="col-12 col-md-3">
      <label class="form-label fw-semibold">Tanggal Akhir</label>
      <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
    </div>

    <div class="col-12 col-md-3 d-flex gap-2">
      <button class="btn btn-primary w-100" type="submit">Filter Data</button>
      <button type="button" class="btn btn-outline-primary w-100"
              data-bs-toggle="modal" data-bs-target="#modalAddRecipient">
        Tambah Penerima Baru
      </button>
    </div>
  </form>

  <hr class="my-4">

  <div class="d-flex flex-wrap gap-2 mb-3">
    <span class="badge badge-soft">Sudah dikirim: {{ $summary['sent'] }}</span>
    <span class="badge badge-soft">Belum diisi: {{ $summary['not_filled'] }}</span>
    <span class="badge badge-soft">Sudah isi: {{ $summary['filled'] }}</span>
  </div>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Nama</th>
          <th>No. WhatsApp</th>
          <th>Jenis Layanan</th>
          <th>Tanggal Kirim</th>
          <th>Status</th>
          <th>Tanggal Isi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($recipients as $r)
          <tr>
            <td class="fw-semibold">{{ $r['name'] }}</td>
            <td>{{ $r['wa'] }}</td>
            <td>{{ $r['service'] }}</td>
            <td>{{ $r['sent_at'] ?? '-' }}</td>
            <td>
              @php
                $map = [
                  'sent' => 'Sudah dikirim',
                  'not_filled' => 'Belum diisi',
                  'filled' => 'Sudah isi',
                ];
              @endphp
              <span class="badge badge-soft">{{ $map[$r['status']] ?? $r['status'] }}</span>
            </td>
            <td>{{ $r['filled_at'] ?? '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center skm-muted py-4">Tidak ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@push('modals')
<div class="modal fade" id="modalAddRecipient" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border-radius: 16px;">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Penerima Survei</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <form method="POST" action="{{ route('admin-instansi.penerima.store') }}" id="formAddRecipient">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Nama</label>
              <input type="text" class="form-control" name="name" placeholder="Nama penerima" required>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Nomor WhatsApp*</label>
              <input type="text" class="form-control" name="wa" placeholder="contoh: 62812xxxxxxx" required>
              <div class="form-text">Gunakan format 62xxxxxxxxxx.</div>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold">Jenis Layanan*</label>
              <select class="form-select" name="service" id="serviceSelect" required>
                <option value="">Pilih layanan...</option>
                @foreach ($services as $s)
                  <option value="{{ $s }}">{{ $s }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold">Preview Pesan WhatsApp</label>
              <textarea class="form-control" rows="4" id="waPreview" readonly></textarea>
              <div class="form-text">
                Template mengikuti wireframe (undangan isi survei + link). :contentReference[oaicite:9]{index=9}
              </div>
            </div>

            <div class="col-12">
              <div class="skm-card p-3">
                <div class="fw-semibold mb-1">Informasi Penting</div>
                <ul class="mb-0 skm-muted">
                  <li>Link survei akan dibuat otomatis oleh backend (token unik).</li>
                  <li>Pengiriman WhatsApp membutuhkan integrasi API (mis. WA Gateway).</li>
                </ul>
              </div>
            </div>

            <input type="hidden" name="survey_url" id="surveyUrlHidden" value="{{ $exampleSurveyUrl }}">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Simpan & Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endpush
@endsection