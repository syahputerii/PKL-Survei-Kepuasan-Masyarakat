{{-- resources/views/partials/admin-instansi/modal-profil.blade.php --}}
@php
    $API_PROFIL_SHOW = '/api/admin-instansi/profil';
    $API_PROFIL_PASS = '/api/admin-instansi/profil/password';
@endphp

{{-- MODAL PROFIL ADMIN INSTANSI --}}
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
            <input type="email" id="profil_email" class="form-control form-control-modern">
            <small class="text-muted d-block mt-1" id="emailHint"></small>
          </div>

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

{{-- MODAL SUKSES GANTI PASSWORD --}}
<div class="modal fade" id="modalSuksesGantiPassword" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm modal-sukses-password">
    <div class="modal-content border-0">
      <div class="modal-body text-center modal-sukses-password-body">

        <div class="modal-sukses-password-icon-wrap">
          <div class="modal-sukses-password-icon">
            <i class="bi bi-check-lg"></i>
          </div>
        </div>

        <h4 class="modal-sukses-password-title">PASSWORD BERHASIL DIUBAH!</h4>

        <p class="modal-sukses-password-text mb-2">
          Password akun Anda berhasil diperbarui.
        </p>

        <p class="modal-sukses-password-subtext">
          Silakan klik tombol di bawah ini untuk menutup pemberitahuan.
        </p>

        <button type="button"
                class="btn btn-primary-main modal-sukses-password-btn"
                data-bs-dismiss="modal">
          Tutup
        </button>

      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  var API_PROFIL_SHOW = "{{ $API_PROFIL_SHOW }}";
  var API_PROFIL_PASS = "{{ $API_PROFIL_PASS }}";

  var modalEl = document.getElementById('modalProfilAdminInstansi');
  if (!modalEl) return;

  var alertEl = document.getElementById('profilAlert');
  var btnSimpan = document.getElementById('btnSimpanPassword');

  var inpNama = document.getElementById('profil_nama');
  var inpUsername = document.getElementById('profil_username');
  var inpEmail = document.getElementById('profil_email');
  var inpInstansi = document.getElementById('profil_instansi');
  var emailHint = document.getElementById('emailHint');

  var formPass = document.getElementById('formGantiPassword');
  var modalSuksesEl = document.getElementById('modalSuksesGantiPassword');

  function csrfToken(){
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function showAlert(type, message){
    if (!alertEl) return;
    alertEl.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning', 'alert-info');
    alertEl.classList.add('alert-' + (type || 'info'));
    alertEl.textContent = message || '';
  }

  function hideAlert(){
    if (!alertEl) return;
    alertEl.classList.add('d-none');
    alertEl.textContent = '';
  }

  function setLoading(isLoading){
    if (!btnSimpan) return;
    btnSimpan.disabled = !!isLoading;
    btnSimpan.innerHTML = isLoading
      ? '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...'
      : 'Simpan Password';
  }

  function pick(val, fallback){
    return (val !== undefined && val !== null && String(val).trim() !== '') ? val : fallback;
  }

  async function loadProfil(){
    hideAlert();

    if (inpNama) inpNama.value = '';
    if (inpUsername) inpUsername.value = '';
    if (inpEmail) inpEmail.value = '';
    if (inpInstansi) inpInstansi.value = '';
    if (emailHint) emailHint.textContent = '';

    try {
      var res = await fetch(API_PROFIL_SHOW, {
        method: 'GET',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
      });

      var json = await res.json().catch(function(){ return {}; });

      if (!res.ok) {
        throw new Error(json.message || ('Gagal memuat profil (' + res.status + ').'));
      }

      var data = json.data || {};

      if (inpNama) inpNama.value = pick(data.nama_lengkap, pick(data.name, '-'));
      if (inpUsername) inpUsername.value = pick(data.username, '-');
      if (inpEmail) inpEmail.value = pick(data.email, '-');
      if (inpInstansi) inpInstansi.value = pick(data.nama_instansi, '-');

      var verifiedAt = data.email_verified_at || null;
      if (verifiedAt) {
        if (inpEmail) inpEmail.readOnly = true;
      } else {
        if (inpEmail) inpEmail.readOnly = false;
      }

    } catch(err) {
      console.error(err);
      showAlert('danger', err.message || 'Terjadi kesalahan saat memuat profil.');
    }
  }

  modalEl.addEventListener('show.bs.modal', function () {
    if (formPass) formPass.reset();
    hideAlert();
    setLoading(false);
    loadProfil();
  });

  document.querySelectorAll('[data-toggle-pass]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var sel = btn.getAttribute('data-toggle-pass');
      var inp = document.querySelector(sel);
      if (!inp) return;

      inp.type = (inp.type === 'password') ? 'text' : 'password';

      var icon = btn.querySelector('i');
      if (icon) {
        icon.className = (inp.type === 'password') ? 'bi bi-eye' : 'bi bi-eye-slash';
      }
    });
  });

  if (formPass) {
    formPass.addEventListener('submit', async function (e) {
      e.preventDefault();
      hideAlert();

      var newPass = (document.getElementById('new_password') || {}).value || '';
      var newPassConf = (document.getElementById('new_password_confirmation') || {}).value || '';

      if (newPass.length < 6) {
        showAlert('warning', 'Password baru minimal 6 karakter.');
        return;
      }

      if (newPass !== newPassConf) {
        showAlert('warning', 'Konfirmasi password baru tidak sama.');
        return;
      }

      try {
        setLoading(true);

        var fd = new FormData(formPass);

        if (inpEmail && !inpEmail.readOnly) {
          fd.append('email', inpEmail.value || '');
        }

        var res = await fetch(API_PROFIL_PASS, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'X-CSRF-TOKEN': csrfToken(),
            'Accept': 'application/json'
          },
          body: fd
        });

        var json = await res.json().catch(function(){ return {}; });

        if (!res.ok) {
          if (json.errors) {
            var firstKey = Object.keys(json.errors)[0];
            var firstMsg = json.errors[firstKey] && json.errors[firstKey][0];
            throw new Error(firstMsg || json.message || 'Gagal menyimpan password.');
          }
          throw new Error(json.message || 'Gagal menyimpan password.');
        }

        formPass.reset();
        loadProfil();

        var modalProfilInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalProfilInstance) {
          modalProfilInstance.hide();
        }

        setTimeout(function () {
          if (modalSuksesEl) {
            var modalSukses = new bootstrap.Modal(modalSuksesEl);
            modalSukses.show();
          }
        }, 250);

      } catch(err) {
        console.error(err);
        showAlert('danger', err.message || 'Terjadi kesalahan saat menyimpan password.');
      } finally {
        setLoading(false);
      }
    });
  }

});
</script>
@endpush