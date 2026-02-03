<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PertanyaanControllerSA extends Controller
{
    /**
     * GET /api/super-admin/pertanyaan?search=...&per_page=10&page=1
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(100, $perPage));

        $search = trim((string) $request->query('search', ''));

        // ✅ SESUAIKAN NAMA TABEL & KOLOM DI SINI
        // Jika tabel kamu bernama 'pertanyaan' dengan kolom:
        // id, pertanyaan, kategori, jenis_jawaban, is_public, updated_at
        $q = DB::table('pertanyaan');

        if ($search !== '') {
            $q->where(function ($sub) use ($search) {
                $sub->where('pertanyaan', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('jenis_jawaban', 'like', "%{$search}%");
            });
        }

        $q->orderByDesc('updated_at');

        $paginator = $q->paginate($perPage);

        $lastUpdated = DB::table('pertanyaan')->max('updated_at');

        $data = collect($paginator->items())->map(function ($row) {
            return [
                'id' => $row->id,
                'text' => $row->pertanyaan,
                'category' => $row->kategori,
                'answer_type' => $row->jenis_jawaban,
                'answer_type_label' => $this->labelJenisJawaban($row->jenis_jawaban),
                'is_public' => (bool) ($row->is_public ?? true),
                'updated_at' => $row->updated_at,
                'created_at' => $row->created_at ?? null,
            ];
        })->values();

        return response()->json([
            'meta' => [
                'total' => $paginator->total(),
                'last_updated_at' => $lastUpdated,
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
            ],
            'data' => $data,
            'links' => [
                'next' => $paginator->nextPageUrl(),
                'prev' => $paginator->previousPageUrl(),
            ],
        ]);
    }

    /**
     * GET /api/super-admin/pertanyaan/{id}
     */
    public function show($id)
    {
        $row = DB::table('pertanyaan')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $row->id,
                'text' => $row->pertanyaan,
                'category' => $row->kategori,
                'answer_type' => $row->jenis_jawaban,
                'answer_type_label' => $this->labelJenisJawaban($row->jenis_jawaban),
                'is_public' => (bool) ($row->is_public ?? true),
                'updated_at' => $row->updated_at,
                'created_at' => $row->created_at ?? null,
            ],
        ]);
    }

    /**
     * POST /api/super-admin/pertanyaan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:250'],
            'category' => ['required', 'string', 'max:100'],
            'answer_type' => ['required', 'string', Rule::in(['skala_1_5', 'isian_singkat', 'pilihan_ganda'])],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $id = DB::table('pertanyaan')->insertGetId([
            'pertanyaan' => $validated['text'],
            'kategori' => $validated['category'],
            'jenis_jawaban' => $validated['answer_type'],
            'is_public' => $validated['is_public'] ?? true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Pertanyaan berhasil dibuat.',
            'data' => [
                'id' => $id,
            ],
        ], 201);
    }

    /**
     * PUT /api/super-admin/pertanyaan/{id}
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:250'],
            'category' => ['required', 'string', 'max:100'],
            'answer_type' => ['required', 'string', Rule::in(['skala_1_5', 'isian_singkat', 'pilihan_ganda'])],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $exists = DB::table('pertanyaan')->where('id', $id)->exists();
        if (!$exists) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        DB::table('pertanyaan')->where('id', $id)->update([
            'pertanyaan' => $validated['text'],
            'kategori' => $validated['category'],
            'jenis_jawaban' => $validated['answer_type'],
            'is_public' => $validated['is_public'] ?? true,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Pertanyaan berhasil diperbarui.']);
    }

    /**
     * DELETE /api/super-admin/pertanyaan/{id}
     */
    public function destroy($id)
    {
        $deleted = DB::table('pertanyaan')->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json(['message' => 'Pertanyaan berhasil dihapus.']);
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