<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PertanyaanControllerSA extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(100, $perPage));
        $search = trim((string) $request->query('search', ''));

        $q = DB::table('pertanyaan as p')
            ->leftJoin('kategori_pertanyaan as k', 'k.id_kategori', '=', 'p.id_kategori')
            ->whereNull('p.deleted_at')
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

        $paginator = $q->paginate($perPage);

        $lastUpdated = DB::table('pertanyaan')
            ->whereNull('deleted_at')
            ->max('updated_at');

        $data = collect($paginator->items())->map(function ($row) {
            return [
                'id' => $row->id_pertanyaan,
                'text' => $row->teks_pertanyaan,
                'category' => $row->nama_kategori ?? '—',
                'answer_type' => $row->jenis_jawaban,
                'answer_type_label' => $this->labelJenisJawaban($row->jenis_jawaban),
                'is_public' => true,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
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

    public function show($id)
    {
        $row = DB::table('pertanyaan as p')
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
            ])
            ->where('p.id_pertanyaan', $id)
            ->whereNull('p.deleted_at')
            ->first();

        if (!$row) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $row->id_pertanyaan,
                'text' => $row->teks_pertanyaan,
                'category' => $row->nama_kategori ?? '—',
                'answer_type' => $row->jenis_jawaban,
                'answer_type_label' => $this->labelJenisJawaban($row->jenis_jawaban),
                'is_public' => true,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ],
        ]);
    }

    /**
     * POST /api/super-admin/pertanyaan
     * Body dari frontend:
     * {
     *   "teks_pertanyaan": "tes",
     *   "kategori": "tes",
     *   "jenis_jawaban": "skala_1_5"
     * }
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teks_pertanyaan' => ['required', 'string', 'max:250'],
            'kategori'        => ['required', 'string', 'max:100'],
            'jenis_jawaban'   => ['required', 'string', Rule::in(['skala_1_5', 'isian_singkat', 'pilihan_ganda'])],
        ]);

        $kategori = DB::table('kategori_pertanyaan')
            ->whereRaw('LOWER(nama_kategori) = ?', [strtolower($validated['kategori'])])
            ->first();

        if (!$kategori) {
            $idKategori = DB::table('kategori_pertanyaan')->insertGetId([
                'nama_kategori' => $validated['kategori'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $idKategori = $kategori->id_kategori;
        }

        $nextUrutan = (int) DB::table('pertanyaan')
            ->whereNull('deleted_at')
            ->max('urutan');

        $nextUrutan = $nextUrutan + 1;

        $idPertanyaan = DB::table('pertanyaan')->insertGetId([
            'teks_pertanyaan' => $validated['teks_pertanyaan'],
            'id_kategori'     => $idKategori,
            'jenis_jawaban'   => $validated['jenis_jawaban'],
            'urutan'          => $nextUrutan,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return response()->json([
            'message' => 'Pertanyaan berhasil dibuat.',
            'data' => [
                'id' => $idPertanyaan,
            ],
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'teks_pertanyaan' => ['required', 'string', 'max:250'],
            'kategori'        => ['required', 'string', 'max:100'],
            'jenis_jawaban'   => ['required', 'string', Rule::in(['skala_1_5', 'isian_singkat', 'pilihan_ganda'])],
        ]);

        $exists = DB::table('pertanyaan')
            ->where('id_pertanyaan', $id)
            ->whereNull('deleted_at')
            ->exists();

        if (!$exists) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $kategori = DB::table('kategori_pertanyaan')
            ->whereRaw('LOWER(nama_kategori) = ?', [strtolower($validated['kategori'])])
            ->first();

        if (!$kategori) {
            $idKategori = DB::table('kategori_pertanyaan')->insertGetId([
                'nama_kategori' => $validated['kategori'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $idKategori = $kategori->id_kategori;
        }

        DB::table('pertanyaan')
            ->where('id_pertanyaan', $id)
            ->whereNull('deleted_at')
            ->update([
                'teks_pertanyaan' => $validated['teks_pertanyaan'],
                'id_kategori'     => $idKategori,
                'jenis_jawaban'   => $validated['jenis_jawaban'],
                'updated_at'      => now(),
            ]);

        return response()->json(['message' => 'Pertanyaan berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $deleted = DB::table('pertanyaan')
            ->where('id_pertanyaan', $id)
            ->whereNull('deleted_at')
            ->update([
                'deleted_at' => now(),
                'deleted_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        if (!$deleted) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json([
            'message' => 'Pertanyaan berhasil dipindahkan ke Tempat Sampah.'
        ]);
    }

    // ✅ endpoint untuk simpan urutan drag-drop
    public function reorder(Request $request)
    {
        $items = $request->input('order', []);

        if (!is_array($items)) {
            return response()->json(['success' => false, 'message' => 'Format data tidak valid.'], 422);
        }

        DB::transaction(function () use ($items) {
            foreach ($items as $it) {
                if (!isset($it['id_pertanyaan'], $it['urutan'])) continue;

                DB::table('pertanyaan')
                    ->where('id_pertanyaan', $it['id_pertanyaan'])
                    ->whereNull('deleted_at')
                    ->update([
                        'urutan' => (int) $it['urutan'],
                        'updated_at' => now(),
                    ]);
            }
        });

        return response()->json(['success' => true]);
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