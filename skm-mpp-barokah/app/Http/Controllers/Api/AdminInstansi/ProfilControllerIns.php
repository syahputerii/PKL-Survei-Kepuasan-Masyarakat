<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ProfilControllerIns extends Controller
{
    /**
     * GET /api/admin-instansi/profil
     * Ambil profil admin instansi (readonly) + nama_instansi (hasil join tabel instansi)
     *
     * NOTE (update):
     * - Sekarang pakai guard auth:admin, bukan dummy session.
     * - Data login diambil dari auth('admin')->user().
     */
    public function show(Request $request)
    {
        $admin = auth('admin')->user();

        if (!$admin) {
            return response()->json([
                'message' => 'Tidak ada sesi admin instansi.',
            ], 401);
        }

        // pastikan tabel yang dipakai memang "admin"
        if (!Schema::hasTable('admin')) {
            return response()->json([
                'message' => 'Tabel admin tidak ditemukan.',
            ], 500);
        }

        // tabel instansi dan kolom nama instansi bisa beda-beda, kita amanin
        $instansiTable = Schema::hasTable('instansi') ? 'instansi' : (Schema::hasTable('instansis') ? 'instansis' : null);
        $instansiNameCol = null;

        if ($instansiTable) {
            if (Schema::hasColumn($instansiTable, 'nama_instansi')) $instansiNameCol = 'nama_instansi';
            elseif (Schema::hasColumn($instansiTable, 'nama')) $instansiNameCol = 'nama';
        }

        $q = DB::table('admin')
            ->where('admin.id_pengguna', $admin->id_pengguna)
            ->select([
                'admin.id_pengguna',
                'admin.nama_lengkap',
                'admin.username',
                'admin.email',
                'admin.role',
                'admin.status',
                'admin.id_instansi',
                'admin.created_at',
                'admin.updated_at',
            ]);

        // ✅ kirim email_verified_at kalau ada kolomnya
        if (Schema::hasColumn('admin', 'email_verified_at')) {
            $q->addSelect('admin.email_verified_at');
        } else {
            $q->addSelect(DB::raw('NULL as email_verified_at'));
        }

        // join instansi untuk nama_instansi
        if ($instansiTable && $instansiNameCol && Schema::hasColumn('admin', 'id_instansi')) {
            $q->leftJoin($instansiTable, 'admin.id_instansi', '=', $instansiTable . '.id_instansi')
              ->addSelect($instansiTable . '.' . $instansiNameCol . ' as nama_instansi');
        } else {
            // fallback agar frontend tetap aman
            $q->addSelect(DB::raw('NULL as nama_instansi'));
        }

        $row = $q->first();

        if (!$row) {
            return response()->json([
                'message' => 'Admin instansi tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'OK',
            'data' => $row,
        ]);
    }

    /**
     * POST /api/admin-instansi/profil/password
     * Update password admin instansi (wajib password lama)
     *
     * Request:
     * - old_password
     * - new_password
     * - new_password_confirmation
     * - email (opsional) => hanya boleh diubah kalau email_verified_at masih null
     */
    public function updatePassword(Request $request)
    {
        $adminAuth = auth('admin')->user();

        if (!$adminAuth) {
            return response()->json([
                'message' => 'Tidak ada sesi admin instansi.',
            ], 401);
        }

        $request->validate([
            'old_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'], // butuh new_password_confirmation
            'email'        => ['nullable', 'email', 'max:255'],
        ]);

        $admin = DB::table('admin')->where('id_pengguna', $adminAuth->id_pengguna)->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Admin instansi tidak ditemukan.',
            ], 404);
        }

        // kolom password di tabel admin kamu bernama "kata_sandi"
        if (!Schema::hasColumn('admin', 'kata_sandi')) {
            return response()->json([
                'message' => 'Kolom kata_sandi tidak ditemukan pada tabel admin.',
            ], 500);
        }

        // verifikasi password lama
        if (!Hash::check($request->old_password, $admin->kata_sandi)) {
            return response()->json([
                'message' => 'Password lama salah.',
            ], 422);
        }

        $payload = [
            'kata_sandi' => Hash::make($request->new_password),
            'updated_at' => now(),
        ];

        // ✅ jika belum verified, boleh ubah email (opsional)
        $hasEmailVerifiedAt = Schema::hasColumn('admin', 'email_verified_at');
        $isVerified = $hasEmailVerifiedAt ? !empty($admin->email_verified_at) : false;

        if (!$isVerified && !empty($request->email)) {
            // cek unik email
            $exists = DB::table('admin')
                ->where('email', $request->email)
                ->where('id_pengguna', '!=', $adminAuth->id_pengguna)
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Email sudah digunakan.',
                ], 422);
            }

            $payload['email'] = $request->email;
        }

        DB::table('admin')
            ->where('id_pengguna', $adminAuth->id_pengguna)
            ->update($payload);

        return response()->json([
            'message' => 'Password berhasil diperbarui.',
        ]);
    }

    /**
     * Ambil id admin instansi dari session dummy login.
     * (DIPERTAHANKAN agar tidak menghapus fungsi lama, tapi tidak dipakai lagi.)
     */
    private function getAdminIdFromSession(Request $request): ?int
    {
        $s1 = $request->session()->get('dummy_admin_instansi');
        if (is_array($s1) && isset($s1['id_pengguna'])) {
            return (int) $s1['id_pengguna'];
        }
        if (is_object($s1) && isset($s1->id_pengguna)) {
            return (int) $s1->id_pengguna;
        }

        $s2 = $request->session()->get('dummy_user');
        if (is_array($s2) && isset($s2['id_pengguna'])) {
            return (int) $s2['id_pengguna'];
        }
        if (is_object($s2) && isset($s2->id_pengguna)) {
            return (int) $s2->id_pengguna;
        }

        $s3 = $request->session()->get('admin_instansi_id');
        if (!empty($s3)) {
            return (int) $s3;
        }

        return null;
    }
}