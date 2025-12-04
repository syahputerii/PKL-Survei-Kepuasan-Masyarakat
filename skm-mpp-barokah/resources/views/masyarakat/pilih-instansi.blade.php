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
    @php
        $instansiList = [
            [
                'nama'      => 'Dinas Kependudukan dan Pencatatan Sipil',
                'singkatan' => 'Disdukcapil',
                'jenis'     => 'Pelayanan Administrasi',
            ],
            [
                'nama'      => 'Dinas Kesehatan',
                'singkatan' => 'Dinkes',
                'jenis'     => 'Pelayanan Kesehatan',
            ],
            [
                'nama'      => 'Dinas Pendidikan',
                'singkatan' => 'Disdik',
                'jenis'     => 'Pelayanan Pendidikan',
            ],
            [
                'nama'      => 'Dinas Sosial',
                'singkatan' => 'Dinsos',
                'jenis'     => 'Pelayanan Sosial',
            ],
            [
                'nama'      => 'Dinas Perhubungan',
                'singkatan' => 'Dishub',
                'jenis'     => 'Pelayanan Transportasi',
            ],
            [
                'nama'      => 'Dinas Pekerjaan Umum dan Perumahan Rakyat',
                'singkatan' => 'DPUPR',
                'jenis'     => 'Pelayanan Infrastruktur',
            ],
            [
                'nama'      => 'Badan Pelayanan Perizinan Terpadu',
                'singkatan' => 'BPPT',
                'jenis'     => 'Pelayanan Perizinan',
            ],
            [
                'nama'      => 'Kantor Pajak Daerah',
                'singkatan' => 'KPD',
                'jenis'     => 'Pelayanan Pajak',
            ],
            [
                'nama'      => 'Dinas Tenaga Kerja dan Transmigrasi',
                'singkatan' => 'Disnakertrans',
                'jenis'     => 'Pelayanan Ketenagakerjaan',
            ],
        ];
    @endphp

    <div class="instansi-topbar">
        <div class="instansi-count">
            Menampilkan {{ count($instansiList) }} instansi terdaftar.
        </div>

        <div class="instansi-search">
            <input type="text"
                   id="searchInstansi"
                   class="form-control form-control-sm"
                   placeholder="Cari nama instansi atau singkatan...">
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
            <tbody>
            @foreach ($instansiList as $index => $instansi)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $instansi['nama'] }}</td>
                    <td>
                        <span class="badge-chip">
                            {{ $instansi['singkatan'] }}
                        </span>
                    </td>
                    <td>{{ $instansi['jenis'] }}</td>
                    <td>
                        {{-- nanti route ini bisa diarahkan ke halaman pilih jenis pelayanan --}}
                        <a href="{{ route('masyarakat.survei') }}" class="btn btn-survey">
                            Isi Survei
                        </a>
                    </td>
                </tr>
            @endforeach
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
        const inputSearch = document.getElementById('searchInstansi');
        const table = document.getElementById('tableInstansi');
        if (!inputSearch || !table) return;

        const rows = table.querySelectorAll('tbody tr');

        inputSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    });
</script>
@endsection