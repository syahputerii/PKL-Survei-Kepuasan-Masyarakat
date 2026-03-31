<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\IkmService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $periode = $request->query('periode', 'bulanan');

        if (!in_array($periode, ['harian', 'bulanan', 'triwulan'])) {
            $periode = 'bulanan';
        }

        [$periode, $start, $end] = $this->resolvePeriodeRange($periode);

        $base = DB::table('survei')
            ->where('survei.status_submit', 1)
            ->whereBetween('survei.created_at', [$start, $end]);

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

        /*
        |--------------------------------------------------------------------------
        | 1. Grafik lama opsional (jumlah survei per periode)
        |--------------------------------------------------------------------------
        */
        if ($periode === 'harian') {
            $grafik = (clone $base)
                ->selectRaw("HOUR(survei.created_at) as urut, CONCAT(LPAD(HOUR(survei.created_at), 2, '0'), ':00') as label, COUNT(*) as total")
                ->groupBy('urut', 'label')
                ->orderBy('urut')
                ->get();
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

        /*
        |--------------------------------------------------------------------------
        | 2. Nilai IKM antar instansi
        |--------------------------------------------------------------------------
        */
        $ikmAntarInstansi = (clone $base)
            ->join('instansi', 'instansi.id_instansi', '=', 'survei.id_instansi')
            ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->selectRaw("
                instansi.nama_instansi,
                ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) AS rata_nilai
            ")
            ->groupBy('instansi.nama_instansi')
            ->orderByDesc('rata_nilai')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 3. Tren nilai IKM per periode
        |--------------------------------------------------------------------------
        */
        if ($periode === 'harian') {
            $trenIkm = (clone $base)
                ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
                ->selectRaw("
                    HOUR(survei.created_at) as urut,
                    CONCAT(LPAD(HOUR(survei.created_at), 2, '0'), ':00') as label,
                    ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) as nilai_ikm
                ")
                ->groupBy('urut', 'label')
                ->orderBy('urut')
                ->get()
                ->map(function ($row) {
                    return [
                        'label' => $row->label,
                        'nilai_ikm' => (float) $row->nilai_ikm,
                    ];
                });
        } elseif ($periode === 'triwulan') {
            $trenIkm = (clone $base)
                ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
                ->selectRaw("
                    DATE_FORMAT(survei.created_at, '%Y-%m') as label,
                    ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) as nilai_ikm
                ")
                ->groupBy('label')
                ->orderBy('label')
                ->get()
                ->map(function ($row) {
                    return [
                        'label' => $row->label,
                        'nilai_ikm' => (float) $row->nilai_ikm,
                    ];
                });
        } else {
            $trenIkm = (clone $base)
                ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
                ->selectRaw("
                    DATE(survei.created_at) as label,
                    ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) as nilai_ikm
                ")
                ->groupBy('label')
                ->orderBy('label')
                ->get()
                ->map(function ($row) {
                    return [
                        'label' => $row->label,
                        'nilai_ikm' => (float) $row->nilai_ikm,
                    ];
                });
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Jumlah responden per instansi
        |--------------------------------------------------------------------------
        */
        $respondenPerInstansi = (clone $base)
            ->join('instansi', 'instansi.id_instansi', '=', 'survei.id_instansi')
            ->selectRaw("
                instansi.nama_instansi,
                COUNT(DISTINCT survei.id_responden) AS total_responden
            ")
            ->groupBy('instansi.nama_instansi')
            ->orderByDesc('total_responden')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 5. Detail instansi untuk tabel
        |--------------------------------------------------------------------------
        */
        $topInstansi = (clone $base)
            ->join('instansi', 'instansi.id_instansi', '=', 'survei.id_instansi')
            ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->selectRaw("
                instansi.id_instansi,
                instansi.nama_instansi,
                ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) AS rata_nilai,
                COUNT(DISTINCT survei.id_survei) AS total_survei,
                COUNT(DISTINCT survei.id_responden) AS responden
            ")
            ->groupBy('instansi.id_instansi', 'instansi.nama_instansi')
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
                'ikm_antar_instansi' => $ikmAntarInstansi,
                'tren_ikm' => $trenIkm,
                'responden_per_instansi' => $respondenPerInstansi,
                'top_instansi' => $topInstansi,
            ],
        ]);
    }

    public function respondenInstansi(Request $request, $id_instansi): JsonResponse
    {
        $periode = $request->query('periode', 'bulanan');

        if (!in_array($periode, ['harian', 'bulanan', 'triwulan'])) {
            $periode = 'bulanan';
        }

        [$periode, $start, $end] = $this->resolvePeriodeRange($periode);

        $instansi = DB::table('instansi')
            ->where('id_instansi', $id_instansi)
            ->first();

        if (!$instansi) {
            return response()->json([
                'message' => 'Instansi tidak ditemukan',
            ], 404);
        }

        $baseResponden = DB::table('survei')
            ->join('responden', 'responden.id_responden', '=', 'survei.id_responden')
            ->where('survei.status_submit', 1)
            ->where('survei.id_instansi', $id_instansi)
            ->whereBetween('survei.created_at', [$start, $end]);

        $totalResponden = (clone $baseResponden)
            ->distinct()
            ->count('survei.id_responden');

        $usia = (clone $baseResponden)
            ->selectRaw("
                CASE
                    WHEN responden.usia IS NULL THEN 'Tidak Diisi'
                    WHEN responden.usia < 20 THEN '< 20 Tahun'
                    WHEN responden.usia BETWEEN 20 AND 30 THEN '20 - 30 Tahun'
                    WHEN responden.usia BETWEEN 31 AND 40 THEN '31 - 40 Tahun'
                    WHEN responden.usia BETWEEN 41 AND 50 THEN '41 - 50 Tahun'
                    ELSE '> 50 Tahun'
                END as label,
                COUNT(DISTINCT survei.id_responden) as total
            ")
            ->groupBy('label')
            ->orderByRaw("
                CASE
                    WHEN label = 'Tidak Diisi' THEN 0
                    WHEN label = '< 20 Tahun' THEN 1
                    WHEN label = '20 - 30 Tahun' THEN 2
                    WHEN label = '31 - 40 Tahun' THEN 3
                    WHEN label = '41 - 50 Tahun' THEN 4
                    ELSE 5
                END
            ")
            ->get();

        $jenisKelamin = (clone $baseResponden)
            ->selectRaw("
                COALESCE(NULLIF(responden.jenis_kelamin, ''), 'Tidak Diisi') as label,
                COUNT(DISTINCT survei.id_responden) as total
            ")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $pendidikan = (clone $baseResponden)
            ->selectRaw("
                COALESCE(NULLIF(responden.pendidikan_terakhir, ''), 'Tidak Diisi') as label,
                COUNT(DISTINCT survei.id_responden) as total
            ")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $pekerjaanRaw = (clone $baseResponden)
            ->selectRaw("
                COALESCE(NULLIF(responden.pekerjaan, ''), 'Tidak Diisi') as label,
                COUNT(DISTINCT survei.id_responden) as total
            ")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $pekerjaan = $this->groupNormalizedDistribution($pekerjaanRaw, function ($label) {
            return $this->normalizePekerjaan($label);
        });

        $alamatRaw = (clone $baseResponden)
            ->selectRaw("
                COALESCE(NULLIF(responden.alamat, ''), 'Tidak Diisi') as label,
                COUNT(DISTINCT survei.id_responden) as total
            ")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $alamat = $this->groupNormalizedDistribution($alamatRaw, function ($label) {
            return $this->normalizeAlamat($label);
        });

        return response()->json([
            'message' => 'OK',
            'data' => [
                'instansi' => [
                    'id_instansi' => $instansi->id_instansi,
                    'nama_instansi' => $instansi->nama_instansi,
                ],
                'periode' => $periode,
                'total_responden' => $totalResponden,
                'distribusi' => [
                    'usia' => $usia,
                    'jenis_kelamin' => $jenisKelamin,
                    'pendidikan' => $pendidikan,
                    'pekerjaan' => $pekerjaan,
                    'alamat' => $alamat,
                ],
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

    private function resolvePeriodeRange(string $periode): array
    {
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

        return [$periode, $start, $end];
    }

    private function normalizeText(?string $value): string
    {
        if ($value === null) {
            return 'Tidak Diisi';
        }

        $value = trim(mb_strtolower($value));

        if ($value === '') {
            return 'Tidak Diisi';
        }

        $value = preg_replace('/\s+/', ' ', $value);

        return $value ?: 'Tidak Diisi';
    }

    private function normalizeAlamat(?string $value): string
    {
        $value = $this->normalizeText($value);

        if ($value === 'Tidak Diisi') {
            return $value;
        }

        $patterns = [
            '/^kecamatan\s+/u',
            '/^kec\.\s*/u',
            '/^kabupaten\s+/u',
            '/^kab\.\s*/u',
            '/^kota\s+/u',
        ];

        $value = preg_replace($patterns, '', $value);
        $value = trim($value);

        if ($value === '') {
            return 'Tidak Diisi';
        }

        $map = [
            'martapura kota' => 'Martapura',
            'martapura' => 'Martapura',
        ];

        return $map[$value] ?? ucwords($value);
    }

    private function normalizePekerjaan(?string $value): string
    {
        $value = $this->normalizeText($value);

        if ($value === 'Tidak Diisi') {
            return $value;
        }

        $map = [
            'pns' => 'PNS',
            'pegawai negeri' => 'PNS',
            'pegawai negeri sipil' => 'PNS',

            'wiraswasta' => 'Wiraswasta',
            'wirausaha' => 'Wiraswasta',

            'ibu rumah tangga' => 'Ibu Rumah Tangga',
            'irt' => 'Ibu Rumah Tangga',

            'pelajar' => 'Pelajar/Mahasiswa',
            'mahasiswa' => 'Pelajar/Mahasiswa',
            'pelajar/mahasiswa' => 'Pelajar/Mahasiswa',

            'tni' => 'TNI/Polri',
            'polri' => 'TNI/Polri',
            'tni/polri' => 'TNI/Polri',

            'pegawai swasta' => 'Pegawai Swasta',
            'swasta' => 'Pegawai Swasta',
        ];

        return $map[$value] ?? ucwords($value);
    }

    private function groupNormalizedDistribution($rows, callable $normalizer): Collection
    {
        $grouped = [];

        foreach ($rows as $row) {
            $label = $normalizer($row->label ?? null);

            if (!isset($grouped[$label])) {
                $grouped[$label] = 0;
            }

            $grouped[$label] += (int) ($row->total ?? 0);
        }

        arsort($grouped);

        return collect($grouped)
            ->map(function ($total, $label) {
                return [
                    'label' => $label,
                    'total' => $total,
                ];
            })
            ->values();
    }
}