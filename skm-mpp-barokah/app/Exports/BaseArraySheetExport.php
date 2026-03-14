<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BaseArraySheetExport implements FromArray, WithTitle, WithHeadings, ShouldAutoSize
{
    protected $title;
    protected $rows;
    protected $headings;

    public function __construct(string $title, array $rows, array $headings = [])
    {
        $this->title = $title;
        $this->rows = $rows;
        $this->headings = $headings;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function array(): array
    {
        return $this->rows;
    }
}