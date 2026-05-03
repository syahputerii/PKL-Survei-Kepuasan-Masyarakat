@extends('layouts.admin-instansi')
@section('title', 'Daftar Penerima - Admin Instansi')
@section('page_title', 'Daftar Penerima')

@php
  $adminInstansi = auth('admin_instansi')->user();

  $adminInstansiId = $adminInstansi && $adminInstansi->id_instansi
      ? $adminInstansi->id_instansi
      : null;

  /*
    Link QR Admin Instansi.
    Jika admin punya id_instansi, QR diarahkan ke route scan instansi.
    Query src=qr_admin_instansi digunakan sebagai penanda bahwa link berasal dari QR admin instansi.
  */
  $adminInstansiQrUrl = $adminInstansiId
    ? route('masyarakat.scan-instansi', [
        'id_instansi' => $adminInstansiId,
        'src' => 'qr_admin_instansi',
      ])
    : route('masyarakat.dashboard');

  /*
    Link WhatsApp Admin Instansi.
    Jika admin punya id_instansi, link WhatsApp diarahkan ke route scan instansi.
    Query src=whatsapp_admin_instansi digunakan sebagai penanda bahwa link berasal dari pesan WhatsApp admin instansi.
  */
  $adminInstansiWhatsappUrl = $adminInstansiId
    ? route('masyarakat.scan-instansi', [
        'id_instansi' => $adminInstansiId,
        'src' => 'whatsapp_admin_instansi',
      ])
    : route('masyarakat.dashboard');

  $adminInstansiQrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
      ->size(220)
      ->margin(2)
      ->generate($adminInstansiQrUrl);

  $adminInstansiQrSvgPrint = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
      ->size(300)
      ->margin(2)
      ->generate($adminInstansiQrUrl);
@endphp

@section('content')
<div class="container-fluid px-0 ai-recipient-page">
  <div class="row g-3">

    <div class="col-12">
      <div class="recipient-hero">
        <div class="hero-badge">
          <i class="bi bi-people-fill"></i>
          Manajemen Penerima Survei
        </div>
        <div class="hero-title">Daftar Penerima Survei</div>
      </div>
    </div>

    <div class="col-12">
      <div class="skm-card recipient-shell p-3">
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

          <div class="d-flex flex-wrap gap-2">
            <button
              type="button"
              class="btn btn-outline-primary"
              data-bs-toggle="modal"
              data-bs-target="#modalQrSurvey"
            >
              <i class="bi bi-qr-code me-1"></i> QR Survei
            </button>

            @if ($isInstansiAktif)
              <button
                type="button"
                class="btn btn-add-recipient"
                data-bs-toggle="modal"
                data-bs-target="#modalAddRecipient"
              >
                <i class="bi bi-plus-lg me-1"></i> Tambah Penerima Baru
              </button>
            @else
              <button
                type="button"
                class="btn btn-add-recipient"
                disabled
                title="Instansi nonaktif, tombol tidak dapat digunakan"
              >
                <i class="bi bi-plus-lg me-1"></i> Tambah Penerima Baru
              </button>
            @endif
          </div>
        </div>

        <div class="skm-card filter-panel p-3 mb-3">
          <div class="section-title mb-1">Filter Data Penerima</div>

          <form method="GET" action="{{ route('admin-instansi.penerima') }}" class="row g-3" id="formFilterPenerima">
            <div class="col-12 col-md-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status" id="filterStatus">
                <option value="">Semua</option>
                <option value="queued" @selected(request('status')==='queued')>Dalam antrean</option>
                <option value="sending" @selected(request('status')==='sending')>Sedang dikirim</option>
                <option value="sent" @selected(request('status')==='sent')>Sudah dikirim</option>
                <option value="not_filled" @selected(request('status')==='not_filled')>Belum diisi</option>
                <option value="filled" @selected(request('status')==='filled')>Sudah isi</option>
                <option value="failed" @selected(request('status')==='failed')>Gagal kirim</option>
              </select>
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label">Tanggal Mulai</label>
              <input
                type="date"
                class="form-control"
                name="start_date"
                id="filterStartDate"
                value="{{ request('start_date') }}"
              >
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label">Tanggal Akhir</label>
              <input
                type="date"
                class="form-control"
                name="end_date"
                id="filterEndDate"
                value="{{ request('end_date') }}"
              >
            </div>

            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
              <button class="btn btn-primary btn-filter w-100" type="submit" id="btnFilterPenerima">
                <span class="btn-text">
                  <i class="bi bi-funnel me-1"></i> Filter Data
                </span>
                <span class="btn-loading d-none">
                  <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                  Memfilter...
                </span>
              </button>

              <a class="btn btn-reset w-100" href="{{ route('admin-instansi.penerima') }}">
                Reset
              </a>
            </div>
          </form>
        </div>

        <div class="summary-grid">
          <div class="skm-card summary-card summary-sent">
            <div class="summary-icon"><i class="bi bi-send-check"></i></div>
            <div class="summary-label">Sudah Dikirim</div>
            <div class="summary-value">{{ $summary['sent'] }}</div>
            <div class="summary-desc">Penerima yang sudah menerima undangan survei.</div>
          </div>

          <div class="skm-card summary-card summary-pending">
            <div class="summary-icon"><i class="bi bi-clock-history"></i></div>
            <div class="summary-label">Belum Diisi</div>
            <div class="summary-value">{{ $summary['not_filled'] }}</div>
            <div class="summary-desc">Penerima yang sudah dikirim namun belum mengisi survei.</div>
          </div>

          <div class="skm-card summary-card summary-filled">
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
                    'queued'     => 'Dalam antrean',
                    'sending'    => 'Sedang dikirim',
                    'sent'       => 'Sudah dikirim',
                    'not_filled' => 'Belum diisi',
                    'filled'     => 'Sudah isi',
                    'failed'     => 'Gagal kirim',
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
                          'queued' => 'badge-not-filled',
                          'sending' => 'badge-not-filled',
                          'sent' => 'badge-sent',
                          'not_filled' => 'badge-not-filled',
                          'filled' => 'badge-filled',
                          'failed' => 'badge-failed',
                          default => ''
                        };
                      @endphp

                      <span class="badge-soft {{ $statusClass }}">
                        @if($r['status'] === 'queued')
                          <i class="bi bi-hourglass-split"></i>
                        @elseif($r['status'] === 'sending')
                          <i class="bi bi-arrow-repeat"></i>
                        @elseif($r['status'] === 'sent')
                          <i class="bi bi-send"></i>
                        @elseif($r['status'] === 'not_filled')
                          <i class="bi bi-clock-history"></i>
                        @elseif($r['status'] === 'filled')
                          <i class="bi bi-check2-circle"></i>
                        @elseif($r['status'] === 'failed')
                          <i class="bi bi-x-circle"></i>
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

      <form method="POST" action="{{ route('admin-instansi.penerima.store') }}" id="formAddRecipient" novalidate>
        @csrf

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Nama*</label>
              <input
                type="text"
                class="form-control"
                name="name"
                id="nameInput"
                placeholder="Nama penerima"
              >
              <div class="invalid-feedback d-none" id="nameInlineError">
                Nama wajib diisi.
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">Nomor WhatsApp*</label>
              <input
                type="text"
                class="form-control"
                name="wa"
                id="waInput"
                placeholder="contoh: 62812xxxxxxx"
              >
              <div class="form-text">Gunakan format 62xxxxxxxxxx.</div>
              <div class="invalid-feedback d-none" id="waInlineError">
                Format nomor WhatsApp tidak valid. Gunakan format 62xxxxxxxxxx.
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">Jenis Layanan*</label>
              <select class="form-select" name="service" id="serviceSelect">
                <option value="">Pilih layanan...</option>
                @foreach ($services as $s)
                  <option value="{{ $s->id_layanan }}">{{ $s->nama_layanan }}</option>
                @endforeach
              </select>
              <div class="invalid-feedback d-none" id="serviceInlineError">
                Jenis layanan wajib dipilih.
              </div>
            </div>

            <div class="col-12">
              <div class="preview-box">
                <div class="preview-title">
                  <i class="bi bi-whatsapp text-success me-1"></i>
                  Preview Pesan WhatsApp
                </div>
                <textarea class="form-control" rows="5" id="waPreview" readonly></textarea>
              </div>
            </div>

            <input type="hidden" name="survey_url" id="surveyUrlHidden" value="{{ $adminInstansiWhatsappUrl }}">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>

          <button type="submit" class="btn btn-modal-submit" id="btnSubmitRecipient">
            <span class="btn-text">Simpan & Kirim</span>
            <span class="btn-loading d-none">
              <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
              Menyimpan...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade skm-modal" id="modalQrSurvey" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">QR Survei</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body text-center">
        <div class="mb-3 d-flex justify-content-center">
          {!! $adminInstansiQrSvg !!}
        </div>

        <p class="text-muted small mb-3" id="adminInstansiSurveyLink">
          {{ $adminInstansiQrUrl }}
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2">
          <a href="{{ route('admin-instansi.qr.download') }}"
             class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-download"></i>
            <span>Download QR</span>
          </a>

          <button type="button"
                  class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2"
                  onclick="copyAdminSurveyLink()">
            <i class="bi bi-link-45deg"></i>
            <span>Salin Link</span>
          </button>

          <button type="button"
                  class="btn btn-outline-dark btn-sm d-inline-flex align-items-center gap-2"
                  onclick="printAdminQrOnly()">
            <i class="bi bi-printer"></i>
            <span>Cetak</span>
          </button>
        </div>

        <div class="mt-3">
          <small class="text-muted">
            QR ini mengarahkan masyarakat ke survei dengan instansi Anda otomatis tertandai.
          </small>
        </div>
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
          Semua form wajib diisi.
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

<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
  <div id="adminQrToast"
       class="toast align-items-center text-bg-success border-0"
       role="alert"
       aria-live="assertive"
       aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        Link survei berhasil disalin.
      </div>
      <button type="button"
              class="btn-close btn-close-white me-2 m-auto"
              data-bs-dismiss="toast"
              aria-label="Close"></button>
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

  const nameInput = document.getElementById('nameInput');
  const nameInlineError = document.getElementById('nameInlineError');

  const serviceSelect = document.getElementById('serviceSelect');
  const serviceInlineError = document.getElementById('serviceInlineError');

  const waPreview = document.getElementById('waPreview');
  const surveyUrl = document.getElementById('surveyUrlHidden')?.value || '';
  const waInput = document.getElementById('waInput');
  const waInlineError = document.getElementById('waInlineError');

  const filterForm = document.getElementById('formFilterPenerima');
  const filterStartDate = document.getElementById('filterStartDate');
  const filterEndDate = document.getElementById('filterEndDate');

  const btnSubmitRecipient = document.getElementById('btnSubmitRecipient');
  const btnFilterPenerima = document.getElementById('btnFilterPenerima');

  const modalValidationWarningEl = document.getElementById('modalValidationWarning');
  const validationWarningText = document.getElementById('validationWarningText');
  const validationWarningModal = modalValidationWarningEl ? new bootstrap.Modal(modalValidationWarningEl) : null;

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

  function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;

    const textEl = button.querySelector('.btn-text');
    const loadingEl = button.querySelector('.btn-loading');

    if (isLoading) {
      button.disabled = true;

      if (textEl) textEl.classList.add('d-none');
      if (loadingEl) {
        loadingEl.classList.remove('d-none');
        loadingEl.classList.add('d-inline-flex', 'align-items-center');
      } else {
        button.textContent = loadingText;
      }
    } else {
      button.disabled = false;

      if (textEl) textEl.classList.remove('d-none');
      if (loadingEl) {
        loadingEl.classList.add('d-none');
        loadingEl.classList.remove('d-inline-flex', 'align-items-center');
      }
    }
  }

  function buildPreview(serviceName) {
    const layananText = serviceName ? `"${serviceName}"` : 'layanan yang dipilih';

    return `Halo!\n` +
      `Mohon bantu isi survei kepuasan untuk layanan ${layananText}.\n` +
      `Link survei: ${surveyUrl}\n` +
      `Terima kasih 🙏\n\n`;
  }

  function renderPreview() {
    const selected = serviceSelect?.selectedOptions?.[0];
    const serviceName = selected ? selected.text : '';

    if (waPreview) {
      waPreview.value = buildPreview(serviceName);
    }
  }

  function showAlert(type, msg) {
    alertEl.className = `alert alert-${type}`;
    alertEl.textContent = msg;
    alertEl.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, (m) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;',
    }[m]));
  }

  function buildStatusBadge(status) {
    const map = {
      queued: { label: 'Dalam antrean', cls: 'badge-not-filled', icon: 'bi-hourglass-split' },
      sending: { label: 'Sedang dikirim', cls: 'badge-not-filled', icon: 'bi-arrow-repeat' },
      sent: { label: 'Sudah dikirim', cls: 'badge-sent', icon: 'bi-send' },
      not_filled: { label: 'Belum diisi', cls: 'badge-not-filled', icon: 'bi-clock-history' },
      filled: { label: 'Sudah isi', cls: 'badge-filled', icon: 'bi-check2-circle' },
      failed: { label: 'Gagal kirim', cls: 'badge-failed', icon: 'bi-x-circle' }
    };

    const item = map[status] || { label: status || '-', cls: '', icon: 'bi-info-circle' };

    return `<span class="badge-soft ${item.cls}"><i class="bi ${item.icon}"></i>${escapeHtml(item.label)}</span>`;
  }

  function setFieldInvalid(input, errorEl, message) {
    if (!input) return;

    input.classList.add('is-invalid');

    if (errorEl) {
      errorEl.textContent = message;
      errorEl.classList.remove('d-none');
      errorEl.classList.add('d-block');
    }
  }

  function clearFieldInvalid(input, errorEl) {
    if (!input) return;

    input.classList.remove('is-invalid');

    if (errorEl) {
      errorEl.classList.add('d-none');
      errorEl.classList.remove('d-block');
    }
  }

  function validateNameField() {
    const value = (nameInput?.value || '').trim();

    if (!value) {
      setFieldInvalid(nameInput, nameInlineError, 'Nama wajib diisi.');
      return false;
    }

    clearFieldInvalid(nameInput, nameInlineError);
    return true;
  }

  function validateServiceField() {
    const value = serviceSelect?.value || '';

    if (!value) {
      setFieldInvalid(serviceSelect, serviceInlineError, 'Jenis layanan wajib dipilih.');
      return false;
    }

    clearFieldInvalid(serviceSelect, serviceInlineError);
    return true;
  }

  function validateWhatsappNumber() {
    const value = (waInput?.value || '').trim();
    const regex = /^62[0-9]{8,15}$/;

    if (!value) {
      setFieldInvalid(waInput, waInlineError, 'Nomor WhatsApp wajib diisi.');
      return false;
    }

    if (!regex.test(value)) {
      setFieldInvalid(waInput, waInlineError, 'Format nomor WhatsApp tidak valid. Gunakan format 62xxxxxxxxxx.');
      return false;
    }

    clearFieldInvalid(waInput, waInlineError);
    return true;
  }

  function validateRecipientForm() {
    const isNameValid = validateNameField();
    const isWaValid = validateWhatsappNumber();
    const isServiceValid = validateServiceField();

    return isNameValid && isWaValid && isServiceValid;
  }

  function resetRecipientFormState() {
    if (form) {
      form.reset();
    }

    clearFieldInvalid(nameInput, nameInlineError);
    clearFieldInvalid(waInput, waInlineError);
    clearFieldInvalid(serviceSelect, serviceInlineError);

    if (alertEl) {
      alertEl.classList.add('d-none');
      alertEl.textContent = '';
      alertEl.className = 'alert d-none';
    }

    setButtonLoading(btnSubmitRecipient, false);
    renderPreview();
  }

  serviceSelect?.addEventListener('change', function () {
    renderPreview();
    validateServiceField();
  });

  modalEl?.addEventListener('shown.bs.modal', renderPreview);

  nameInput?.addEventListener('input', validateNameField);
  nameInput?.addEventListener('blur', validateNameField);

  waInput?.addEventListener('input', validateWhatsappNumber);
  waInput?.addEventListener('blur', validateWhatsappNumber);

  filterForm?.addEventListener('submit', function (e) {
    const startDate = filterStartDate?.value || '';
    const endDate = filterEndDate?.value || '';

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (!startDate) {
      e.preventDefault();
      showValidationWarning('Tanggal mulai wajib diisi.');
      return;
    }

    if (!endDate) {
      e.preventDefault();
      showValidationWarning('Tanggal akhir wajib diisi.');
      return;
    }

    const startDateObj = new Date(startDate);
    const endDateObj = new Date(endDate);

    startDateObj.setHours(0, 0, 0, 0);
    endDateObj.setHours(0, 0, 0, 0);

    if (startDateObj > today) {
      e.preventDefault();
      showValidationWarning('Tanggal mulai tidak boleh melebihi hari ini.');
      return;
    }

    if (endDateObj > today) {
      e.preventDefault();
      showValidationWarning('Tanggal akhir tidak boleh melebihi hari ini.');
      return;
    }

    if (endDateObj < startDateObj) {
      e.preventDefault();
      showValidationWarning('Rentang tanggal tidak valid. Tanggal akhir harus sama atau setelah tanggal mulai.');
      return;
    }

    setButtonLoading(btnFilterPenerima, true, 'Memfilter...');
  });

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();

    if (!validateRecipientForm()) {
      showAlert('danger', 'Silakan lengkapi semua field dengan format yang benar.');
      return;
    }

    setButtonLoading(btnSubmitRecipient, true, 'Menyimpan...');

    try {
      const csrf =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
        form.querySelector('input[name="_token"]')?.value;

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

      try {
        data = JSON.parse(text);
      } catch (_) {}

      if (!res.ok || !data.ok) {
        if (data?.errors) {
          if (data.errors.name) {
            setFieldInvalid(nameInput, nameInlineError, data.errors.name[0] || 'Nama wajib diisi.');
          }

          if (data.errors.wa) {
            setFieldInvalid(waInput, waInlineError, data.errors.wa[0] || 'Format nomor WhatsApp tidak valid.');
          }

          if (data.errors.service) {
            setFieldInvalid(serviceSelect, serviceInlineError, data.errors.service[0] || 'Jenis layanan wajib dipilih.');
          }

          const firstKey = Object.keys(data.errors)[0];
          showAlert('danger', data.errors[firstKey]?.[0] || 'Terjadi kesalahan.');
        } else {
          if (res.status === 419) {
            showAlert('danger', 'CSRF token mismatch. Pastikan meta csrf-token ada di layout dan domain akses tetap sama.');
          } else {
            showAlert('danger', data.message || 'Proses gagal.');
          }
        }

        return;
      }

      showAlert('success', data.message || 'Penerima tersimpan dan pesan masuk antrean pengiriman.');

      const recipient = data.recipient;

      if (recipient) {
        const tbody = document.querySelector('#recipientsTable tbody');
        const emptyRow = document.getElementById('emptyRow');

        if (emptyRow) {
          emptyRow.remove();
        }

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

      const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      modal.hide();

    } catch (err) {
      console.error(err);
      showAlert('danger', 'Terjadi error jaringan/server.');
    } finally {
      setButtonLoading(btnSubmitRecipient, false);
    }
  });

  modalEl?.addEventListener('hidden.bs.modal', function () {
    resetRecipientFormState();
  });
});

function copyAdminSurveyLink() {
  const surveyUrl = @json($adminInstansiQrUrl);
  const toastEl = document.getElementById('adminQrToast');
  const toastBody = toastEl.querySelector('.toast-body');

  navigator.clipboard.writeText(surveyUrl)
    .then(() => {
      toastEl.classList.remove('text-bg-danger');
      toastEl.classList.add('text-bg-success');
      toastBody.textContent = 'Link survei berhasil disalin.';

      const toast = new bootstrap.Toast(toastEl, { delay: 2000 });
      toast.show();
    })
    .catch(() => {
      toastEl.classList.remove('text-bg-success');
      toastEl.classList.add('text-bg-danger');
      toastBody.textContent = 'Gagal menyalin link survei.';

      const toast = new bootstrap.Toast(toastEl, { delay: 2500 });
      toast.show();
    });
}

function printAdminQrOnly() {
  const surveyUrl = @json($adminInstansiQrUrl);
  const qrSvg = @json($adminInstansiQrSvgPrint);

  const printWindow = window.open('', '_blank', 'width=800,height=600');

  printWindow.document.write(`
    <html>
      <head>
        <title>Cetak QR Survei</title>
        <style>
          body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 40px;
          }

          .wrapper {
            max-width: 500px;
            margin: 0 auto;
          }

          svg {
            width: 300px;
            height: auto;
            margin-bottom: 20px;
          }

          h2 {
            margin-bottom: 10px;
          }

          p {
            color: #555;
            word-break: break-all;
            font-size: 13px;
          }

          .note {
            margin-top: 12px;
            color: #666;
            font-size: 13px;
            line-height: 1.5;
          }
        </style>
      </head>

      <body>
        <div class="wrapper">
          <h2>QR Survei Kepuasan Masyarakat</h2>
          ${qrSvg}
          <p>${surveyUrl}</p>
          <div class="note">
            QR ini mengarahkan responden ke survei dengan instansi otomatis tertandai.
          </div>
        </div>
      </body>
    </html>
  `);

  printWindow.document.close();
  printWindow.focus();

  setTimeout(() => {
    printWindow.print();
  }, 500);
}
</script>
@endpush

@endsection