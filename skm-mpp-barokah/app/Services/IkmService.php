<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IkmService
{
    
    public static function hitungIKM($baseQuery = null): float
    {
        if (!$baseQuery) {
            $baseQuery = DB::table('survei')
                ->where('survei.status_submit', 1);
        }

        $avgNilai = $baseQuery
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->avg('jawaban.nilai_bintang');

        if (!$avgNilai) {
            return 0;
        }

    
        return round($avgNilai * 20, 2);
    }

    public static function kategoriMutu(float $ikm): string
    {
        if ($ikm >= 88) {
            return 'A (Sangat Baik)';
        }

        if ($ikm >= 76) {
            return 'B (Baik)';
        }

        if ($ikm >= 65) {
            return 'C (Kurang Baik)';
        }

        return 'D (Tidak Baik)';
    }
}