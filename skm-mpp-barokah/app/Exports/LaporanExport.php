<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanExport implements FromArray, WithHeadings, ShouldAutoSize
{
    protected array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function headings(): array
    {
        return ['Nama', 'Nilai', 'Tanggal'];
    }

    public function array(): array
    {
        return array_map(function ($row) {
            return [
                $row['nama'] ?? '-',
                $row['nilai'] ?? 0,
                $row['tanggal'] ?? '-',
            ];
        }, $this->items);
    }
}