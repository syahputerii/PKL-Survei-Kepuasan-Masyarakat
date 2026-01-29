<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // harian | bulanan | tahunan | triwulan (UI kamu ada triwulan)
        $periode = $request->query('periode', 'bulanan');

        // ====== SESUAI DB KAMU ======
        $tabelSurvei    = 'survei';
        $tabelResponden = 'responden';
        $tabelInstansi  = 'instansi';
        $tabelJawaban   = 'jawaban'; // untuk hitung nilai jika perlu

        // ====== Cards ======
        $totalSurvei    = $this->safeCount($tabelSurvei);
        $totalResponden = $this->safeCount($tabelResponden);
        $totalInstansi  = $this->safeCount($tabelInstansi);

        // ====== Cari kolom nilai yang mungkin ada ======
        // Bisa ada di survei atau di jawaban (tergantung desain)
        $avgNilai = 0.0;

        if (Schema::hasTable($tabelSurvei)) {
            $nilaiColSurvei = $this->firstExistingColumn($tabelSurvei, ['nilai_total', 'nilai', 'skor', 'nilai_skm', 'ikm']);
            if ($nilaiColSurvei) {
                $avgNilai = (float) (DB::table($tabelSurvei)->avg($nilaiColSurvei) ?? 0);
            }
        }

        // Kalau di tabel survei tidak ada kolom nilai, coba dari jawaban
        if ($avgNilai == 0.0 && Schema::hasTable($tabelJawaban)) {
            $nilaiColJawaban = $this->firstExistingColumn($tabelJawaban, ['nilai', 'skor', 'jawaban', 'value']);
            if ($nilaiColJawaban) {
                $avgNilai = (float) (DB::table($tabelJawaban)->avg($nilaiColJawaban) ?? 0);
            }
        }

        $avgNilai = round($avgNilai, 2);

        // ====== Grafik jumlah survei per waktu ======
        $grafik = [];
        if (Schema::hasTable($tabelSurvei)) {
            $createdAtCol = $this->firstExistingColumn($tabelSurvei, ['created_at', 'tanggal', 'tgl', 'waktu', 'filled_at']);
            if ($createdAtCol) {
                if ($periode === 'harian') {
                    $grafik = DB::table($tabelSurvei)
                        ->selectRaw("DATE($createdAtCol) as label, COUNT(*) as total")
                        ->where($createdAtCol, '>=', now()->subDays(14))
                        ->groupBy('label')
                        ->orderBy('label')
                        ->get();
                } elseif ($periode === 'tahunan') {
                    $grafik = DB::table($tabelSurvei)
                        ->selectRaw("YEAR($createdAtCol) as label, COUNT(*) as total")
                        ->where($createdAtCol, '>=', now()->subYears(5)->startOfYear())
                        ->groupBy('label')
                        ->orderBy('label')
                        ->get();
                } elseif ($periode === 'triwulan') {
                    // Triwulan: group per Tahun-Q
                    $grafik = DB::table($tabelSurvei)
                        ->selectRaw("CONCAT(YEAR($createdAtCol), '-Q', QUARTER($createdAtCol)) as label, COUNT(*) as total")
                        ->where($createdAtCol, '>=', now()->subMonths(11))
                        ->groupBy('label')
                        ->orderBy('label')
                        ->get();
                } else {
                    // default bulanan
                    $grafik = DB::table($tabelSurvei)
                        ->selectRaw("DATE_FORMAT($createdAtCol, '%Y-%m') as label, COUNT(*) as total")
                        ->where($createdAtCol, '>=', now()->subMonths(11)->startOfMonth())
                        ->groupBy('label')
                        ->orderBy('label')
                        ->get();
                }
            }
        }

        // ====== Top instansi (kalau struktur mendukung) ======
        $topInstansi = [];

        if (Schema::hasTable($tabelSurvei) && Schema::hasTable($tabelInstansi)) {
            // kolom relasi survei -> instansi
            $fkInstansi = $this->firstExistingColumn($tabelSurvei, ['instansi_id', 'id_instansi']);
            $pkInstansi = $this->firstExistingColumn($tabelInstansi, ['id', 'instansi_id', 'id_instansi']);
            $namaInstansi = $this->firstExistingColumn($tabelInstansi, ['nama_instansi', 'nama', 'name']);

            // nilai rata-rata (dari survei jika ada kolom nilai)
            $nilaiCol = $this->firstExistingColumn($tabelSurvei, ['nilai_total', 'nilai', 'skor', 'nilai_skm', 'ikm']);

            if ($fkInstansi && $pkInstansi && $namaInstansi) {
                // kalau ada kolom nilai di tabel survei → pakai AVG(nilai)
                if ($nilaiCol) {
                    $topInstansi = DB::table($tabelSurvei)
                        ->join($tabelInstansi, "{$tabelInstansi}.{$pkInstansi}", '=', "{$tabelSurvei}.{$fkInstansi}")
                        ->selectRaw("{$tabelInstansi}.{$namaInstansi} as nama_instansi, AVG({$tabelSurvei}.{$nilaiCol}) as rata_nilai")
                        ->groupBy("{$tabelInstansi}.{$namaInstansi}")
                        ->orderByDesc('rata_nilai')
                        ->limit(5)
                        ->get()
                        ->map(function ($row) {
                            $row->rata_nilai = round((float) $row->rata_nilai, 2);
                            return $row;
                        });
                } else {
                    // kalau tidak ada kolom nilai, fallback: hanya hitung total survei per instansi
                    $topInstansi = DB::table($tabelSurvei)
                        ->join($tabelInstansi, "{$tabelInstansi}.{$pkInstansi}", '=', "{$tabelSurvei}.{$fkInstansi}")
                        ->selectRaw("{$tabelInstansi}.{$namaInstansi} as nama_instansi, COUNT(*) as rata_nilai")
                        ->groupBy("{$tabelInstansi}.{$namaInstansi}")
                        ->orderByDesc('rata_nilai')
                        ->limit(5)
                        ->get()
                        ->map(function ($row) {
                            $row->rata_nilai = round((float) $row->rata_nilai, 2);
                            return $row;
                        });
                }
            }
        }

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
                'grafik' => $grafik,          // [{label, total}]
                'top_instansi' => $topInstansi,
            ],
        ]);
    }

    private function safeCount(string $table): int
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }
        return (int) DB::table($table)->count();
    }

    private function firstExistingColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return null;
    }
}
