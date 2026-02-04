<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PertanyaanController extends Controller
{
    private string $table = 'pertanyaan_kuesioner'; // <-- ganti jika beda

    /**
     * GET /api/super-admin/pertanyaan
     * Query:
     * - q=keyword
     * - kategori=Pelayanan
     * - jenis=skala_1_5|teks|ya_tidak (sesuaikan)
     * - publik=1|0
     * - sort=urutan|updated_at (default urutan)
     * - order=asc|desc (default asc)
     * - per_page=10 (default 10)
     */
    public function index(Request $request)
    {
        $q        = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $jenis    = $request->query('jenis');
        $publik   = $request->query('publik'); // "1" / "0" / null

        $sort  = $request->query('sort', 'urutan');
        $order = strtolower((string) $request->query('order', 'asc')) === 'desc' ? 'desc' : 'asc';

        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        // whitelist kolom sort
        $allowedSort = ['urutan', 'updated_at', 'id'];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'urutan';
        }

        $query = DB::table($this->table)
            ->select([
                'id',
                'urutan',
                'pertanyaan',
                'kategori',
                'jenis_jawaban',
                'is_public',
                'updated_at',
            ]);

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('pertanyaan', 'like', "%{$q}%")
                  ->orWhere('kategori', 'like', "%{$q}%")
                  ->orWhere('jenis_jawaban', 'like', "%{$q}%");
            });
        }

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        if (!empty($jenis)) {
            $query->where('jenis_jawaban', $jenis);
        }

        if ($publik === '1' || $publik === '0') {
            $query->where('is_public', (int) $publik);
        }

        $query->orderBy($sort, $order)->orderBy('id', 'asc');

        $data = $query->paginate($perPage);

        $lastUpdated = DB::table($this->table)->max('updated_at');

        return response()->json([
            'meta' => [
                'total' => $data->total(),
                'last_updated' => $lastUpdated,
            ],
            'data' => $data,
        ]);
    }

    /**
     * POST /api/super-admin/pertanyaan
     * Body:
     * - pertanyaan (string)
     * - kategori (string)
     * - jenis_jawaban (string)
     * - is_public (bool, optional)
     * - urutan (int, optional)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan'    => ['required', 'string', 'max:500'],
            'kategori'      => ['required', 'string', 'max:100'],
            'jenis_jawaban' => ['required', 'string', 'max:50'],
            'is_public'     => ['nullable', 'boolean'],
            'urutan'        => ['nullable', 'integer', 'min:1'],
        ]);

        $maxUrutan = (int) (DB::table($this->table)->max('urutan') ?? 0);
        $urutan = isset($validated['urutan']) ? (int)$validated['urutan'] : ($maxUrutan + 1);

        $id = DB::table($this->table)->insertGetId([
            'urutan'       => $urutan,
            'pertanyaan'   => $validated['pertanyaan'],
            'kategori'     => $validated['kategori'],
            'jenis_jawaban'=> $validated['jenis_jawaban'],
            'is_public'    => (int) ($validated['is_public'] ?? 1),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'message' => 'Pertanyaan berhasil ditambahkan.',
            'id' => $id,
        ], 201);
    }

    /**
     * PUT /api/super-admin/pertanyaan/{id}
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pertanyaan'    => ['required', 'string', 'max:500'],
            'kategori'      => ['required', 'string', 'max:100'],
            'jenis_jawaban' => ['required', 'string', 'max:50'],
            'is_public'     => ['nullable', 'boolean'],
            'urutan'        => ['nullable', 'integer', 'min:1'],
        ]);

        $exists = DB::table($this->table)->where('id', $id)->exists();
        if (!$exists) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        DB::table($this->table)->where('id', $id)->update([
            'urutan'        => $validated['urutan'] ?? DB::raw('urutan'),
            'pertanyaan'    => $validated['pertanyaan'],
            'kategori'      => $validated['kategori'],
            'jenis_jawaban' => $validated['jenis_jawaban'],
            'is_public'     => (int) ($validated['is_public'] ?? 1),
            'updated_at'    => now(),
        ]);

        return response()->json(['message' => 'Pertanyaan berhasil diperbarui.']);
    }

    /**
     * DELETE /api/super-admin/pertanyaan/{id}
     */
    public function destroy($id)
    {
        $deleted = DB::table($this->table)->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json(['message' => 'Pertanyaan berhasil dihapus.']);
    }

    /**
     * PATCH /api/super-admin/pertanyaan/{id}/toggle-public
     */
    public function togglePublic($id)
    {
        $row = DB::table($this->table)->select('id', 'is_public')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $newValue = $row->is_public ? 0 : 1;

        DB::table($this->table)->where('id', $id)->update([
            'is_public'  => $newValue,
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Status publik berhasil diubah.',
            'is_public' => $newValue,
        ]);
    }

    /**
     * POST /api/super-admin/pertanyaan/reorder
     * Body:
     * { "items": [ {"id": 5, "urutan": 1}, {"id": 2, "urutan": 2} ] }
     */
    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.urutan' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['items'] as $item) {
                DB::table($this->table)->where('id', $item['id'])->update([
                    'urutan' => $item['urutan'],
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json(['message' => 'Urutan pertanyaan berhasil diperbarui.']);
    }
}
   