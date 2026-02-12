<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IkmService
{
    /*
    =================================
    🔥 HITUNG IKM (GLOBAL atau FILTERED)
    =================================
    */
    public static function hitungIKM($baseQuery = null): float
    {
        // 🔥 kalau tidak ada query → pakai default semua data
        if (!$baseQuery) {
            $baseQuery = DB::table('survei')
                ->where('survei.status_submit', 1);
        }

        $avgNilai = $baseQuery
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->avg('jawaban.nilai_bintang');

        if (!$avgNilai) return 0;

        return round($avgNilai * 25, 2);
    }


    /*
    =================================
    🔥 KATEGORI MUTU
    =================================
    */
    public static function kategoriMutu(float $ikm): string
    {
        if ($ikm >= 88) return 'A (Sangat Baik)';
        if ($ikm >= 76) return 'B (Baik)';
        if ($ikm >= 65) return 'C (Kurang Baik)';
        return 'D (Tidak Baik)';
    }
}
