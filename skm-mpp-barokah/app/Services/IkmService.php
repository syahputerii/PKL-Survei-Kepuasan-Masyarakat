<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IkmService
{
    /*
    =================================
    HITUNG IKM (GLOBAL atau FILTERED)
    =================================
    */
    public static function hitungIKM($baseQuery = null): float
    {
        // Jika tidak ada query dari controller,
        // gunakan semua data survei yang sudah submit
        if (!$baseQuery) {
            $baseQuery = DB::table('survei')
                ->where('survei.status_submit', 1);
        }

        // Ambil rata-rata nilai bintang dari jawaban
        $avgNilai = $baseQuery
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->avg('jawaban.nilai_bintang');

        // Jika tidak ada data, return 0
        if (!$avgNilai) {
            return 0;
        }

        /*
        =================================
        KONVERSI KE SKALA 0–100
        =================================
        nilai_bintang diasumsikan skala 1–5
        rumus:
        (avg / 5) * 100
        sama dengan:
        avg * 20
        */
        return round($avgNilai * 20, 2);
    }

    /*
    =================================
    KATEGORI MUTU
    =================================
    */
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