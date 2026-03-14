<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanSuperAdminExport implements WithMultipleSheets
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
                'Instansi',
                $this->data['instansi'] ?? [],
                ['No', 'ID Instansi', 'Nama Instansi', 'Nilai IKM', 'Total Survei', 'Responden', 'Status', 'Kategori', 'Terakhir Survei']
            ),
            new BaseArraySheetExport(
                'Grafik IKM',
                $this->data['grafik_ikm'] ?? [],
                ['No', 'Nama Instansi', 'Nilai IKM']
            ),
            new BaseArraySheetExport(
                'Rekap Survei',
                $this->data['rekap_survei'] ?? [],
                ['No', 'Nama Instansi', 'Total Survei', 'Responden', 'Status']
            ),
        ];
    }
}