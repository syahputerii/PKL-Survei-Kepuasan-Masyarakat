<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PenggunaControllerSA extends Controller
{
    /**
     * GET /api/super-admin/pengguna?q=&per_page=
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        $hasInstansiId = Schema::hasColumn('users', 'instansi_id');
        $hasIsActive   = Schema::hasColumn('users', 'is_active');

        // Base query users
        $base = DB::table('users')->select('users.id', 'users.name', 'users.email', 'users.created_at');

        if ($hasInstansiId) {
            $base->addSelect('users.instansi_id');

            // join agar bisa kirim nama instansi juga (biar frontend gampang)
            $tableInstansi = $this->instansiTable();
            if (Schema::hasTable($tableInstansi)) {
                $colNama = $this->instansiNameColumn();
                $base->leftJoin($tableInstansi, 'users.instansi_id', '=', $tableInstansi . '.id_instansi')
                     ->addSelect($tableInstansi . '.' . $colNama . ' as nama_instansi');
            }
        }

        if ($hasIsActive) {
            $base->addSelect('users.is_active');
        }

        // Search
        if ($q !== '') {
            $base->where(function ($w) use ($q, $hasInstansiId) {
                $w->where('users.name', 'like', "%{$q}%")
                  ->orWhere('users.email', 'like', "%{$q}%");

                // kalau sudah join instansi, bisa cari via nama instansi
                if ($hasInstansiId && Schema::hasTable($this->instansiTable())) {
                    $w->orWhere($this->instansiTable() . '.' . $this->instansiNameColumn(), 'like', "%{$q}%");
                }
            });
        }

       $data = $base->orderBy('users.id', 'asc')->paginate($perPage);

        return response()->json([
            'message' => 'OK',
            'data' => $data,
            'meta' => [
                'has_instansi_id' => $hasInstansiId,
                'has_is_active'   => $hasIsActive,
            ],
        ]);
    }

    /**
     * GET /api/super-admin/pengguna/{id}
     */
    public function show($id)
    {
        $hasInstansiId = Schema::hasColumn('users', 'instansi_id');
        $hasIsActive   = Schema::hasColumn('users', 'is_active');

        $q = DB::table('users')
            ->where('users.id', $id)
            ->select('users.id', 'users.name', 'users.email', 'users.created_at');

        if ($hasInstansiId) {
            $q->addSelect('users.instansi_id');

            $tableInstansi = $this->instansiTable();
            if (Schema::hasTable($tableInstansi)) {
                $colNama = $this->instansiNameColumn();
                $q->leftJoin($tableInstansi, 'users.instansi_id', '=', $tableInstansi . '.id_instansi')
                  ->addSelect($tableInstansi . '.' . $colNama . ' as nama_instansi');
            }
        }

        if ($hasIsActive) {
            $q->addSelect('users.is_active');
        }

        $user = $q->first();

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'OK', 'data' => $user]);
    }

    /**
     * (OPSIONAL) GET /api/super-admin/pengguna/instansi-list?q=
     * Dipakai untuk dropdown instansi jika ingin endpoint khusus.
     */
    public function instansiList(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $table = $this->instansiTable();
        $col   = $this->instansiNameColumn();

        if (!Schema::hasTable($table)) {
            return response()->json([
                'message' => 'Tabel instansi belum ditemukan',
                'data' => [],
            ], 200);
        }

        $rows = DB::table($table)
            ->select('id_instansi as id', $col . ' as nama')
            ->when($q !== '', fn($qq) => $qq->where($col, 'like', "%{$q}%"))
            ->orderBy($col)
            ->get();

        return response()->json([
            'message' => 'OK',
            'data' => $rows,
        ]);
    }

    /**
     * POST /api/super-admin/pengguna
     */
    public function store(Request $request)
    {
        $hasInstansiId = Schema::hasColumn('users', 'instansi_id');
        $hasIsActive   = Schema::hasColumn('users', 'is_active');

        $rules = [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
        ];

        // ✅ karena kolom instansi_id sudah ada, kita wajibkan dipilih
        if ($hasInstansiId) {
            $rules['instansi_id'] = ['required', 'integer', 'exists:' . $this->instansiTable() . ',id_instansi'];
        }

        if ($hasIsActive) {
            $rules['is_active'] = ['nullable', 'boolean'];
        }

        $validated = $request->validate($rules);

        $password = $validated['password'] ?? 'admin123';

        $payload = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($password),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($hasInstansiId) {
            $payload['instansi_id'] = (int) $validated['instansi_id'];
        }

        if ($hasIsActive && array_key_exists('is_active', $validated)) {
            $payload['is_active'] = (bool) $validated['is_active'];
        }

        $id = DB::table('users')->insertGetId($payload);

        return response()->json([
            'message' => 'User berhasil dibuat',
            'data' => [
                'id' => $id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'default_password' => ($validated['password'] ?? null) ? null : 'admin123',
                'instansi_id_saved' => $hasInstansiId ? (int) $validated['instansi_id'] : null,
                'is_active_saved'   => $hasIsActive ? ($validated['is_active'] ?? null) : null,
            ],
            'meta' => [
                'has_instansi_id' => $hasInstansiId,
                'has_is_active'   => $hasIsActive,
            ],
        ], 201);
    }

    /**
     * PUT /api/super-admin/pengguna/{id}
     */
    public function update(Request $request, $id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) return response()->json(['message' => 'User tidak ditemukan'], 404);

        $hasInstansiId = Schema::hasColumn('users', 'instansi_id');
        $hasIsActive   = Schema::hasColumn('users', 'is_active');

        $rules = [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'password' => ['nullable', 'string', 'min:6'],
        ];

        if ($hasInstansiId) {
            $rules['instansi_id'] = ['nullable', 'integer', 'exists:' . $this->instansiTable() . ',id_instansi'];
        }

        if ($hasIsActive) {
            $rules['is_active'] = ['nullable', 'boolean'];
        }

        $validated = $request->validate($rules);

        $payload = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'updated_at' => now(),
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        if ($hasInstansiId && array_key_exists('instansi_id', $validated)) {
            $payload['instansi_id'] = $validated['instansi_id'] !== null ? (int) $validated['instansi_id'] : null;
        }

        if ($hasIsActive && array_key_exists('is_active', $validated)) {
            $payload['is_active'] = (bool) $validated['is_active'];
        }

        DB::table('users')->where('id', $id)->update($payload);

        return response()->json(['message' => 'User berhasil diupdate']);
    }

    /**
     * DELETE /api/super-admin/pengguna/{id}
     */
    public function destroy($id)
    {
        $deleted = DB::table('users')->where('id', $id)->delete();
        if (!$deleted) return response()->json(['message' => 'User tidak ditemukan'], 404);

        return response()->json(['message' => 'User berhasil dihapus']);
    }

    /**
     * PATCH /api/super-admin/pengguna/{id}/toggle-status
     */
    public function toggleStatus($id)
    {
        if (!Schema::hasColumn('users', 'is_active')) {
            return response()->json([
                'message' => 'Fitur aktif/nonaktif belum tersedia karena tabel users tidak punya kolom is_active.',
            ], 422);
        }

        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) return response()->json(['message' => 'User tidak ditemukan'], 404);

        $new = !$user->is_active;

        DB::table('users')->where('id', $id)->update([
            'is_active' => $new,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Status berhasil diubah', 'data' => ['is_active' => $new]]);
    }

    /**
     * POST /api/super-admin/pengguna/{id}/reset-password
     */
    public function resetPassword($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) return response()->json(['message' => 'User tidak ditemukan'], 404);

        $newPass = 'admin123';

        DB::table('users')->where('id', $id)->update([
            'password' => Hash::make($newPass),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Password berhasil direset',
            'data' => ['new_password' => $newPass],
        ]);
    }

    /**
     * ===== Helper untuk tabel instansi (menyesuaikan DB kamu) =====
     */
    private function instansiTable(): string
    {
        // di DB kamu tabelnya: instansi
        return Schema::hasTable('instansi') ? 'instansi' : 'instansis';
    }

    private function instansiNameColumn(): string
    {
        $table = $this->instansiTable();
        if (Schema::hasColumn($table, 'nama_instansi')) return 'nama_instansi';
        return 'nama';
    }
}