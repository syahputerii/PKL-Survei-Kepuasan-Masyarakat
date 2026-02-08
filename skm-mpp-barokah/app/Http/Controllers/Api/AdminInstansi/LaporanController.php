<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function validateDates(Request $request): void
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
    }

    private function applyDateFilter(Request $request, $query, string $column = 'created_at')
    {
        if ($request->filled('start_date')) {
            $query->whereDate($column, '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate($column, '<=', $request->end_date);
        }
        return $query;
    }

    public function summary(Request $request)
    {
        $this->validateDates($request);

        // TODO: pastikan users punya instansi_id
        $instansiId = (int) $request->user()->instansi_id;

        // TODO: ganti 'responden' dan 'nilai_ikm' sesuai tabel/kolom kamu
        $q = DB::table('responden')->where('instansi_id', $instansiId);
        $this->applyDateFilter($request, $q, 'created_at');

        $total = (clone $q)->count();
        $avgIkm = (clone $q)->avg('nilai_ikm') ?? 0;

        return response()->json([
            'total_respondents' => (int) $total,
            'avg_ikm' => round((float) $avgIkm, 2),
            'period' => ($request->start_date && $request->end_date)
                ? ($request->start_date . ' s/d ' . $request->end_date)
                : 'Semua periode',
        ]);
    }
}