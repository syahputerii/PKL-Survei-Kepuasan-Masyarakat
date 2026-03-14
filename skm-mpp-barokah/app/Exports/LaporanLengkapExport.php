<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanLengkapExport implements WithMultipleSheets
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new BaseArraySheetExport(
                'Ringkasan',
                $this->data['ringkasan'] ?? [],
                ['Field', 'Nilai']
            ),
            new BaseArraySheetExport(
                'Layanan',
                $this->data['layanan'] ?? [],
                ['No', 'Nama Layanan', 'Nilai IKM']
            ),
            new BaseArraySheetExport(
                'Distribusi',
                $this->data['distribusi'] ?? [],
                ['No', 'Kategori', 'Jumlah']
            ),
            new BaseArraySheetExport(
                'Responden',
                $this->data['responden'] ?? [],
                ['No', 'ID Survei', 'Tanggal Isi', 'Nama', 'Usia', 'Jenis Kelamin', 'Pekerjaan', 'Pendidikan', 'Alamat', 'Layanan', 'Nilai IKM']
            ),
            new BaseArraySheetExport(
                'Detail Survei',
                $this->data['detail_survei'] ?? [],
                ['No', 'ID Survei', 'Tanggal Isi', 'Nama', 'Usia', 'Jenis Kelamin', 'Pekerjaan', 'Pendidikan', 'Alamat', 'Layanan', 'Kritik', 'Saran']
            ),
            new BaseArraySheetExport(
                'Jawaban',
                $this->data['jawaban'] ?? [],
                ['No', 'ID Survei', 'Nama Responden', 'Layanan', 'No Pertanyaan', 'Pertanyaan', 'Nilai', 'Tanggal Isi']
            ),
        ];
    }
}