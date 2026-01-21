<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IkmService
{
    public static function hitungIKM(): float
    {
        $avgNilai = DB::table('jawaban')->avg('nilai_bintang');
        if (!$avgNilai) return 0;
        return round($avgNilai * 25, 2);
    }

    public static function kategoriMutu(float $ikm): string
    {
        if ($ikm >= 88) return 'A (Sangat Baik)';
        if ($ikm >= 76) return 'B (Baik)';
        if ($ikm >= 65) return 'C (Kurang Baik)';
        return 'D (Tidak Baik)';
    }
}
