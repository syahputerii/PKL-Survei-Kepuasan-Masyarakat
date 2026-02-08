<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuperDashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');

        $tabelSurvei    = 'survei';
        $tabelResponden = 'responden';
        $tabelInstansi  = 'instansi';
        $tabelJawaban   = 'jawaban';

        $totalSurvei    = $this->safeCount($tabelSurvei);
        $totalResponden = $this->safeCount($tabelResponden);
        $totalInstansi  = $this->safeCount($tabelInstansi);

        $skorIkm = 0.0;

        if (Schema::hasTable($tabelSurvei)) {
            $nilaiColSurvei = $this->firstExistingColumn($tabelSurvei, [
                'nilai_total', 'nilai', 'skor', 'nilai_skm', 'ikm'
            ]);

            if ($nilaiColSurvei) {
                $skorIkm = (float) (DB::table($tabelSurvei)->avg($nilaiColSurvei) ?? 0);
            }
        }

        if ($skorIkm == 0.0 && Schema::hasTable($tabelJawaban)) {
            $nilaiColJawaban = $this->firstExistingColumn($tabelJawaban, [
                'nilai', 'skor', 'jawaban', 'value'
            ]);

            if ($nilaiColJawaban) {
                $skorIkm = (float) (DB::table($tabelJawaban)->avg($nilaiColJawaban) ?? 0);
            }
        }

        $skorIkm = round($skorIkm, 2);

        $updatedAt = now()->translatedFormat('l, d F Y');

        if (Schema::hasTable($tabelSurvei)) {
            $createdAtCol = $this->firstExistingColumn($tabelSurvei, [
                'updated_at', 'created_at', 'tanggal', 'tgl', 'waktu', 'filled_at'
            ]);

            if ($createdAtCol) {
                $last = DB::table($tabelSurvei)->max($createdAtCol);
                if ($last) {
                    $updatedAt = \Carbon\Carbon::parse($last)->translatedFormat('l, d F Y');
                }
            }
        }

        return view('super-admin.dashboard', compact(
            'periode',
            'totalSurvei',
            'skorIkm',
            'totalResponden',
            'totalInstansi',
            'updatedAt'
        ));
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