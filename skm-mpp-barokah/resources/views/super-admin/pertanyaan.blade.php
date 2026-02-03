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
            <a href="#"
               class="btn btn-light btn-sm btn-elev"
               role="button">
                <i class="bi bi-eye me-1"></i>
                Pratinjau
            </a>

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
                <th class="col-no">No</th>
                <th>Pertanyaan</th>
                <th class="col-meta">Kategori</th>
                <th class="col-meta">Jenis Jawaban</th>
                <th class="col-action text-end">Aksi</th>
            </tr>
            </thead>

            {{-- ✅ tbody akan diisi dari API --}}
            <tbody id="qaTableBody">
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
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
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pertanyaan</label>
                        <textarea class="form-control form-control-modern"
                                  rows="3"
                                  maxlength="250"
                                  placeholder="Contoh: Bagaimana pendapat Anda mengenai kecepatan pelayanan?"></textarea>
                        <div class="form-text">Maksimal 250 karakter. Hindari istilah teknis yang sulit dipahami.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input type="text"
                                   class="form-control form-control-modern"
                                   placeholder="Contoh: Waktu Pelayanan">
                            <div class="form-text">Gunakan kategori konsisten agar mudah dikelompokkan.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Jawaban</label>
                            <select class="form-select form-control-modern">
                                <option>Skala 1–5</option>
                                <option>Isian singkat</option>
                                <option>Pilihan ganda</option>
                            </select>
                            <div class="form-text">Pilih jenis jawaban sesuai tujuan pertanyaan.</div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-main btn-elev">Simpan</button>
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
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teks Pertanyaan</label>
                        <textarea class="form-control form-control-modern" rows="3">Contoh teks pertanyaan yang diedit...</textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <input type="text" class="form-control form-control-modern" value="Pelayanan">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Jawaban</label>
                            <select class="form-select form-control-modern">
                                <option selected>Skala 1–5</option>
                                <option>Isian singkat</option>
                                <option>Pilihan ganda</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-main btn-elev">Simpan</button>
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
                <button type="button" class="btn btn-danger btn-elev">
                    <i class="bi bi-trash3 me-1"></i>
                    Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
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
    return d.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
  }

  async function loadQuestions() {
    try {
      tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">Memuat data...</td></tr>`;

      const search = (searchInput?.value || '').trim();
      const url = new URL('/api/super-admin/pertanyaan', window.location.origin);
      url.searchParams.set('per_page', '50');
      if (search) url.searchParams.set('search', search);

      const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
      if (!res.ok) throw new Error('Gagal mengambil data');

      const json = await res.json();

      totalEl.textContent = (json?.meta?.total ?? 0).toLocaleString('id-ID');
      lastUpdatedEl.textContent = humanDate(json?.meta?.last_updated_at);

      const rows = (json?.data ?? []);
      if (!rows.length) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">Belum ada pertanyaan.</td></tr>`;
        return;
      }

      tbody.innerHTML = rows.map((item, idx) => {
        const no = idx + 1;
        const text = escapeHtml(item.text);
        const category = escapeHtml(item.category);
        const answerTypeLabel = escapeHtml(item.answer_type_label ?? item.answer_type);

        return `
          <tr data-id="${item.id}">
            <td class="text-muted fw-semibold">${no}</td>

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

    } catch (e) {
      console.error(e);
      tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">Gagal memuat data.</td></tr>`;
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
@endpush