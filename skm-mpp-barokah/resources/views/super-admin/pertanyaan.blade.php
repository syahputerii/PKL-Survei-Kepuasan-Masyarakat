{{-- resources/views/super-admin/pertanyaan.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Pertanyaan Kuesioner')
@section('page-title', 'Pertanyaan Kuesioner')

@section('content')
<div class="page-header mb-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="mb-0 fw-semibold text-dark">Pertanyaan Kuesioner</h4>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary-main btn-sm btn-elev"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahPertanyaan">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Pertanyaan
            </button>
        </div>
    </div>
</div>

<div class="card card-elev border-0 rounded-4 overflow-hidden">
    <div class="card-body pb-0">
        {{-- Toolbar: Search + Info --}}
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
            <div class="text-muted small">
                Total: <span id="qaTotal" class="fw-semibold text-dark">—</span> pertanyaan
                <span class="mx-2 text-muted">•</span>
                Terakhir diperbarui: <span id="qaLastUpdated" class="fw-semibold text-dark">—</span>
            </div>

            <form class="d-flex" role="search" aria-label="Cari pertanyaan" onsubmit="return false;">
                <div class="input-group input-group-sm input-group-modern">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input id="qaSearchInput"
                           type="text"
                           class="form-control border-start-0"
                           placeholder="Cari pertanyaan, kategori, jenis jawaban…"
                           aria-label="Cari pertanyaan">
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
            <tr>
                {{-- ✅ kolom drag handle --}}
                <th style="width:40px;"></th>

                <th class="col-no">No</th>
                <th>Pertanyaan</th>
                <th class="col-meta">Kategori</th>
                <th class="col-meta">Jenis Jawaban</th>
                <th class="col-action text-end">Aksi</th>
            </tr>
            </thead>

            {{-- ✅ tbody tetap diisi dari API --}}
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

{{-- MODAL: Tambah Pertanyaan --}}
<div class="modal fade" id="modalTambahPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Tambah Pertanyaan</h5>
                    <div class="text-muted small">Pastikan bahasa formal, jelas, dan mudah dipahami masyarakat.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formTambahPertanyaan">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pertanyaan</label>
                        <textarea id="inpTeksPertanyaan"
                                  class="form-control form-control-modern"
                                  rows="3"
                                  maxlength="250"
                                  placeholder="Contoh: Bagaimana pendapat Anda mengenai kecepatan pelayanan?"
                                  required></textarea>
                        <div class="form-text">Maksimal 250 karakter. Hindari istilah teknis yang sulit dipahami.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input id="inpKategori"
                                   type="text"
                                   class="form-control form-control-modern"
                                   placeholder="Contoh: Waktu Pelayanan"
                                   required>
                            <div class="form-text">Gunakan kategori konsisten agar mudah dikelompokkan.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Jawaban</label>
                            <select id="inpJenisJawaban" class="form-select form-control-modern" required>
                                <option value="skala_1_5">Skala 1–5</option>
                                <option value="isian_singkat">Isian singkat</option>
                                <option value="pilihan_ganda">Pilihan ganda</option>
                            </select>
                            <div class="form-text">Pilih jenis jawaban sesuai tujuan pertanyaan.</div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button id="btnSimpanPertanyaan" type="button" class="btn btn-primary-main btn-elev">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Edit Pertanyaan --}}
<div class="modal fade" id="modalEditPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold">Edit Pertanyaan</h5>
                    <div class="text-muted small">Perubahan akan langsung berdampak pada formulir publik.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                <form id="formEditPertanyaan">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pertanyaan</label>
                        <textarea id="editTeksPertanyaan" class="form-control form-control-modern" rows="3" maxlength="250" required></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input id="editKategori" type="text" class="form-control form-control-modern" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Jawaban</label>
                            <select id="editJenisJawaban" class="form-select form-control-modern" required>
                                <option value="skala_1_5">Skala 1–5</option>
                                <option value="isian_singkat">Isian singkat</option>
                                <option value="pilihan_ganda">Pilihan ganda</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button id="btnUpdatePertanyaan" type="button" class="btn btn-primary-main btn-elev">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Hapus --}}
<div class="modal fade" id="modalHapusPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-warning border-0 rounded-3 mb-0">
                    Pertanyaan yang dihapus tidak akan tampil pada formulir publik.
                    Pastikan ini sudah sesuai kebijakan instansi.
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button id="btnConfirmHapusPertanyaan" type="button" class="btn btn-danger btn-elev">
                    <i class="bi bi-trash3 me-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- ✅ SortableJS untuk drag-drop --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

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

  // ✅ init drag-drop sekali (tabel diisi ulang, tapi sortable cukup sekali)
  let sortableInited = false;
  function initSortable() {
    const search = (searchInput?.value || '').trim();
    if (search) return; // saat search, drag tidak dipakai (biar aman)

    if (sortableInited) return;
    sortableInited = true;

    new Sortable(tbody, {
      handle: '.drag-handle',
      animation: 150,
      onEnd: async function () {
        // ambil urutan terbaru
        const order = [...tbody.querySelectorAll('tr')]
          .filter(tr => tr.dataset.id)
          .map((tr, index) => ({
            id_pertanyaan: tr.dataset.id,
            urutan: index + 1
          }));

        // kirim ke server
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
          alert(json.message || 'Gagal menyimpan urutan');
          return;
        }

        // update nomor tampilan (No) setelah drag
        [...tbody.querySelectorAll('tr')].forEach((tr, idx) => {
          const noCell = tr.querySelector('[data-no]');
          if (noCell) noCell.textContent = idx + 1;
        });
      }
    });
  }

  async function loadQuestions() {
    try {
      tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">Memuat data...</td></tr>`;

      const search = (searchInput?.value || '').trim();
      const url = new URL('/api/super-admin/pertanyaan', window.location.origin);
      url.searchParams.set('per_page', '50');
      if (search) url.searchParams.set('search', search);

      // ✅ FIX PENTING: kirim cookie/session agar tidak 403 Forbidden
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

        return `
          <tr data-id="${item.id}">
            <td class="drag-handle text-muted" style="cursor:grab; user-select:none;">☰</td>

            <td class="text-muted fw-semibold" data-no>${no}</td>

            <td>
              <div class="fw-semibold text-dark">${text}</div>
              <div class="text-muted small">
                ${(item.is_public ?? true) ? 'Ditampilkan pada formulir publik' : 'Tidak ditampilkan'} • ${answerTypeLabel}
              </div>
            </td>

            <td>
              <span class="badge badge-pill">${category}</span>
            </td>

            <td>
              <span class="badge badge-outline">${answerTypeLabel}</span>
            </td>

            <td class="text-end">
              <div class="dropdown">
                <button class="btn btn-light btn-sm btn-icon"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Menu aksi">
                  <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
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

      // ✅ aktifkan sortable (setelah tabel terisi)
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

{{-- ✅ Script edit/hapus (tetap seperti yang kamu punya) --}}
<script>
(function () {
  let selectedId = null; // id pertanyaan yang sedang dipilih (edit/hapus)

  const modalEditEl = document.getElementById('modalEditPertanyaan');
  const modalHapusEl = document.getElementById('modalHapusPertanyaan');

  const editTeks = document.getElementById('editTeksPertanyaan');
  const editKategori = document.getElementById('editKategori');
  const editJenis = document.getElementById('editJenisJawaban');

  const btnUpdate = document.getElementById('btnUpdatePertanyaan');
  const btnDeleteConfirm = document.getElementById('btnConfirmHapusPertanyaan');

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : null;
  }

  async function fetchJson(url, options = {}) {
    const res = await fetch(url, {
      headers: {
        'Accept': 'application/json',
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        ...(getCsrfToken() ? { 'X-CSRF-TOKEN': getCsrfToken() } : {}),
        ...(options.headers || {})
      },
      credentials: 'same-origin',
      ...options,
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      if (res.status === 422 && data?.errors) {
        const msg = Object.values(data.errors).flat().join('\n');
        throw new Error(msg || 'Validasi gagal.');
      }
      throw new Error(data?.message || `Request gagal (${res.status})`);
    }
    return data;
  }

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('.js-edit');
    const btnDel = e.target.closest('.js-delete');

    if (btnEdit) {
      selectedId = btnEdit.dataset.id;

      try {
        const json = await fetchJson(`/api/super-admin/pertanyaan/${selectedId}`, { method: 'GET' });
        const d = json.data;

        editTeks.value = d.text ?? '';
        editKategori.value = d.category ?? '';
        editJenis.value = d.answer_type ?? 'skala_1_5';

      } catch (err) {
        console.error(err);
        alert(err.message || 'Gagal mengambil data edit.');
        selectedId = null;

        const m = bootstrap.Modal.getInstance(modalEditEl);
        if (m) m.hide();
      }
    }

    if (btnDel) {
      selectedId = btnDel.dataset.id;
    }
  });

  if (btnUpdate) {
    btnUpdate.addEventListener('click', async () => {
      if (!selectedId) return alert('ID pertanyaan tidak ditemukan.');

      const teks_pertanyaan = (editTeks.value || '').trim();
      const kategori = (editKategori.value || '').trim();
      const jenis_jawaban = (editJenis.value || '').trim();

      if (!teks_pertanyaan || !kategori || !jenis_jawaban) {
        return alert('Mohon lengkapi semua field.');
      }

      btnUpdate.disabled = true;
      btnUpdate.textContent = 'Menyimpan...';

      try {
        await fetchJson(`/api/super-admin/pertanyaan/${selectedId}`, {
          method: 'PUT',
          body: JSON.stringify({ teks_pertanyaan, kategori, jenis_jawaban })
        });

        const m = bootstrap.Modal.getInstance(modalEditEl);
        if (m) m.hide();

        window.location.reload();
      } catch (err) {
        console.error(err);
        alert(err.message || 'Gagal menyimpan perubahan.');
      } finally {
        btnUpdate.disabled = false;
        btnUpdate.textContent = 'Simpan';
      }
    });
  }

  if (btnDeleteConfirm) {
    btnDeleteConfirm.addEventListener('click', async () => {
      if (!selectedId) return alert('ID pertanyaan tidak ditemukan.');

      btnDeleteConfirm.disabled = true;
      btnDeleteConfirm.textContent = 'Menghapus...';

      try {
        await fetchJson(`/api/super-admin/pertanyaan/${selectedId}`, {
          method: 'DELETE'
        });

        const m = bootstrap.Modal.getInstance(modalHapusEl);
        if (m) m.hide();

        window.location.reload();
      } catch (err) {
        console.error(err);
        alert(err.message || 'Gagal menghapus.');
      } finally {
        btnDeleteConfirm.disabled = false;
        btnDeleteConfirm.innerHTML = '<i class="bi bi-trash3 me-1"></i> Hapus';
      }
    });
  }
})();
</script>

{{-- ✅ Script tambah (tetap seperti yang kamu punya) --}}
<script>
(function () {
  const btnSave = document.getElementById('btnSimpanPertanyaan');
  const modalEl = document.getElementById('modalTambahPertanyaan');

  const inpTeks = document.getElementById('inpTeksPertanyaan');
  const inpKategori = document.getElementById('inpKategori');
  const inpJenis = document.getElementById('inpJenisJawaban');

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : null;
  }

  async function saveQuestion() {
    const teks_pertanyaan = (inpTeks?.value || '').trim();
    const kategori = (inpKategori?.value || '').trim();
    const jenis_jawaban = (inpJenis?.value || '').trim();

    if (!teks_pertanyaan || !kategori || !jenis_jawaban) {
      alert('Mohon lengkapi semua field.');
      return;
    }

    btnSave.disabled = true;
    btnSave.textContent = 'Menyimpan...';

    try {
      const res = await fetch('/api/super-admin/pertanyaan', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          ...(getCsrfToken() ? { 'X-CSRF-TOKEN': getCsrfToken() } : {})
        },
        credentials: 'same-origin',
        body: JSON.stringify({ teks_pertanyaan, kategori, jenis_jawaban })
      });

      const data = await res.json().catch(() => ({}));

      if (!res.ok) {
        if (res.status === 422 && data?.errors) {
          const msgs = Object.values(data.errors).flat().join('\n');
          throw new Error(msgs || 'Validasi gagal.');
        }
        throw new Error(data?.message || 'Gagal menyimpan pertanyaan.');
      }

      inpTeks.value = '';
      inpKategori.value = '';
      inpJenis.value = 'skala_1_5';

      const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      bsModal.hide();

      window.location.reload();

    } catch (e) {
      console.error(e);
      alert(e.message || 'Terjadi kesalahan.');
    } finally {
      btnSave.disabled = false;
      btnSave.textContent = 'Simpan';
    }
  }

  if (btnSave) {
    btnSave.addEventListener('click', saveQuestion);
  }
})();
</script>
@endpush