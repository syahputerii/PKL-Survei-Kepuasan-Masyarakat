<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanExport implements FromArray, WithHeadings, ShouldAutoSize
{
    protected array $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function headings(): array
    {
        if (empty($this->rows)) {
            return [
                'No',
                'Nama',
                'Usia',
                'Jenis Kelamin',
                'Pekerjaan',
                'Pendidikan',
                'Alamat',
                'Layanan',
                'Nilai IKM',
            ];
        }

        return array_keys($this->rows[0]);
    }

    public function array(): array
    {
        return array_map(function ($row) {
            return [
                $row['No'] ?? '',
                $row['Nama'] ?? '-',
                $row['Usia'] ?? '-',
                $row['Jenis Kelamin'] ?? '-',
                $row['Pekerjaan'] ?? '-',
                $row['Pendidikan'] ?? '-',
                $row['Alamat'] ?? '-',
                $row['Layanan'] ?? '-',
                $row['Nilai IKM'] ?? '0.00',
            ];
        }, $this->rows);
    }
}