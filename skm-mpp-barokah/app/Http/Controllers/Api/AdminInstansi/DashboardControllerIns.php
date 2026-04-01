<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\IkmService;

class DashboardControllerIns extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = Auth::guard('admin_instansi')->user();

        if (!$user || !$user->id_instansi) {
            return response()->json([
                'message' => 'Instansi tidak ditemukan untuk user ini'
            ], 403);
        }

        $idInstansi = $user->id_instansi;
        $periode = $request->query('periode', 'bulanan');

        if (!in_array($periode, ['harian', 'bulanan', 'triwulan'])) {
            $periode = 'bulanan';
        }

        /*
        =========================
        FILTER RANGE TANGGAL
        =========================
        */
        switch ($periode) {
            case 'harian':
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                break;

            case 'triwulan':
                $start = Carbon::now()->startOfQuarter();
                $end   = Carbon::now()->endOfQuarter();
                break;

            case 'bulanan':
            default:
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $periode = 'bulanan';
                break;
        }

        /*
        =========================
        TOTAL SURVEI DIKIRIM
        =========================
        */
        $totalSent = DB::table('penerima_survei')
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->where('penerima_survei.send_status', 'sent')
            ->count();

        $sentDelta = DB::table('penerima_survei')
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->where('penerima_survei.send_status', 'sent')
            ->where('penerima_survei.tanggal_kirim', '>=', now()->subWeek())
            ->count();

        /*
        =========================
        BASE QUERY RESPON / IKM
        =========================
        */
        $baseSurvei = DB::table('survei')
            ->where('survei.id_instansi', $idInstansi)
            ->where('survei.status_submit', 1)
            ->whereBetween('survei.created_at', [$start, $end]);

        /*
        =========================
        TOTAL RESPON MASUK
        =========================
        */
        $totalResponses = (clone $baseSurvei)->count();

        $responsesDelta = DB::table('survei')
            ->where('survei.id_instansi', $idInstansi)
            ->where('survei.status_submit', 1)
            ->where('survei.created_at', '>=', now()->subWeek())
            ->count();

        /*
        =========================
        RATA-RATA IKM
        =========================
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
        LABEL PERIODE AKTIF
        =========================
        */
        $periodeLabel = $this->buildPeriodeLabel($periode, $start, $end);

        /*
        =========================
        CHART
        =========================
        */
        $labels = [];
        $values = [];

        if ($periode === 'harian') {
            for ($i = 0; $i < 24; $i++) {
                $hourBase = DB::table('survei')
                    ->where('survei.id_instansi', $idInstansi)
                    ->where('survei.status_submit', 1)
                    ->whereDate('survei.created_at', Carbon::today()->toDateString())
                    ->whereRaw('HOUR(survei.created_at) = ?', [$i]);

                $labels[] = sprintf('%02d:00', $i);
                $values[] = round(IkmService::hitungIKM(clone $hourBase), 2);
            }
        } elseif ($periode === 'triwulan') {
            $quarterStart = Carbon::now()->startOfQuarter()->copy();

            for ($i = 0; $i < 3; $i++) {
                $date = $quarterStart->copy()->addMonths($i);

                $monthlyBase = DB::table('survei')
                    ->where('survei.id_instansi', $idInstansi)
                    ->where('survei.status_submit', 1)
                    ->whereMonth('survei.created_at', $date->month)
                    ->whereYear('survei.created_at', $date->year);

                $labels[] = $date->locale('id')->translatedFormat('M');
                $values[] = round(IkmService::hitungIKM(clone $monthlyBase), 2);
            }
        } else {
            $daysInMonth = Carbon::now()->daysInMonth;

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dailyBase = DB::table('survei')
                    ->where('survei.id_instansi', $idInstansi)
                    ->where('survei.status_submit', 1)
                    ->whereDay('survei.created_at', $day)
                    ->whereMonth('survei.created_at', Carbon::now()->month)
                    ->whereYear('survei.created_at', Carbon::now()->year);

                $labels[] = (string) $day;
                $values[] = round(IkmService::hitungIKM(clone $dailyBase), 2);
            }
        }

        return response()->json([
            'periode'         => $periode,
            'periodeLabel'    => $periodeLabel,
            'totalSent'       => $totalSent,
            'sentDelta'       => $sentDelta,
            'totalResponses'  => $totalResponses,
            'responsesDelta'  => $responsesDelta,
            'avgIkm'          => $avgIkm,
            'notification'    => $notification,
            'chartLabels'     => $labels,
            'chartValues'     => $values,
        ]);
    }

    private function buildPeriodeLabel(string $periode, Carbon $start, Carbon $end): string
    {
        switch ($periode) {
            case 'harian':
                return 'Harian (' . $start->locale('id')->translatedFormat('d F Y') . ')';

            case 'triwulan':
                $quarter = (int) ceil($start->month / 3);

                return 'TW ' . $quarter . ': ' .
                    $start->locale('id')->translatedFormat('F') .
                    '–' .
                    $end->locale('id')->translatedFormat('F');

            case 'bulanan':
            default:
                return 'Bulanan (' . $start->locale('id')->translatedFormat('F Y') . ')';
        }
    }
}