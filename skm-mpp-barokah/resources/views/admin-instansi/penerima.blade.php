@extends('layouts.admin-instansi')
@section('title', 'Daftar Penerima - Admin Instansi')
@section('page_title', 'Daftar Penerima')

@push('styles')
<style>
  .skm-section-title { font-weight: 700; }

  .badge-soft{
    display:inline-flex;
    align-items:center;
    gap:.4rem;
    padding:.45rem .7rem;
    border-radius:999px;
    background:#f3f4f6;
    color:#374151;
    font-weight:600;
    font-size:.85rem;
  }

  .skm-modal .modal-content{
    border:0;
    border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,.2);
  }
  .skm-modal .modal-header{
    border-bottom:1px solid rgba(0,0,0,.06);
    padding:16px 18px;
  }
  .skm-modal .modal-title{
    font-weight:800;
    letter-spacing:.2px;
  }
  .skm-modal .modal-body{
    padding:18px;
  }
  .skm-modal .modal-footer{
    border-top:1px solid rgba(0,0,0,.06);
    padding:14px 18px;
    gap:10px;
  }
  .skm-modal textarea[readonly]{ background:#f7f7f7; }
</style>
@endpush

@section('content')
<div class="skm-card p-4">

  {{-- ALERT (SERVER-SIDE) --}}
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- ALERT (AJAX, NO RELOAD) --}}
  <div id="ajaxAlert" class="alert d-none" role="alert"></div>

  {{-- FILTER + ACTIONS --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="skm-section-title">Daftar Penerima</div>
      <div class="text-muted small">Kelola penerima survei dan kirim undangan melalui WhatsApp.</div>
    </div>
    <button type="button" class="btn btn-outline-primary"
            data-bs-toggle="modal" data-bs-target="#modalAddRecipient">
      <i class="bi bi-plus-lg me-1"></i> Tambah Penerima Baru
    </button>
  </div>

  <form method="GET" action="{{ route('admin-instansi.penerima') }}" class="row g-3">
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

    <div class="col-12 col-md-3 d-flex align-items-end gap-2">
      <button class="btn btn-primary w-100" type="submit">
        <i class="bi bi-funnel me-1"></i> Filter Data
      </button>
      <a class="btn btn-outline-secondary w-100" href="{{ route('admin-instansi.penerima') }}">
        Reset
      </a>
    </div>
  </form>

  <hr class="my-4">

  {{-- SUMMARY --}}
  <div class="d-flex flex-wrap gap-2 mb-3">
    <span class="badge-soft"><i class="bi bi-send"></i> Sudah dikirim: {{ $summary['sent'] }}</span>
    <span class="badge-soft"><i class="bi bi-clock-history"></i> Belum diisi: {{ $summary['not_filled'] }}</span>
    <span class="badge-soft"><i class="bi bi-check2-circle"></i> Sudah isi: {{ $summary['filled'] }}</span>
  </div>

  {{-- TABLE --}}
  <div class="table-responsive">
    <table class="table align-middle" id="recipientsTable">
      <thead class="table-light">
        <tr>
          <th style="min-width:180px;">Nama</th>
          <th style="min-width:150px;">No. WhatsApp</th>
          <th style="min-width:160px;">Jenis Layanan</th>
          <th style="min-width:140px;">Tanggal Kirim</th>
          <th style="min-width:130px;">Status</th>
          <th style="min-width:140px;">Tanggal Isi</th>
        </tr>
      </thead>
      <tbody>
        @php
          $map = [
            'sent' => 'Sudah dikirim',
            'not_filled' => 'Belum diisi',
            'filled' => 'Sudah isi',
          ];
        @endphp

        @forelse ($recipients as $r)
          <tr>
            <td class="fw-semibold">{{ $r['name'] }}</td>
            <td>{{ $r['wa'] }}</td>
            <td>{{ $r['service'] }}</td>
            <td>{{ $r['sent_at'] ?? '-' }}</td>
            <td>
              <span class="badge-soft">
                {{ $map[$r['status']] ?? $r['status'] }}
              </span>
            </td>
            <td>{{ $r['filled_at'] ?? '-' }}</td>
          </tr>
        @empty
          <tr id="emptyRow">
            <td colspan="6" class="text-center text-muted py-5">
              <div class="fw-semibold mb-1">Tidak ada data penerima</div>
              <div class="small">Klik tombol “Tambah Penerima Baru” untuk menambahkan penerima survei.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- MODAL --}}
@push('modals')
<div class="modal fade skm-modal" id="modalAddRecipient" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Penerima Survei</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      {{-- action tetap ada sebagai fallback non-AJAX --}}
      <form method="POST" action="{{ route('admin-instansi.penerima.store') }}" id="formAddRecipient">
        @csrf

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="name" placeholder="Nama penerima" required>
            </div>

            <div class="col-12">
              <label class="form-label">Nomor WhatsApp*</label>
              <input type="text" class="form-control" name="wa" placeholder="contoh: 62812xxxxxxx" required>
              <div class="form-text">Gunakan format 62xxxxxxxxxx.</div>
            </div>

            <div class="col-12">
              <label class="form-label">Jenis Layanan*</label>
              <select class="form-select" name="service" id="serviceSelect" required>
                <option value="">Pilih layanan...</option>
                @foreach ($services as $s)
                  <option value="{{ $s->id_layanan }}">{{ $s->nama_layanan }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-12">
              <label class="form-label">Preview Pesan WhatsApp</label>
              <textarea class="form-control" rows="4" id="waPreview" readonly></textarea>
              <div class="form-text">Preview akan menyesuaikan layanan dan link survei.</div>
            </div>

            <div class="col-12">
              <div class="p-3 rounded" style="background:#f8fafc; border:1px solid rgba(0,0,0,.06);">
                <div class="fw-semibold mb-1">Informasi Penting</div>
                <ul class="mb-0 text-muted small">
                  <li>Link survei dibuat otomatis oleh backend (token unik).</li>
                  <li>Pengiriman WhatsApp membutuhkan integrasi API (mis. WA Gateway / Fonnte).</li>
                </ul>
              </div>
            </div>

            {{-- contoh link untuk preview (token asli dibuat saat submit) --}}
            <input type="hidden" name="survey_url" id="surveyUrlHidden" value="{{ $exampleSurveyUrl }}">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan & Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formAddRecipient');
  const modalEl = document.getElementById('modalAddRecipient');
  const alertEl = document.getElementById('ajaxAlert');

  const serviceSelect = document.getElementById('serviceSelect');
  const waPreview = document.getElementById('waPreview');
  const surveyUrl = document.getElementById('surveyUrlHidden')?.value || '';

  // --- Preview Pesan (fitur lama tetap ada) ---
  function buildPreview(serviceName) {
    const layanan = serviceName ? ` layanan "${serviceName}"` : ' layanan';
    return `Halo! Kami mengundang Anda untuk mengisi survei kepuasan${layanan} yang baru saja Anda terima.\n` +
           `Klik link berikut: ${surveyUrl}\n` +
           `Terima kasih! 🙏`;
  }

  function renderPreview() {
    const selected = serviceSelect?.selectedOptions?.[0];
    const serviceName = selected ? selected.text : '';
    if (waPreview) waPreview.value = buildPreview(serviceName);
  }

  serviceSelect?.addEventListener('change', renderPreview);
  modalEl?.addEventListener('shown.bs.modal', renderPreview);

  // --- Helper alert (AJAX) ---
  function showAlert(type, msg) {
    alertEl.className = `alert alert-${type}`;
    alertEl.textContent = msg;
    alertEl.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, (m) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[m]));
  }

  // --- AJAX Submit (kirim WA tanpa reload) ---
  form?.addEventListener('submit', async (e) => {
    e.preventDefault();

    const submitBtn = form.querySelector('button[type="submit"]');
    const oldText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Mengirim...';

    try {
      // ambil csrf dari meta (utama) atau dari input _token (fallback)
      const csrf =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || form.querySelector('input[name="_token"]')?.value;

      const fd = new FormData(form);

      const res = await fetch("{{ route('admin-instansi.penerima.store.ajax') }}", {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": csrf,
          "Accept": "application/json",
        },
        body: fd,
        credentials: "same-origin", // ✅ penting agar cookie session ikut
      });

      // kalau 419/HTML error, json() bisa gagal -> handle aman
      const text = await res.text();
      let data = {};
      try { data = JSON.parse(text); } catch (_) {}

      if (!res.ok || !data.ok) {
        // validasi laravel biasanya {errors:{...}}
        if (data?.errors) {
          const firstKey = Object.keys(data.errors)[0];
          showAlert('danger', data.errors[firstKey]?.[0] || 'Terjadi kesalahan.');
        } else {
          // kalau CSRF mismatch sering tampil HTML, maka data kosong
          if (res.status === 419) {
            showAlert('danger', 'CSRF token mismatch. Pastikan meta csrf-token ada di layout dan kamu tidak membuka dari domain berbeda (localhost vs 127.0.0.1).');
          } else {
            showAlert('danger', data.message || 'Pengiriman gagal.');
          }
        }
        return;
      }

      showAlert('success', data.message || 'Penerima tersimpan & pesan WhatsApp terkirim.');

      // Tambah baris baru ke tabel (tanpa reload)
      const recipient = data.recipient;
      if (recipient) {
        const tbody = document.querySelector('#recipientsTable tbody');
        const map = { sent: 'Sudah dikirim', not_filled: 'Belum diisi', filled: 'Sudah isi' };

        // hapus row kosong jika ada
        const emptyRow = document.getElementById('emptyRow');
        if (emptyRow) emptyRow.remove();

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="fw-semibold">${escapeHtml(recipient.name)}</td>
          <td>${escapeHtml(recipient.wa)}</td>
          <td>${escapeHtml(recipient.service)}</td>
          <td>${escapeHtml(recipient.sent_at || '-')}</td>
          <td><span class="badge-soft">${escapeHtml(map[recipient.status] || recipient.status)}</span></td>
          <td>${escapeHtml(recipient.filled_at || '-')}</td>
        `;
        tbody.prepend(tr);
      }

      // reset form + update preview + tutup modal
      form.reset();
      renderPreview();

      const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      modal.hide();

    } catch (err) {
      console.error(err);
      showAlert('danger', 'Terjadi error jaringan/server.');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = oldText;
    }
  });
});
</script>
@endpush

@endsection