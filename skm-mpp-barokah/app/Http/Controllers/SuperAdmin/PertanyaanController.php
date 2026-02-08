<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PertanyaanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(100, $perPage));
        $search  = trim((string) $request->query('search', ''));

        $q = DB::table('pertanyaan as p')
            ->leftJoin('kategori_pertanyaan as k', 'k.id_kategori', '=', 'p.id_kategori')
            ->select([
                'p.id_pertanyaan',
                'p.teks_pertanyaan',
                'p.jenis_jawaban',
                'p.id_kategori',
                'p.urutan',
                'p.created_at',
                'p.updated_at',
                'k.nama_kategori',
            ]);

        if ($search !== '') {
            $q->where(function ($sub) use ($search) {
                $sub->where('p.teks_pertanyaan', 'like', "%{$search}%")
                    ->orWhere('k.nama_kategori', 'like', "%{$search}%")
                    ->orWhere('p.jenis_jawaban', 'like', "%{$search}%");
            });
        }

        $q->orderBy('p.urutan', 'asc')
          ->orderBy('p.id_pertanyaan', 'asc');

        $paginator = $q->paginate($perPage)->appends($request->query());

        $lastUpdated = DB::table('pertanyaan')->max('updated_at');

        $pertanyaans = collect($paginator->items())->map(function ($row) {
            return (object) [
                'id' => $row->id_pertanyaan,
                'text' => $row->teks_pertanyaan,
                'category' => $row->nama_kategori ?? '—',
                'answer_type' => $row->jenis_jawaban,
                'answer_type_label' => $this->labelJenisJawaban($row->jenis_jawaban),
                'is_public' => true,
                'urutan' => $row->urutan,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];
        })->values();

        $meta = [
            'total' => $paginator->total(),
            'last_updated_at' => $lastUpdated,
            'per_page' => $paginator->perPage(),
            'current_page' => $paginator->currentPage(),
        ];

        $links = [
            'next' => $paginator->nextPageUrl(),
            'prev' => $paginator->previousPageUrl(),
        ];

        return view('super-admin.pertanyaan', compact(
            'pertanyaans',
            'meta',
            'links',
            'search',
            'perPage',
            'lastUpdated'
        ));
    }

    private function labelJenisJawaban(?string $v): string
    {
        return match ($v) {
            'skala_1_5' => 'Skala 1–5',
            'isian_singkat' => 'Isian singkat',
            'pilihan_ganda' => 'Pilihan ganda',
            default => $v ?: '—',
        };
    }
}