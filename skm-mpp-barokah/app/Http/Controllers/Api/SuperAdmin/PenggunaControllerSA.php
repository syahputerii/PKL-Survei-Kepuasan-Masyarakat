<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaControllerSA extends Controller
{
    // GET /api/super-admin/pengguna?q=&per_page=
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = $perPage > 0 && $perPage <= 100 ? $perPage : 10;

        $base = DB::table('users')
            ->select('id', 'name', 'email', 'created_at');

        if ($q !== '') {
            $base->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $data = $base->orderByDesc('id')->paginate($perPage);

        return response()->json([
            'message' => 'OK',
            'data' => $data,
            'note' => 'Tabel users belum punya kolom role/instansi_id/is_active, jadi filter role/instansi/status tidak diterapkan.',
        ]);
    }

    // GET /api/super-admin/pengguna/{id}
    public function show($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }
        return response()->json(['message' => 'OK', 'data' => $user]);
    }

    // POST /api/super-admin/pengguna
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $password = $validated['password'] ?? 'admin123';

        $id = DB::table('users')->insertGetId([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat',
            'data' => [
                'id' => $id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'default_password' => $validated['password'] ? null : 'admin123',
            ],
        ], 201);
    }

    // PUT /api/super-admin/pengguna/{id}
    public function update(Request $request, $id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) return response()->json(['message' => 'User tidak ditemukan'], 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'updated_at' => now(),
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        DB::table('users')->where('id', $id)->update($payload);

        return response()->json(['message' => 'User berhasil diupdate']);
    }

    // DELETE /api/super-admin/pengguna/{id}
    public function destroy($id)
    {
        $deleted = DB::table('users')->where('id', $id)->delete();
        if (!$deleted) return response()->json(['message' => 'User tidak ditemukan'], 404);

        return response()->json(['message' => 'User berhasil dihapus']);
    }

    // PATCH /api/super-admin/pengguna/{id}/toggle-status
    public function toggleStatus($id)
    {
        // Belum bisa karena kolom is_active tidak ada
        return response()->json([
            'message' => 'Fitur aktif/nonaktif belum tersedia karena tabel users tidak punya kolom is_active. Gunakan Opsi B (migration).',
        ], 422);
    }

    // POST /api/super-admin/pengguna/{id}/reset-password
    public function resetPassword($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) return response()->json(['message' => 'User tidak ditemukan'], 404);

        $newPass = 'admin123';
        DB::table('users')->where('id', $id)->update([
            'password' => Hash::make($newPass),
            'updated_at_attach' => now(), // abaikan jika kolom tidak ada
        ]);

        return response()->json([
            'message' => 'Password berhasil direset',
            'data' => ['new_password' => $newPass],
        ]);
    }
}