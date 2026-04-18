@extends('layouts.super-admin')

@section('title', 'Pertanyaan Kuesioner')
@section('page-title', 'Pertanyaan Kuesioner')

@push('styles')
<style>
    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: none !important;
    }

    .invalid-feedback {
        display: block;
        font-size: 0.875rem;
        color: #dc3545;
        margin-top: 6px;
    }

    .sa-success-modal .modal-dialog {
        max-width: 420px;
    }

    .sa-success-modal .modal-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
    }

    .sa-success-modal__icon {
        width: 58px;
        height: 58px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        background: #e8f5ec;
        color: #198754;
        font-size: 28px;
    }

    .sa-success-modal__title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        line-height: 1.35;
    }

    .sa-success-modal__text {
        color: #475569;
        font-size: 14px;
        margin-bottom: 18px;
        line-height: 1.5;
    }

    .sa-success-modal__btn {
        border: 0;
        border-radius: 999px;
        padding: 10px 20px;
        width: 100%;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(90deg, #2563eb, #60a5fa);
    }

    .sa-success-modal__btn:hover {
        color: #fff;
        opacity: .95;
    }

    #topAlertBox {
        transition: all 0.25s ease;
        min-width: 280px;
        max-width: 340px;
    }
</style>
@endpush

@section('content')
<div class="sa-pertanyaan-page">

    {{-- HERO --}}
    <div class="sa-pertanyaan-hero mb-3">
        <div class="sa-pertanyaan-hero__content">
            <div>
                <div class="sa-pertanyaan-hero__badge">
                    <i class="bi bi-ui-checks-grid me-2"></i>
                    Manajemen Kuesioner
                </div>
                <h3 class="sa-pertanyaan-hero__title mb-2">Pertanyaan Kuesioner</h3>
            </div>

            <div class="sa-pertanyaan-hero__action">
                <button class="btn sa-btn-primary-color"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahPertanyaan">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Pertanyaan
                </button>
            </div>
        </div>
    </div>

    {{-- PANEL --}}
    <div class="sa-pertanyaan-panel">
        <div class="sa-pertanyaan-panel__top">
            <div class="sa-pertanyaan-info">
                <div class="sa-pertanyaan-info__item">
                    <div class="sa-pertanyaan-info__icon bg-primary-subtle text-primary">
                        <i class="bi bi-patch-question"></i>
                    </div>
                    <div>
                        <div class="sa-pertanyaan-info__label">Total Pertanyaan</div>
                        <div class="sa-pertanyaan-info__value">
                            <span id="qaTotal">—</span>
                        </div>
                    </div>
                </div>

                <div class="sa-pertanyaan-info__item">
                    <div class="sa-pertanyaan-info__icon bg-info-subtle text-info">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="sa-pertanyaan-info__label">Terakhir Diperbarui</div>
                        <div class="sa-pertanyaan-info__value">
                            <span id="qaLastUpdated">—</span>
                        </div>
                    </div>
                </div>
            </div>

            <form class="sa-pertanyaan-search" role="search" aria-label="Cari pertanyaan" onsubmit="return false;">
                <div class="input-group">
                    <span class="input-group-text sa-pertanyaan-search__icon">
                        <i class="bi bi-search"></i>
                    </span>
                    <input id="qaSearchInput"
                           type="text"
                           class="form-control sa-pertanyaan-search__input"
                           placeholder="Cari pertanyaan, kategori, jenis jawaban…"
                           aria-label="Cari pertanyaan">
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table sa-pertanyaan-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 44px;"></th>
                        <th style="width: 70px;">No</th>
                        <th>Pertanyaan</th>
                        <th style="width: 170px;">Kategori</th>
                        <th style="width: 170px;">Jenis Jawaban</th>
                        <th style="width: 92px;" class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody id="qaTableBody">
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- MODAL: Tambah Pertanyaan --}}
<div class="modal fade" id="modalTambahPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-pertanyaan-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker">Form Data Baru</div>
                    <h5 class="modal-title fw-bold mb-0">Tambah Pertanyaan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formTambahPertanyaan" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pertanyaan</label>
                        <textarea id="inpTeksPertanyaan"
                                  class="form-control sa-input-modern"
                                  rows="3"
                                  maxlength="250"
                                  placeholder="Contoh: Bagaimana pendapat Anda mengenai kecepatan pelayanan?"></textarea>
                        <div class="invalid-feedback"></div>
                        <div class="form-text">Maksimal 250 karakter.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input id="inpKategori"
                                   type="text"
                                   class="form-control sa-input-modern"
                                   placeholder="Contoh: Waktu Pelayanan">
                            <div class="invalid-feedback"></div>
                            <div class="form-text">Gunakan kategori konsisten agar mudah dikelompokkan.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Jawaban</label>
                            <input type="text"
                                   id="inpJenisJawabanLabel"
                                   class="form-control sa-input-modern"
                                   value="Skala 1–5"
                                   readonly>
                            <input type="hidden" id="inpJenisJawaban" value="skala_1_5">
                            <div class="invalid-feedback"></div>
                            <div class="form-text">Jenis jawaban ditetapkan Skala 1–5.</div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button id="btnSimpanPertanyaan" type="button" class="btn sa-btn-primary-color">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Edit Pertanyaan --}}
<div class="modal fade" id="modalEditPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-pertanyaan-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker">Pembaruan Data</div>
                    <h5 class="modal-title fw-bold mb-0">Edit Pertanyaan</h5>
                    <div class="text-muted small">Perubahan akan langsung berpengaruh pada formulir publik.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formEditPertanyaan" novalidate>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pertanyaan</label>
                        <textarea id="editTeksPertanyaan" class="form-control sa-input-modern" rows="3" maxlength="250"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input id="editKategori" type="text" class="form-control sa-input-modern">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Jawaban</label>
                            <input type="text"
                                   id="editJenisJawabanLabel"
                                   class="form-control sa-input-modern"
                                   value="Skala 1–5"
                                   readonly>
                            <input type="hidden" id="editJenisJawaban" value="skala_1_5">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button id="btnUpdatePertanyaan" type="button" class="btn sa-btn-primary-color">
                    <i class="bi bi-save me-1"></i>
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Hapus --}}
<div class="modal fade" id="modalHapusPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 sa-pertanyaan-modal">
            <div class="modal-header border-0 pb-0">
                <div>
                    <div class="sa-modal-kicker text-danger">Konfirmasi</div>
                    <h5 class="modal-title fw-bold mb-0">Hapus Pertanyaan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-4 mb-0">
                    Pertanyaan yang dihapus tidak akan tampil pada formulir publik. Pastikan ini sudah sesuai kebijakan instansi.
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn sa-btn-soft-color" data-bs-dismiss="modal">Batal</button>
                <button id="btnConfirmHapusPertanyaan" type="button" class="btn sa-btn-danger-color">
                    <i class="bi bi-trash3 me-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: POPUP SUKSES --}}
<div class="modal fade sa-success-modal" id="modalSuccessInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3 text-center">
            <div class="modal-body px-3 py-4 px-md-4">
                <div class="sa-success-modal__icon">
                    <i class="bi bi-check-lg"></i>
                </div>
                <div id="successModalTitle" class="sa-success-modal__title">Berhasil Disimpan</div>
                <div id="successModalText" class="sa-success-modal__text">Data berhasil disimpan.</div>
                <button type="button"
                        id="btnCloseSuccessModal"
                        class="btn sa-success-modal__btn"
                        data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- POPUP ATAS --}}
<div class="position-fixed top-0 end-0 p-3" style="z-index: 2000;">
    <div id="topAlertBox" class="alert alert-warning alert-dismissible fade d-none shadow border-0 rounded-3" role="alert">
        <span id="topAlertMessage">Pesan notifikasi</span>
        <button type="button" class="btn-close" id="topAlertClose" aria-label="Close"></button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<script>
(function () {
    window.appUi = {
        setFieldError(el, message) {
            if (!el) return;
            el.classList.add('is-invalid');

            const wrapper = el.closest('.mb-3, .col-md-6, .col-md-12, .col-12') || el.parentElement;
            const feedback = wrapper ? wrapper.querySelector('.invalid-feedback') : null;
            if (feedback) feedback.textContent = message || '';
        },

        clearFieldError(el) {
            if (!el) return;
            el.classList.remove('is-invalid');

            const wrapper = el.closest('.mb-3, .col-md-6, .col-md-12, .col-12') || el.parentElement;
            const feedback = wrapper ? wrapper.querySelector('.invalid-feedback') : null;
            if (feedback) feedback.textContent = '';
        },

        clearFormErrors(form) {
            if (!form) return;
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
        },

        validateRequired(el, label) {
            const value = (el?.value || '').trim();
            if (!value) {
                this.setFieldError(el, `${label} wajib diisi.`);
                return false;
            }
            this.clearFieldError(el);
            return true;
        },

        showTopAlert(message, type = 'warning') {
            const box = document.getElementById('topAlertBox');
            const text = document.getElementById('topAlertMessage');
            const btnClose = document.getElementById('topAlertClose');

            if (!box || !text) return;

            box.className = 'alert alert-dismissible fade shadow border-0 rounded-3';
            box.classList.add(`alert-${type}`);

            text.textContent = message || 'Terjadi notifikasi.';
            box.classList.remove('d-none');

            setTimeout(() => {
                box.classList.add('show');
            }, 10);

            const hideAlert = () => {
                box.classList.remove('show');
                setTimeout(() => {
                    box.classList.add('d-none');
                }, 200);
            };

            if (btnClose) {
                btnClose.onclick = hideAlert;
            }

            setTimeout(hideAlert, 2500);
        },

        showSuccessModal(title, message, onClose = null) {
            const modalEl = document.getElementById('modalSuccessInfo');
            const titleEl = document.getElementById('successModalTitle');
            const textEl = document.getElementById('successModalText');

            if (!modalEl || !titleEl || !textEl) return;

            titleEl.textContent = title || 'Berhasil Disimpan';
            textEl.textContent = message || 'Data berhasil disimpan.';

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

            const handler = () => {
                modalEl.removeEventListener('hidden.bs.modal', handler);
                if (typeof onClose === 'function') onClose();
            };

            modalEl.addEventListener('hidden.bs.modal', handler);
            modal.show();
        },

        getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : null;
        },

        setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
            if (!button) return;

            if (isLoading) {
                if (!button.dataset.originalHtml) {
                    button.dataset.originalHtml = button.innerHTML;
                }

                button.disabled = true;
                button.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    ${loadingText}
                `;
            } else {
                button.disabled = false;
                if (button.dataset.originalHtml) {
                    button.innerHTML = button.dataset.originalHtml;
                }
            }
        },

        setElementLoading(el, isLoading, loadingHtml = 'Memuat...') {
            if (!el) return;

            if (isLoading) {
                if (!el.dataset.originalHtml) {
                    el.dataset.originalHtml = el.innerHTML;
                }
                el.innerHTML = loadingHtml;
            } else {
                if (el.dataset.originalHtml !== undefined) {
                    el.innerHTML = el.dataset.originalHtml;
                }
            }
        },

        async fetchJson(url, options = {}) {
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                    ...(this.getCsrfToken() ? { 'X-CSRF-TOKEN': this.getCsrfToken() } : {}),
                    ...(options.headers || {})
                },
                credentials: 'same-origin',
                ...options,
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                const err = new Error(data?.message || `Request gagal (${res.status})`);
                err.status = res.status;
                err.data = data;
                throw err;
            }

            return data;
        }
    };
})();
</script>

<script>
(function () {
  const tbody = document.getElementById('qaTableBody');
  const totalEl = document.getElementById('qaTotal');
  const lastUpdatedEl = document.getElementById('qaLastUpdated');
  const searchInput = document.getElementById('qaSearchInput');

  function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[s]));
  }

  function humanDate(iso) {
    if (!iso) return '—';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return '—';
    return d.toLocaleDateString('id-ID', { dateStyle: 'medium' });
  }

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : null;
  }

  let sortableInited = false;
  let isReordering = false;

  function initSortable() {
    const search = (searchInput?.value || '').trim();
    if (search) return;
    if (sortableInited) return;

    sortableInited = true;

    new Sortable(tbody, {
      handle: '.drag-handle',
      animation: 150,
      onStart: function () {
        tbody.style.opacity = '0.7';
      },
      onEnd: async function () {
        tbody.style.opacity = '1';

        const order = [...tbody.querySelectorAll('tr')]
          .filter(tr => tr.dataset.id)
          .map((tr, index) => ({
            id_pertanyaan: tr.dataset.id,
            urutan: index + 1
          }));

        isReordering = true;

        try {
          const res = await fetch('/api/super-admin/pertanyaan/reorder', {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              ...(getCsrfToken() ? { 'X-CSRF-TOKEN': getCsrfToken() } : {})
            },
            credentials: 'same-origin',
            body: JSON.stringify({ order })
          });

          const json = await res.json().catch(() => ({}));
          if (!res.ok || !json.success) {
            return;
          }

          [...tbody.querySelectorAll('tr')].forEach((tr, idx) => {
            const noCell = tr.querySelector('[data-no]');
            if (noCell) noCell.textContent = idx + 1;
          });
        } finally {
          isReordering = false;
          tbody.style.opacity = '1';
        }
      }
    });
  }

  async function loadQuestions() {
    try {
      tbody.innerHTML = `
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Memuat data...
          </td>
        </tr>`;

      const search = (searchInput?.value || '').trim();
      const url = new URL('/api/super-admin/pertanyaan', window.location.origin);
      url.searchParams.set('per_page', '50');
      if (search) url.searchParams.set('search', search);

      const res = await fetch(url.toString(), {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin'
      });

      if (!res.ok) throw new Error('Gagal mengambil data');

      const json = await res.json();

      totalEl.textContent = (json?.meta?.total ?? 0).toLocaleString('id-ID');
      lastUpdatedEl.textContent = humanDate(json?.meta?.last_updated_at);

      const rows = (json?.data ?? []);
      if (!rows.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">Belum ada pertanyaan.</td></tr>`;
        return;
      }

      tbody.innerHTML = rows.map((item, idx) => {
        const no = idx + 1;
        const text = escapeHtml(item.text);
        const category = escapeHtml(item.category);
        const answerTypeLabel = escapeHtml(item.answer_type_label ?? item.answer_type);

        let answerTypeClass = 'sa-qa-type';
        if ((item.answer_type ?? '') === 'skala_1_5') answerTypeClass += ' scale';

        return `
          <tr data-id="${item.id}">
            <td class="drag-handle text-muted" style="cursor:grab; user-select:none;">
              <span class="sa-qa-drag">☰</span>
            </td>

            <td data-no>
              <span class="sa-row-number">${no}</span>
            </td>

            <td>
              <div class="sa-qa-question">
                <div class="sa-qa-question__title">${text}</div>
                <div class="sa-qa-question__meta">
                  ${(item.is_public ?? true) ? 'Ditampilkan pada formulir publik' : 'Tidak ditampilkan'} • ${answerTypeLabel}
                </div>
              </div>
            </td>

            <td>
              <span class="sa-qa-category">${category}</span>
            </td>

            <td>
              <span class="${answerTypeClass}">${answerTypeLabel}</span>
            </td>

            <td class="text-end">
              <div class="dropdown">
                <button class="btn sa-action-btn"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Menu aksi">
                  <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm sa-dropdown-menu">
                  <li>
                    <button class="dropdown-item js-edit"
                            type="button"
                            data-id="${item.id}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPertanyaan">
                      <i class="bi bi-pencil-square me-2"></i>
                      Edit
                    </button>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <button class="dropdown-item text-danger js-delete"
                            type="button"
                            data-id="${item.id}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalHapusPertanyaan">
                      <i class="bi bi-trash3 me-2"></i>
                      Hapus
                    </button>
                  </li>
                </ul>
              </div>
            </td>
          </tr>
        `;
      }).join('');

      initSortable();

    } catch (e) {
      console.error(e);
      tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat data.</td></tr>`;
      totalEl.textContent = '—';
      lastUpdatedEl.textContent = '—';
    }
  }

  let t;
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(t);
      t = setTimeout(loadQuestions, 350);
    });
  }

  loadQuestions();
})();
</script>

<script>
(function () {
  let selectedId = null;
  let initialEditData = null;

  const formEdit = document.getElementById('formEditPertanyaan');
  const modalEditEl = document.getElementById('modalEditPertanyaan');
  const modalHapusEl = document.getElementById('modalHapusPertanyaan');

  const editTeks = document.getElementById('editTeksPertanyaan');
  const editKategori = document.getElementById('editKategori');
  const editJenis = document.getElementById('editJenisJawaban');

  const btnUpdate = document.getElementById('btnUpdatePertanyaan');
  const btnDeleteConfirm = document.getElementById('btnConfirmHapusPertanyaan');

  function resetEditForm() {
    if (!formEdit) return;
    formEdit.reset();
    editJenis.value = 'skala_1_5';
    appUi.clearFormErrors(formEdit);
    selectedId = null;
    initialEditData = null;
  }

  function validateEditForm() {
    let valid = true;

    if (!appUi.validateRequired(editTeks, 'Teks pertanyaan')) valid = false;
    if (!appUi.validateRequired(editKategori, 'Kategori')) valid = false;

    return valid;
  }

  function getEditPayload() {
    return {
      teks_pertanyaan: (editTeks.value || '').trim(),
      kategori: (editKategori.value || '').trim(),
      jenis_jawaban: 'skala_1_5'
    };
  }

  [editTeks, editKategori].forEach(el => {
    if (!el) return;

    el.addEventListener('input', () => {
      const label = el === editTeks ? 'Teks pertanyaan' : 'Kategori';
      appUi.validateRequired(el, label);
    });

    el.addEventListener('change', () => {
      const label = el === editTeks ? 'Teks pertanyaan' : 'Kategori';
      appUi.validateRequired(el, label);
    });
  });

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('.js-edit');
    const btnDel = e.target.closest('.js-delete');

    if (btnEdit) {
      selectedId = btnEdit.dataset.id;
      appUi.clearFormErrors(formEdit);
      appUi.setButtonLoading(btnEdit, true, 'Memuat...');

      try {
        const json = await appUi.fetchJson(`/api/super-admin/pertanyaan/${selectedId}`, { method: 'GET' });
        const d = json.data;

        editTeks.value = d.text ?? '';
        editKategori.value = d.category ?? '';
        editJenis.value = 'skala_1_5';

        initialEditData = {
          teks_pertanyaan: (d.text ?? '').trim(),
          kategori: (d.category ?? '').trim(),
          jenis_jawaban: 'skala_1_5'
        };

      } catch (err) {
        console.error(err);
        selectedId = null;

        const m = bootstrap.Modal.getInstance(modalEditEl);
        if (m) m.hide();
      } finally {
        appUi.setButtonLoading(btnEdit, false);
      }
    }

    if (btnDel) {
      selectedId = btnDel.dataset.id;
    }
  });

  if (btnUpdate) {
    btnUpdate.addEventListener('click', async () => {
      if (!selectedId) return;

      appUi.clearFormErrors(formEdit);

      if (!validateEditForm()) {
        return;
      }

      const payload = getEditPayload();

      const tidakAdaPerubahan =
        payload.teks_pertanyaan === (initialEditData?.teks_pertanyaan ?? '') &&
        payload.kategori.toLowerCase() === (initialEditData?.kategori ?? '').toLowerCase();

      if (tidakAdaPerubahan) {
        appUi.showTopAlert('Tidak ada data yang diubah.', 'warning');
        return;
      }

      appUi.setButtonLoading(btnUpdate, true, 'Menyimpan...');

      try {
        await appUi.fetchJson(`/api/super-admin/pertanyaan/${selectedId}`, {
          method: 'PUT',
          body: JSON.stringify(payload)
        });

        const m = bootstrap.Modal.getInstance(modalEditEl);
        if (m) m.hide();

        appUi.showSuccessModal('Berhasil Disimpan', 'Pertanyaan berhasil diperbarui.', () => {
          window.location.reload();
        });
      } catch (err) {
        console.error(err);

        if (err.status === 422 && err.data?.errors) {
          const errors = err.data.errors;

          if (errors.teks_pertanyaan) appUi.setFieldError(editTeks, errors.teks_pertanyaan[0]);
          if (errors.kategori) appUi.setFieldError(editKategori, errors.kategori[0]);
        }
      } finally {
        appUi.setButtonLoading(btnUpdate, false);
      }
    });
  }

  if (btnDeleteConfirm) {
    btnDeleteConfirm.addEventListener('click', async () => {
      if (!selectedId) return;

      appUi.setButtonLoading(btnDeleteConfirm, true, 'Menghapus...');

      try {
        await appUi.fetchJson(`/api/super-admin/pertanyaan/${selectedId}`, {
          method: 'DELETE'
        });

        const m = bootstrap.Modal.getInstance(modalHapusEl);
        if (m) m.hide();

        appUi.showSuccessModal('Berhasil Dihapus', 'Pertanyaan berhasil dihapus.', () => {
          window.location.reload();
        });
      } catch (err) {
        console.error(err);
      } finally {
        appUi.setButtonLoading(btnDeleteConfirm, false);
      }
    });
  }

  if (modalEditEl) {
    modalEditEl.addEventListener('hidden.bs.modal', resetEditForm);
  }
})();
</script>

<script>
(function () {
  const form = document.getElementById('formTambahPertanyaan');
  const btnSave = document.getElementById('btnSimpanPertanyaan');
  const modalEl = document.getElementById('modalTambahPertanyaan');

  const inpTeks = document.getElementById('inpTeksPertanyaan');
  const inpKategori = document.getElementById('inpKategori');
  const inpJenis = document.getElementById('inpJenisJawaban');

  function resetTambahForm() {
    if (!form) return;
    form.reset();
    inpJenis.value = 'skala_1_5';
    appUi.clearFormErrors(form);
  }

  function validateTambahForm() {
    let valid = true;

    if (!appUi.validateRequired(inpTeks, 'Teks pertanyaan')) valid = false;
    if (!appUi.validateRequired(inpKategori, 'Kategori')) valid = false;

    return valid;
  }

  [inpTeks, inpKategori].forEach(el => {
    if (!el) return;

    el.addEventListener('input', () => {
      const label = el === inpTeks ? 'Teks pertanyaan' : 'Kategori';
      appUi.validateRequired(el, label);
    });

    el.addEventListener('change', () => {
      const label = el === inpTeks ? 'Teks pertanyaan' : 'Kategori';
      appUi.validateRequired(el, label);
    });
  });

  async function saveQuestion() {
    appUi.clearFormErrors(form);

    if (!validateTambahForm()) {
      return;
    }

    const teks_pertanyaan = (inpTeks?.value || '').trim();
    const kategori = (inpKategori?.value || '').trim();
    const jenis_jawaban = 'skala_1_5';

    appUi.setButtonLoading(btnSave, true, 'Menyimpan...');

    try {
      const res = await fetch('/api/super-admin/pertanyaan', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          ...(appUi.getCsrfToken() ? { 'X-CSRF-TOKEN': appUi.getCsrfToken() } : {})
        },
        credentials: 'same-origin',
        body: JSON.stringify({ teks_pertanyaan, kategori, jenis_jawaban })
      });

      const data = await res.json().catch(() => ({}));

      if (!res.ok) {
        const err = new Error(data?.message || 'Gagal menyimpan pertanyaan.');
        err.status = res.status;
        err.data = data;
        throw err;
      }

      const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      bsModal.hide();

      resetTambahForm();

      appUi.showSuccessModal('Berhasil Disimpan', 'Pertanyaan berhasil ditambahkan.', () => {
        window.location.reload();
      });

    } catch (e) {
      console.error(e);

      if (e.status === 422 && e.data?.errors) {
        const errors = e.data.errors;

        if (errors.teks_pertanyaan) appUi.setFieldError(inpTeks, errors.teks_pertanyaan[0]);
        if (errors.kategori) appUi.setFieldError(inpKategori, errors.kategori[0]);
      }
    } finally {
      appUi.setButtonLoading(btnSave, false);
    }
  }

  if (btnSave) {
    btnSave.addEventListener('click', saveQuestion);
  }

  if (modalEl) {
    modalEl.addEventListener('hidden.bs.modal', resetTambahForm);
  }
})();
</script>
@endpush