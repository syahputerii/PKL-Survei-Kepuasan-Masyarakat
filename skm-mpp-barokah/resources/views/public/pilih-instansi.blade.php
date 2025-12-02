@extends('layouts.public')

@section('title', 'Pilih Instansi')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-center mb-3">Pilih Instansi</h4>
    <p class="text-muted text-center mb-1">
        Silakan pilih instansi yang ingin Anda berikan penilaian pelayanannya
    </p>
    <p class="text-muted text-center">
        Total <strong>8 instansi</strong> tersedia untuk survei kepuasan masyarakat
    </p>
</div>

<div class="card card-hero">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th>Nama Instansi</th>
                <th>Singkatan</th>
                <th>Jenis Layanan</th>
                <th class="text-center" style="width: 120px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            {{-- contoh data statis, nanti bisa diganti loop dari database --}}
            @for ($i = 1; $i <= 5; $i++)
                <tr>
                    <td>{{ $i }}</td>
                    <td>Dinas Pelayanan Contoh {{ $i }}</td>
                    <td>DPC{{ $i }}</td>
                    <td>Pelayanan Perizinan</td>
                    <td class="text-center">
                        <a href="{{ route('public.survei') }}" class="btn btn-sm btn-dark rounded-pill px-3">
                            Survei
                        </a>
                    </td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>
</div>
@endsection