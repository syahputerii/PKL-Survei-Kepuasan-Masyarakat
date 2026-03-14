<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\IkmService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $periode = $request->query('periode', 'bulanan');

        if (!in_array($periode, ['harian', 'bulanan', 'triwulan'])) {
            $periode = 'bulanan';
        }

        $base = DB::table('survei')
            ->where('survei.status_submit', 1);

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

        $base->whereBetween('survei.created_at', [$start, $end]);

        Log::info('SUPERADMIN DASHBOARD API', [
            'full_url' => $request->fullUrl(),
            'periode' => $periode,
            'query' => $request->query(),
            'start' => $start->toDateTimeString(),
            'end' => $end->toDateTimeString(),
            'total_after_filter' => (clone $base)->count(),
        ]);

        $totalSurvei = (clone $base)->count();

        $totalResponden = (clone $base)
            ->distinct()
            ->count('survei.id_responden');

        $totalInstansi = (clone $base)
            ->distinct()
            ->count('survei.id_instansi');

        $avgNilai = IkmService::hitungIKM(clone $base);

        if ($periode === 'harian') {
            $grafik = (clone $base)
                ->selectRaw("HOUR(survei.created_at) as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label')
                ->get()
                ->map(fn ($r) => [
                    'label' => sprintf('%02d:00', $r->label),
                    'total' => $r->total,
                ]);
        } elseif ($periode === 'triwulan') {
            $grafik = (clone $base)
                ->selectRaw("DATE_FORMAT(survei.created_at, '%Y-%m') as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label')
                ->get();
        } else {
            $grafik = (clone $base)
                ->selectRaw("DATE(survei.created_at) as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label')
                ->get();
        }

        $topInstansi = (clone $base)
            ->join('instansi', 'instansi.id_instansi', '=', 'survei.id_instansi')
            ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->selectRaw("
                instansi.nama_instansi,
                ROUND(AVG(jawaban.nilai_bintang) * 20, 2) AS rata_nilai,
                COUNT(DISTINCT survei.id_survei) AS total_survei,
                COUNT(DISTINCT survei.id_responden) AS responden
            ")
            ->groupBy('instansi.nama_instansi')
            ->orderByDesc('rata_nilai')
            ->get();

        return response()->json([
            'message' => 'OK',
            'data' => [
                'periode' => $periode,
                'cards' => [
                    'total_survei'    => $totalSurvei,
                    'total_responden' => $totalResponden,
                    'total_instansi'  => $totalInstansi,
                    'rata_rata_nilai' => $avgNilai,
                ],
                'grafik' => $grafik,
                'top_instansi' => $topInstansi,
            ],
        ]);
    }

    public function publicSetting(): JsonResponse
    {
        $setting = DB::table('dashboard_settings')->first();

        if (!$setting) {
            return response()->json([
                'message' => 'OK',
                'data' => [
                    'public_periode' => 'bulanan',
                    'is_public_sync' => false,
                    'published_at' => null,
                ],
            ]);
        }

        return response()->json([
            'message' => 'OK',
            'data' => [
                'public_periode' => $setting->public_periode,
                'is_public_sync' => (bool) $setting->is_public_sync,
                'published_at' => $setting->published_at,
            ],
        ]);
    }

    public function savePublicSetting(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'public_periode' => 'required|in:harian,bulanan,triwulan',
            'is_public_sync' => 'required|boolean',
        ]);

        $now = now();
        $user = auth('super_admin')->user();

        $existing = DB::table('dashboard_settings')->first();

        $data = [
            'public_periode' => $validated['public_periode'],
            'is_public_sync' => $validated['is_public_sync'],
            'updated_by' => $user?->id_pengguna,
            'updated_at' => $now,
        ];

        if ($validated['is_public_sync']) {
            $data['published_at'] = $now;
        } else {
            $data['published_at'] = null;
        }

        if ($existing) {
            DB::table('dashboard_settings')
                ->where('id', $existing->id)
                ->update($data);
        } else {
            $data['created_at'] = $now;
            DB::table('dashboard_settings')->insert($data);
        }

        return response()->json([
            'message' => 'Pengaturan dashboard masyarakat berhasil disimpan',
            'data' => [
                'public_periode' => $data['public_periode'],
                'is_public_sync' => (bool) $data['is_public_sync'],
                'published_at' => $data['published_at'],
            ],
        ]);
    }
}