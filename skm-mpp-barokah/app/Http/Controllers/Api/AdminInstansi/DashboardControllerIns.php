<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardControllerIns extends Controller
{
    public function index()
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
        TOTAL RESPON MASUK
        =========================
        */
        $totalResponses = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->count();

        $responsesDelta = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('created_at', '>=', now()->subWeek())
            ->count();

        /*
        =========================
        RATA-RATA IKM (0–100)
        =========================
        */
        $avgIkmRaw = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->avg('ikm_keseluruhan') ?? 0;

        // konversi bintang (1–4) → IKM (0–100)
        $avgIkm = round($avgIkmRaw * 25, 2);

        /*
        =========================
        NOTIFIKASI IKM RENDAH
        =========================
        */
        $notification = null;

        if ($avgIkm > 0 && $avgIkm < 65) {
            $notification = "⚠ Nilai IKM rendah. Perlu evaluasi layanan.";
        }

        /*
        =========================
        CHART 5 BULAN TERAKHIR
        =========================
        */
        $labels = [];
        $values = [];

        for ($i = 4; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);

            $avg = DB::table('survei')
                ->where('id_instansi', $idInstansi)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->avg('ikm_keseluruhan') ?? 0;

            $labels[] = $date->format('M');
            $values[] = round($avg, 2);
        }

        return response()->json([
            'totalSent'        => $totalSent,
            'sentDelta'        => $sentDelta,
            'totalResponses'   => $totalResponses,
            'responsesDelta'   => $responsesDelta,
            'avgIkm'           => $avgIkm,
            'notification'     => $notification,
            'chartLabels'      => $labels,
            'chartValues'      => $values
        ]);
    }
}
