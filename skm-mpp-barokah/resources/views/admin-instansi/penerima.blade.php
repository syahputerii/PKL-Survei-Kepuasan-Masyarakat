@extends('layouts.admin-instansi')
@section('title', 'Daftar Penerima - Admin Instansi')
@section('page_title', 'Daftar Penerima')

@push('styles')
<style>
  :root{
    --ai-primary:#1d4ed8;
    --ai-secondary:#3b82f6;
    --ai-accent:#06b6d4;
    --ai-success:#10b981;
    --ai-warning:#f59e0b;
    --ai-danger:#ef4444;
    --ai-info:#0ea5e9;
    --ai-dark:#0f172a;
    --ai-text:#334155;
    --ai-muted:#64748b;
    --ai-border:rgba(148,163,184,.18);
    --ai-soft-bg:#f8fbff;
  }

  body{
    background: linear-gradient(180deg, #f5f9ff 0%, #eef5ff 100%);
  }

  .recipient-hero{
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    padding: 28px;
    margin-bottom: 22px;
    background:
      radial-gradient(circle at top right, rgba(255,255,255,.30), transparent 30%),
      radial-gradient(circle at bottom left, rgba(255,255,255,.18), transparent 28%),
      linear-gradient(135deg, #1d4ed8 0%, #2563eb 45%, #06b6d4 100%);
    color: #fff;
    box-shadow: 0 18px 45px rgba(37, 99, 235, 0.22);
  }

  .recipient-hero::before{
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    top: -80px;
    right: -70px;
  }

  .recipient-hero::after{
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
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.1);
  }

  .recipient-shell::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 5px;
    background: linear-gradient(90deg, var(--ai-primary), var(--ai-accent));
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

  .recipient-toolbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1rem;
    flex-wrap:wrap;
    margin-bottom:1.25rem;
  }

  .btn-add-recipient{
    border:none;
    border-radius:14px;
    padding:.85rem 1.15rem;
    font-weight:700;
    color:#fff;
    background:linear-gradient(135deg, #2563eb, #3b82f6);
    box-shadow:0 12px 24px rgba(37,99,235,.14);
    transition:all .25s ease;
  }

  .btn-add-recipient:hover{
    transform:translateY(-2px);
    color:#fff;
    background:linear-gradient(135deg, #1d4ed8, #2563eb);
  }

  .filter-panel{
    border-radius: 20px;
    background: linear-gradient(180deg, rgba(255,255,255,.98) 0%, rgba(248,250,252,.98) 100%);
  }

  .form-label{
    font-weight:700;
    color:#1e293b;
    margin-bottom:.45rem;
  }

  .form-control,
  .form-select{
    border-radius:14px;
    border:1px solid #dbe4f0;
    min-height:48px;
    padding:.75rem .95rem;
    color:#1e293b;
    box-shadow:none !important;
    background:#fff;
  }

  .form-control:focus,
  .form-select:focus{
    border-color:#93c5fd;
    box-shadow:0 0 0 .2rem rgba(59,130,246,.12) !important;
  }

  .btn-filter{
    min-height:48px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg, #2563eb, #3b82f6);
    font-weight:700;
    box-shadow:0 12px 24px rgba(37,99,235,.14);
  }

  .btn-filter:hover{
    background:linear-gradient(135deg, #1d4ed8, #2563eb);
  }

  .btn-reset{
    min-height:48px;
    border-radius:14px;
    font-weight:700;
    border:1px solid #d7deea;
    color:#475569;
    background:#fff;
  }

  .btn-reset:hover{
    background:#f8fafc;
    color:#1e293b;
  }

  .summary-grid{
    display:grid;
    grid-template-columns:repeat(3, minmax(0,1fr));
    gap:16px;
    margin-bottom:1.5rem;
  }

  .summary-card{
    color:#fff;
    border:none;
  }

  .summary-sent{
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);
    box-shadow: 0 16px 35px rgba(37, 99, 235, .18);
  }

  .summary-pending{
    background: linear-gradient(135deg, #d97706 0%, #f59e0b 55%, #fbbf24 100%);
    box-shadow: 0 16px 35px rgba(245, 158, 11, .16);
  }

  .summary-filled{
    background: linear-gradient(135deg, #0f766e 0%, #14b8a6 55%, #2dd4bf 100%);
    box-shadow: 0 16px 35px rgba(20, 184, 166, .16);
  }

  .summary-icon{
    width:54px;
    height:54px;
    border-radius:16px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:rgba(255,255,255,.16);
    border:1px solid rgba(255,255,255,.18);
    font-size:1.2rem;
    margin-bottom:.9rem;
  }

  .summary-label{
    font-size:.92rem;
    font-weight:600;
    opacity:.95;
  }

  .summary-value{
    font-size:2.4rem;
    font-weight:800;
    line-height:1;
    margin:.55rem 0 .35rem;
    letter-spacing:-.02em;
  }

  .summary-desc{
    color:rgba(255,255,255,.9);
    font-size:.9rem;
    line-height:1.55;
  }

  .badge-soft{
    display:inline-flex;
    align-items:center;
    gap:.35rem;
    padding:.5rem .8rem;
    border-radius:999px;
    font-size:.8rem;
    font-weight:700;
    border:1px solid transparent;
  }

  .badge-soft-dark{
    display:inline-flex;
    align-items:center;
    padding:.45rem .8rem;
    border-radius:999px;
    font-size:.78rem;
    font-weight:700;
    background:#eff6ff;
    color:var(--ai-primary);
    border:1px solid #dbeafe;
  }

  .badge-sent{
    background:#e0f2fe;
    color:#0369a1;
    border-color:#bae6fd;
  }

  .badge-not-filled{
    background:#fef3c7;
    color:#b45309;
    border-color:#fde68a;
  }

  .badge-filled{
    background:#dcfce7;
    color:#15803d;
    border-color:#bbf7d0;
  }

  .table-card{
    background:
      radial-gradient(circle at top right, rgba(14,165,233,.05), transparent 24%),
      linear-gradient(180deg, rgba(255,255,255,.98) 0%, rgba(248,250,252,.98) 100%);
  }

  .table-headbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:1rem;
    padding:18px 20px;
    border-bottom:1px solid #edf2f7;
  }

  .table-responsive{
    border-radius:0 0 22px 22px;
  }

  #recipientsTable{
    margin-bottom:0;
  }

  #recipientsTable thead th{
    background:#f8fbff;
    color:#334155;
    font-size:.9rem;
    font-weight:800;
    padding:1rem .95rem;
    border-bottom:1px solid #e2e8f0;
    white-space:nowrap;
  }

  #recipientsTable tbody td{
    padding:1rem .95rem;
    color:#334155;
    border-color:#eef2f7;
    vertical-align:middle;
  }

  #recipientsTable tbody tr{
    transition:.2s ease;
  }

  #recipientsTable tbody tr:hover{
    background:#f9fbff;
  }

  .recipient-name{
    display:flex;
    align-items:center;
    gap:.85rem;
  }

  .recipient-avatar{
    width:42px;
    height:42px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg, #dbeafe, #bfdbfe);
    color:#1d4ed8;
    font-weight:800;
    flex-shrink:0;
    text-transform:uppercase;
  }

  .recipient-meta small{
    display:block;
    color:#94a3b8;
    margin-top:2px;
  }

  .empty-state{
    padding:3rem 1rem;
    text-align:center;
  }

  .empty-state-icon{
    width:72px;
    height:72px;
    margin:0 auto 1rem;
    border-radius:22px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg, #dbeafe, #e0f2fe);
    color:#2563eb;
    font-size:1.65rem;
  }

  .info-box{
    border-radius:18px;
    background: linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
    border:1px dashed #bfdbfe;
    padding:16px 18px;
  }

  .preview-box{
    border-radius:18px;
    background: linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
    border:1px solid #dbeafe;
    padding:14px;
  }

  .preview-title,
  .info-box-title{
    font-weight:800;
    color:#1e293b;
    margin-bottom:.65rem;
  }

  .info-box ul{
    margin-bottom:0;
    padding-left:1.1rem;
    color:#64748b;
  }

  .info-box li + li{
    margin-top:.35rem;
  }

  .alert{
    border:none;
    border-radius:16px;
    padding:1rem 1.1rem;
    font-weight:600;
  }

  .alert-success{
    background:#dcfce7;
    color:#166534;
  }

  .alert-danger{
    background:#fee2e2;
    color:#991b1b;
  }

  .skm-modal .modal-content{
    border:0;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 24px 70px rgba(15,23,42,.18);
  }

  .skm-modal .modal-header{
    position:relative;
    border-bottom:1px solid rgba(0,0,0,.05);
    padding:18px 20px;
    background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
  }

  .skm-modal .modal-header::before{
    content:"";
    position:absolute;
    inset:0 0 auto 0;
    height:5px;
    background:linear-gradient(90deg, var(--ai-primary), var(--ai-accent));
  }

  .skm-modal .modal-title{
    font-weight:800;
    color:var(--ai-dark);
    letter-spacing:.2px;
  }

  .skm-modal .modal-body{
    padding:20px;
    background:#fff;
  }

  .skm-modal .modal-footer{
    border-top:1px solid rgba(0,0,0,.05);
    padding:16px 20px;
    gap:10px;
    background:#fcfdff;
  }

  .skm-modal textarea[readonly]{
    background:#f8fbff;
    min-height:120px;
  }

  .btn-modal-cancel{
    border-radius:14px;
    font-weight:700;
    border:1px solid #d7deea;
    color:#475569;
    background:#fff;
    padding:.78rem 1rem;
  }

  .btn-modal-submit{
    border:none;
    border-radius:14px;
    font-weight:700;
    color:#fff;
    padding:.78rem 1.1rem;
    background:linear-gradient(135deg, #2563eb, #3b82f6);
    box-shadow:0 12px 24px rgba(37,99,235,.14);
  }

  .btn-modal-submit:hover{
    color:#fff;
    background:linear-gradient(135deg, #1d4ed8, #2563eb);
  }

  @media (max-width: 991.98px){
    .hero-title{
      font-size:1.3rem;
    }

    .summary-grid{
      grid-template-columns:1fr;
    }

    .summary-value{
      font-size:2.1rem;
    }
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-0">
  <div class="row g-4">

    <div class="col-12">
      <div class="recipient-hero">
        <div class="hero-badge">
          <i class="bi bi-people-fill"></i>
          Manajemen Penerima Survei
        </div>
        <div class="hero-title">Kelola Penerima Survei dengan Lebih Rapi dan Interaktif</div>
      </div>
    </div>

    <div class="col-12">
      <div class="skm-card recipient-shell p-4">
        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div id="ajaxAlert" class="alert d-none" role="alert"></div>

        <div class="recipient-toolbar">
          <div>
            <div class="section-title">Daftar Penerima</div>
          </div>

          <button type="button" class="btn btn-add-recipient"
                  data-bs-toggle="modal" data-bs-target="#modalAddRecipient">
            <i class="bi bi-plus-lg me-1"></i> Tambah Penerima Baru
          </button>
        </div>

        <div class="skm-card filter-panel p-4 mb-4">
          <div class="section-title mb-1">Filter Data Penerima</div>

          <form method="GET" action="{{ route('admin-instansi.penerima') }}" class="row g-3">
            <div class="col-12 col-md-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="">Semua</option>
                <option value="sent" @selected(request('status')==='sent')>Sudah dikirim</option>
                <option value="not_filled" @selected(request('status')==='not_filled')>Belum diisi</option>
                <option value="filled" @selected(request('status')==='filled')>Sudah isi</option>
              </select>
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label">Tanggal Mulai</label>
              <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label">Tanggal Akhir</label>
              <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
            </div>

            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
              <button class="btn btn-primary btn-filter w-100" type="submit">
                <i class="bi bi-funnel me-1"></i> Filter Data
              </button>
              <a class="btn btn-reset w-100" href="{{ route('admin-instansi.penerima') }}">
                Reset
              </a>
            </div>
          </form>
        </div>

        <div class="summary-grid">
          <div class="skm-card summary-card summary-sent p-4">
            <div class="summary-icon"><i class="bi bi-send-check"></i></div>
            <div class="summary-label">Sudah Dikirim</div>
            <div class="summary-value">{{ $summary['sent'] }}</div>
            <div class="summary-desc">Penerima yang sudah menerima undangan survei.</div>
          </div>

          <div class="skm-card summary-card summary-pending p-4">
            <div class="summary-icon"><i class="bi bi-clock-history"></i></div>
            <div class="summary-label">Belum Diisi</div>
            <div class="summary-value">{{ $summary['not_filled'] }}</div>
            <div class="summary-desc">Penerima yang sudah dikirim namun belum mengisi survei.</div>
          </div>

          <div class="skm-card summary-card summary-filled p-4">
            <div class="summary-icon"><i class="bi bi-check2-circle"></i></div>
            <div class="summary-label">Sudah Isi</div>
            <div class="summary-value">{{ $summary['filled'] }}</div>
            <div class="summary-desc">Penerima yang telah menyelesaikan pengisian survei.</div>
          </div>
        </div>

        <div class="skm-card table-card">
          <div class="table-headbar">
            <div>
              <div class="section-title">Data Penerima Survei</div>
            </div>
            <span class="badge-soft-dark">
              <i class="bi bi-table"></i> Total Data: {{ count($recipients) }}
            </span>
          </div>

          <div class="table-responsive">
            <table class="table align-middle" id="recipientsTable">
              <thead>
                <tr>
                  <th style="min-width:220px;">Nama</th>
                  <th style="min-width:150px;">No. WhatsApp</th>
                  <th style="min-width:170px;">Jenis Layanan</th>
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
                    <td>
                      <div class="recipient-name">
                        <div class="recipient-avatar">
                          {{ strtoupper(substr($r['name'], 0, 1)) }}
                        </div>
                        <div class="recipient-meta">
                          <div class="fw-bold">{{ $r['name'] }}</div>
                          <small>Penerima survei</small>
                        </div>
                      </div>
                    </td>
                    <td>{{ $r['wa'] }}</td>
                    <td>{{ $r['service'] }}</td>
                    <td>{{ $r['sent_at'] ?? '-' }}</td>
                    <td>
                      @php
                        $statusClass = match($r['status']) {
                          'sent' => 'badge-sent',
                          'not_filled' => 'badge-not-filled',
                          'filled' => 'badge-filled',
                          default => ''
                        };
                      @endphp

                      <span class="badge-soft {{ $statusClass }}">
                        @if($r['status'] === 'sent')
                          <i class="bi bi-send"></i>
                        @elseif($r['status'] === 'not_filled')
                          <i class="bi bi-clock-history"></i>
                        @elseif($r['status'] === 'filled')
                          <i class="bi bi-check2-circle"></i>
                        @else
                          <i class="bi bi-info-circle"></i>
                        @endif
                        {{ $map[$r['status']] ?? $r['status'] }}
                      </span>
                    </td>
                    <td>{{ $r['filled_at'] ?? '-' }}</td>
                  </tr>
                @empty
                  <tr id="emptyRow">
                    <td colspan="6">
                      <div class="empty-state">
                        <div class="empty-state-icon">
                          <i class="bi bi-inbox"></i>
                        </div>
                        <div class="fw-bold text-dark mb-1">Tidak ada data penerima</div>
                        <div class="text-muted small">Klik tombol “Tambah Penerima Baru” untuk menambahkan penerima survei.</div>
                      </div>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

@push('modals')
<div class="modal fade skm-modal" id="modalAddRecipient" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Penerima Survei</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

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
              <div class="preview-box">
                <div class="preview-title">
                  <i class="bi bi-whatsapp text-success me-1"></i>
                  Preview Pesan WhatsApp
                </div>
                <textarea class="form-control" rows="4" id="waPreview" readonly></textarea>
                <div class="form-text mt-2">Preview akan menyesuaikan layanan dan link survei.</div>
              </div>
            </div>

            <div class="col-12">
              <div class="info-box">
                <div class="info-box-title">Informasi Penting</div>
                <ul class="small">
                  <li>Link survei dibuat otomatis oleh backend dengan token unik.</li>
                  <li>Pengiriman WhatsApp membutuhkan integrasi API seperti WA Gateway atau Fonnte.</li>
                  <li>Pastikan nomor WhatsApp aktif dan format nomor sudah benar.</li>
                </ul>
              </div>
            </div>

            <input type="hidden" name="survey_url" id="surveyUrlHidden" value="{{ $exampleSurveyUrl }}">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-modal-submit">Simpan & Kirim</button>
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

  function buildStatusBadge(status) {
    const map = {
      sent: {
        label: 'Sudah dikirim',
        cls: 'badge-sent',
        icon: 'bi-send'
      },
      not_filled: {
        label: 'Belum diisi',
        cls: 'badge-not-filled',
        icon: 'bi-clock-history'
      },
      filled: {
        label: 'Sudah isi',
        cls: 'badge-filled',
        icon: 'bi-check2-circle'
      }
    };

    const item = map[status] || {
      label: status || '-',
      cls: '',
      icon: 'bi-info-circle'
    };

    return `<span class="badge-soft ${item.cls}"><i class="bi ${item.icon}"></i>${escapeHtml(item.label)}</span>`;
  }

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();

    const submitBtn = form.querySelector('button[type="submit"]');
    const oldText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Mengirim...';

    try {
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
        credentials: "same-origin",
      });

      const text = await res.text();
      let data = {};
      try { data = JSON.parse(text); } catch (_) {}

      if (!res.ok || !data.ok) {
        if (data?.errors) {
          const firstKey = Object.keys(data.errors)[0];
          showAlert('danger', data.errors[firstKey]?.[0] || 'Terjadi kesalahan.');
        } else {
          if (res.status === 419) {
            showAlert('danger', 'CSRF token mismatch. Pastikan meta csrf-token ada di layout dan domain akses tetap sama.');
          } else {
            showAlert('danger', data.message || 'Pengiriman gagal.');
          }
        }
        return;
      }

      showAlert('success', data.message || 'Penerima tersimpan & pesan WhatsApp terkirim.');

      const recipient = data.recipient;
      if (recipient) {
        const tbody = document.querySelector('#recipientsTable tbody');
        const emptyRow = document.getElementById('emptyRow');
        if (emptyRow) emptyRow.remove();

        const initial = (recipient.name || 'P').trim().charAt(0).toUpperCase();

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>
            <div class="recipient-name">
              <div class="recipient-avatar">${escapeHtml(initial)}</div>
              <div class="recipient-meta">
                <div class="fw-bold">${escapeHtml(recipient.name)}</div>
                <small>Penerima survei</small>
              </div>
            </div>
          </td>
          <td>${escapeHtml(recipient.wa)}</td>
          <td>${escapeHtml(recipient.service)}</td>
          <td>${escapeHtml(recipient.sent_at || '-')}</td>
          <td>${buildStatusBadge(recipient.status)}</td>
          <td>${escapeHtml(recipient.filled_at || '-')}</td>
        `;
        tbody.prepend(tr);
      }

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