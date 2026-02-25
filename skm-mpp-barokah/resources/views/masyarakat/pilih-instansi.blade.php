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
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('instansiBody');
    const totalEl = document.getElementById('totalInstansi');
    const searchInput = document.getElementById('searchInstansi');

    let instansiData = [];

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
            const tr = document.createElement('tr');

            tr.innerHTML = `
                <td class="text-center">${index + 1}</td>
                <td>${item.nama_instansi}</td>
                <td>
                    <span class="badge-chip">
                        ${item.singkatan ?? '-'}
                    </span>
                </td>
                <td>${item.jenis_pelayanan}</td>
                <td>
                    <a href="/survei"
                    class="btn btn-survey"
                    onclick="
                        sessionStorage.setItem('id_instansi', '${item.id_instansi}');
                        sessionStorage.setItem('nama_instansi', '${item.nama_instansi}');
                    ">
                        Isi Survei
                    </a>
                </td>
            `;

            tbody.appendChild(tr);
        });
    }


    // search
    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();

        const filtered = instansiData.filter(item =>
            item.nama_instansi.toLowerCase().includes(keyword)
        );

        renderTable(filtered);
    });

    loadInstansi();
});
</script>
@endsection
