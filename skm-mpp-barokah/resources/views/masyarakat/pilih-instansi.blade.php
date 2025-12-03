@extends('layouts.masyarakat')

@section('title', 'Pilih Instansi')

@section('content')
<div class="mb-4 text-center">
    <h4 class="fw-bold mb-1">Pilih Instansi</h4>
    <p class="text-muted mb-0">
        Silakan pilih instansi yang ingin Anda berikan penilaian pelayanannya.
    </p>
</div>

<div class="card card-hero">
    <div class="table-responsive">
        <table class="table table-instansi align-middle">
            <thead>
            <tr>
                <th style="width: 60px;" class="text-center">No</th>
                <th>Nama Instansi</th>
                <th style="width: 160px;">Singkatan</th>
                <th>Jenis Pelayanan</th>
                <th style="width: 140px;" class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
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
                    <td class="text-center">
                        <a href="{{ route('masyarakat.survei') }}" class="btn btn-survey">
                            <span class="me-1">📋</span>
                            Survei
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="text-center text-hint mt-3">
    Total {{ count($instansiList) }} instansi tersedia untuk survei kepuasan masyarakat.
</div>
@endsection