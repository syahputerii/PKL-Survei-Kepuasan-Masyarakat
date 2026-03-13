<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\IkmService;

class DashboardControllerIns extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();

        if (!$user || !$user->id_instansi) {
            return response()->json([
                'message' => 'Instansi tidak ditemukan untuk user ini'
            ], 403);
        }

        $idInstansi = $user->id_instansi;

        /*
        =========================
        TOTAL SURVEI DIKIRIM
        =========================
        Tetap dari tabel penerima_survei
        */
        $totalSent = DB::table('penerima_survei')
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->count();

        $sentDelta = DB::table('penerima_survei')
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->where('penerima_survei.created_at', '>=', now()->subWeek())
            ->count();

        /*
        =========================
        BASE QUERY RESPON / IKM
        =========================
        */
        $baseSurvei = DB::table('survei')
            ->where('survei.id_instansi', $idInstansi)
            ->where('survei.status_submit', 1);

        /*
        =========================
        TOTAL RESPON MASUK
        =========================
        */
        $totalResponses = (clone $baseSurvei)->count();

        $responsesDelta = (clone $baseSurvei)
            ->where('survei.created_at', '>=', now()->subWeek())
            ->count();

        /*
        =========================
        RATA-RATA IKM (0–100)
        =========================
        Samakan dengan Super Admin / Masyarakat
        */
        $avgIkm = IkmService::hitungIKM(clone $baseSurvei);

        /*
        =========================
        NOTIFIKASI IKM RENDAH
        =========================
        */
        $notification = null;

        if ($avgIkm > 0 && $avgIkm < 65) {
            $notification = '⚠ Nilai IKM rendah. Perlu evaluasi layanan.';
        }

        /*
        =========================
        CHART 5 BULAN TERAKHIR
        =========================
        Gunakan jawaban.nilai_bintang * 20
        agar konsisten dengan dashboard lain
        */
        $labels = [];
        $values = [];

        for ($i = 4; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $monthlyBase = DB::table('survei')
                ->where('survei.id_instansi', $idInstansi)
                ->where('survei.status_submit', 1)
                ->whereMonth('survei.created_at', $date->month)
                ->whereYear('survei.created_at', $date->year);

            $monthlyIkm = IkmService::hitungIKM(clone $monthlyBase);

            $labels[] = $date->format('M');
            $values[] = round($monthlyIkm, 2);
        }

        return response()->json([
            'totalSent'      => $totalSent,
            'sentDelta'      => $sentDelta,
            'totalResponses' => $totalResponses,
            'responsesDelta' => $responsesDelta,
            'avgIkm'         => $avgIkm,
            'notification'   => $notification,
            'chartLabels'    => $labels,
            'chartValues'    => $values,
        ]);
    }
}