@extends('layouts.masyarakat')

@section('title', 'Pilih Instansi')

@section('content')
<div class="mb-4 text-center">
    <div class="form-step-label mb-1">Langkah 2 dari 4</div>
    <h4 class="fw-bold mb-1">Pilih Instansi</h4>
    <p class="instansi-subtitle mb-0">
        Silakan memilih instansi yang ingin Anda berikan penilaian pelayanannya.
        Jenis pelayanan spesifik akan dipilih pada tahap berikutnya.
    </p>
</div>

<div class="card card-hero">
    <div class="instansi-topbar">
        <div class="instansi-count">
            Menampilkan <span id="totalInstansi">0</span> instansi terdaftar.
        </div>

        <div class="instansi-search">
            <input type="text"
                   id="searchInstansi"
                   class="form-control form-control-sm"
                   placeholder="Cari nama instansi...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-instansi align-middle" id="tableInstansi">
            <thead>
            <tr>
                <th style="width: 60px;" class="text-center">No</th>
                <th>Nama Instansi</th>
                <th style="width: 160px;">Singkatan</th>
                <th>Jenis Pelayanan</th>
                <th style="width: 140px;">Aksi</th>
            </tr>
            </thead>
            <tbody id="instansiBody">
            </tbody>
        </table>
    </div>
</div>

<div class="text-center text-hint mt-3">
    Jika instansi yang Anda cari belum tercantum, silakan menghubungi petugas di loket informasi.
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const tbody = document.getElementById('instansiBody');
    const totalEl = document.getElementById('totalInstansi');
    const searchInput = document.getElementById('searchInstansi');

    let instansiData = [];
    let selectedInstansiId = null;

    async function initDraftData() {
        try {
            const result = await loadDraft();

            if (result.success && result.data && result.data.id_instansi) {
                selectedInstansiId = Number(result.data.id_instansi);
                sessionStorage.setItem('id_instansi', result.data.id_instansi);
            } else {
                const sessionInstansi = sessionStorage.getItem('id_instansi');
                selectedInstansiId = sessionInstansi ? Number(sessionInstansi) : null;
            }
        } catch (err) {
            console.error('Gagal memuat draft instansi', err);
            const sessionInstansi = sessionStorage.getItem('id_instansi');
            selectedInstansiId = sessionInstansi ? Number(sessionInstansi) : null;
        }
    }

    async function loadInstansi() {
        try {
            const res = await fetch('/api/instansi', {
                credentials: 'same-origin'
            });

            if (!res.ok) {
                throw new Error('Server error: ' + res.status);
            }

            const json = await res.json();

            if (!json.success) {
                alert('Gagal memuat data instansi');
                return;
            }

            instansiData = json.data;
            totalEl.textContent = json.total;

            renderTable(instansiData);

        } catch (err) {
            console.error(err);
            alert('Error memuat instansi');
        }
    }

    function renderTable(data) {
        tbody.innerHTML = '';

        data.forEach((item, index) => {
            const isSelected = selectedInstansiId === Number(item.id_instansi);

            const tr = document.createElement('tr');
            if (isSelected) {
                tr.classList.add('table-active');
            }

            tr.innerHTML = `
                <td class="text-center">${index + 1}</td>
                <td>
                    ${item.nama_instansi}
                    ${isSelected ? '<div class="small text-success mt-1">Instansi terpilih sebelumnya</div>' : ''}
                </td>
                <td>
                    <span class="badge-chip">
                        ${item.singkatan ?? '-'}
                    </span>
                </td>
                <td>${item.jenis_pelayanan}</td>
                <td>
                    <button type="button"
                            class="btn btn-survey"
                            data-id="${item.id_instansi}"
                            data-nama="${escapeHtml(item.nama_instansi)}">
                        ${isSelected ? 'Lanjut Isi Survei' : 'Isi Survei'}
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
        });

        bindInstansiButtons();
    }

    function bindInstansiButtons() {
        document.querySelectorAll('.btn-survey').forEach(button => {
            button.addEventListener('click', async function () {
                const idInstansi = Number(this.dataset.id);
                const namaInstansi = this.dataset.nama;

                try {
                    const result = await saveDraft({
                        last_step: 2,
                        id_instansi: idInstansi
                    });

                    if (!result.success) {
                        alert(result.message || 'Gagal menyimpan pilihan instansi.');
                        return;
                    }

                    selectedInstansiId = idInstansi;

                    sessionStorage.setItem('id_instansi', idInstansi);
                    sessionStorage.setItem('nama_instansi', namaInstansi);

                    window.location.href = "{{ route('masyarakat.survei') }}";
                } catch (err) {
                    console.error(err);
                    alert('Terjadi kesalahan saat menyimpan pilihan instansi.');
                }
            });
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    // search
    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase().trim();

        const filtered = instansiData.filter(item =>
            (item.nama_instansi || '').toLowerCase().includes(keyword)
        );

        renderTable(filtered);
    });

    await initDraftData();
    await loadInstansi();
});
</script>
@endsection