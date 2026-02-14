{{-- resources/views/partials/admin-instansi/modal-profil.blade.php --}}
@php
    // URL API profil (harus ada di routes/api.php)
    $API_PROFIL_SHOW = '/api/admin-instansi/profil';
    $API_PROFIL_PASS = '/api/admin-instansi/profil/password';
@endphp

<div class="modal fade" id="modalProfilAdminInstansi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">

      {{-- Header --}}
      <div class="modal-header border-0 pb-0">
        <div>
          <h5 class="modal-title fw-bold mb-1">Profil Admin Instansi</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body pt-3">

        {{-- Alert error/sukses --}}
        <div id="profilAlert" class="alert d-none rounded-3 border-0 mb-3" role="alert"></div>

        {{-- Form Profil (readonly) --}}
        <div class="row g-3 mb-2">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" id="profil_nama" class="form-control form-control-modern" readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Username</label>
            <input type="text" id="profil_username" class="form-control form-control-modern" readonly>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Email</label>
            <input type="text" id="profil_email" class="form-control form-control-modern" readonly>
          </div>

          {{-- ✅ Tambahan: Instansi readonly --}}
          <div class="col-12">
            <label class="form-label fw-semibold">Instansi</label>
            <input type="text" id="profil_instansi" class="form-control form-control-modern" readonly>
          </div>
        </div>

        <hr class="my-4">

        {{-- Form Ganti Password --}}
        <form id="formGantiPassword">
          <div class="row g-3">

            <div class="col-12">
              <label class="form-label fw-semibold">Password Lama</label>
              <div class="input-group">
                <input type="password"
                       name="old_password"
                       id="old_password"
                       class="form-control form-control-modern"
                       placeholder="Masukkan password lama"
                       required>
                <button class="btn btn-light" type="button" data-toggle-pass="#old_password" aria-label="Lihat password lama">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Password Baru</label>
              <div class="input-group">
                <input type="password"
                       name="new_password"
                       id="new_password"
                       class="form-control form-control-modern"
                       placeholder="Minimal 6 karakter"
                       minlength="6"
                       required>
                <button class="btn btn-light" type="button" data-toggle-pass="#new_password" aria-label="Lihat password baru">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
              <div class="input-group">
                <input type="password"
                       name="new_password_confirmation"
                       id="new_password_confirmation"
                       class="form-control form-control-modern"
                       placeholder="Ulangi password baru"
                       minlength="6"
                       required>
                <button class="btn btn-light" type="button" data-toggle-pass="#new_password_confirmation" aria-label="Lihat konfirmasi password">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

          </div>
        </form>

      </div>

      {{-- Footer --}}
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
        <button type="submit" form="formGantiPassword" class="btn btn-primary-main btn-elev" id="btnSimpanPassword">
          Simpan Password
        </button>
      </div>

    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

  const API_PROFIL_SHOW = @json($API_PROFIL_SHOW);
  const API_PROFIL_PASS = @json($API_PROFIL_PASS);

  const modalEl = document.getElementById('modalProfilAdminInstansi');
  const alertEl = document.getElementById('profilAlert');
  const btnSimpan = document.getElementById('btnSimpanPassword');

  const inpNama = document.getElementById('profil_nama');
  const inpUsername = document.getElementById('profil_username');
  const inpEmail = document.getElementById('profil_email');
  const inpInstansi = document.getElementById('profil_instansi');

  const formPass = document.getElementById('formGantiPassword');

  function csrfToken(){
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function showAlert(type, message){
    // type: success|danger|warning|info
    alertEl.classList.remove('d-none','alert-success','alert-danger','alert-warning','alert-info');
    alertEl.classList.add('alert-' + (type || 'info'));
    alertEl.textContent = message || '';
  }

  function hideAlert(){
    alertEl.classList.add('d-none');
    alertEl.textContent = '';
  }

  function setLoading(isLoading){
    btnSimpan.disabled = !!isLoading;
    btnSimpan.innerHTML = isLoading
      ? `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...`
      : `Simpan Password`;
  }

  async function loadProfil(){
    hideAlert();

    // kosongkan dulu biar tidak nyangkut data lama
    inpNama.value = '';
    inpUsername.value = '';
    inpEmail.value = '';
    inpInstansi.value = '';

    try{
      const res = await fetch(API_PROFIL_SHOW, {
        method: 'GET',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
      });

      const json = await res.json().catch(() => ({}));
      if(!res.ok){
        throw new Error(json.message || `Gagal memuat profil (${res.status}).`);
      }

      const data = json.data || {};
      // ✅ isi field readonly dari response API
      inpNama.value = data.nama_lengkap ?? data.name ?? '-';
      inpUsername.value = data.username ?? '-';
      inpEmail.value = data.email ?? '-';
      inpInstansi.value = data.nama_instansi ?? '-';

    }catch(err){
      console.error(err);
      showAlert('danger', err.message || 'Terjadi kesalahan saat memuat profil.');
    }
  }

  // ketika modal dibuka: load profil
  modalEl.addEventListener('show.bs.modal', () => {
    formPass.reset();
    hideAlert();
    setLoading(false);
    loadProfil();
  });

  // Toggle show/hide password
  document.querySelectorAll('[data-toggle-pass]').forEach(btn => {
    btn.addEventListener('click', () => {
      const sel = btn.getAttribute('data-toggle-pass');
      const inp = document.querySelector(sel);
      if(!inp) return;

      inp.type = (inp.type === 'password') ? 'text' : 'password';
      const icon = btn.querySelector('i');
      if(icon){
        icon.className = (inp.type === 'password') ? 'bi bi-eye' : 'bi bi-eye-slash';
      }
    });
  });

  // submit ganti password
  formPass.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideAlert();

    const oldPass = document.getElementById('old_password').value || '';
    const newPass = document.getElementById('new_password').value || '';
    const newPassConf = document.getElementById('new_password_confirmation').value || '';

    if(newPass.length < 6){
      showAlert('warning', 'Password baru minimal 6 karakter.');
      return;
    }
    if(newPass !== newPassConf){
      showAlert('warning', 'Konfirmasi password baru tidak sama.');
      return;
    }

    try{
      setLoading(true);

      const fd = new FormData(formPass);

      const res = await fetch(API_PROFIL_PASS, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'X-CSRF-TOKEN': csrfToken(),
          'Accept': 'application/json'
        },
        body: fd
      });

      const json = await res.json().catch(() => ({}));
      if(!res.ok){
        // tampilkan error validasi laravel jika ada
        if(json.errors){
          const firstKey = Object.keys(json.errors)[0];
          const firstMsg = json.errors[firstKey]?.[0];
          throw new Error(firstMsg || json.message || 'Gagal menyimpan password.');
        }
        throw new Error(json.message || 'Gagal menyimpan password.');
      }

      showAlert('success', json.message || 'Password berhasil diperbarui.');
      formPass.reset();

    }catch(err){
      console.error(err);
      showAlert('danger', err.message || 'Terjadi kesalahan saat menyimpan password.');
    }finally{
      setLoading(false);
    }
  });

});
</script>
@endpush