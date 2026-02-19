<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

// ✅ Tambahan: model Admin untuk kirim email verifikasi
use App\Models\Admin;

class PenggunaControllerSA extends Controller
{
    /**
     * Konfigurasi tabel & kolom untuk "admin instansi"
     * Tabel utama: admin
     */
    private string $tableAdmin = 'admin';
    private string $pkAdmin    = 'id_pengguna';

    /**
     * Helper: cek row adalah super_admin
     */
    private function isSuperAdminRow($row): bool
    {
        return isset($row->role) && strtolower((string) $row->role) === 'super_admin';
    }

    /**
     * GET /api/super-admin/pengguna?q=&per_page=
     * Sumber data: tabel admin
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        $hasTableAdmin = Schema::hasTable($this->tableAdmin);
        if (!$hasTableAdmin) {
            return response()->json([
                'message' => 'Tabel admin tidak ditemukan.',
                'data' => null,
            ], 500);
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');
        $hasRole       = Schema::hasColumn($this->tableAdmin, 'role');

        $base = DB::table($this->tableAdmin)->select([
            "{$this->tableAdmin}.{$this->pkAdmin} as id",
            "{$this->tableAdmin}.nama_lengkap",
            "{$this->tableAdmin}.username",
            "{$this->tableAdmin}.email",
            "{$this->tableAdmin}.created_at",
        ]);

        // ✅ tambahkan role untuk frontend (deteksi super_admin)
        if ($hasRole) {
            $base->addSelect("{$this->tableAdmin}.role");
        } else {
            $base->addSelect(DB::raw("NULL as role"));
        }

        if ($hasIdInstansi) {
            $base->addSelect("{$this->tableAdmin}.id_instansi");

            $tableInstansi = $this->instansiTable();
            if (Schema::hasTable($tableInstansi)) {
                $colNama = $this->instansiNameColumn();
                $base->leftJoin($tableInstansi, "{$this->tableAdmin}.id_instansi", '=', "{$tableInstansi}.id_instansi")
                     ->addSelect("{$tableInstansi}.{$colNama} as nama_instansi");
            } else {
                $base->addSelect(DB::raw("NULL as nama_instansi"));
            }
        } else {
            $base->addSelect(DB::raw("NULL as nama_instansi"));
        }

        if ($hasStatus) {
            $base->addSelect("{$this->tableAdmin}.status");
        } else {
            // fallback biar frontend aman
            $base->addSelect(DB::raw("'aktif' as status"));
        }

        if ($q !== '') {
            $tableInstansi = $this->instansiTable();
            $colNama = $this->instansiNameColumn();

            $base->where(function ($w) use ($q, $hasIdInstansi, $tableInstansi, $colNama) {
                $w->where("{$this->tableAdmin}.nama_lengkap", 'like', "%{$q}%")
                  ->orWhere("{$this->tableAdmin}.username", 'like', "%{$q}%")
                  ->orWhere("{$this->tableAdmin}.email", 'like', "%{$q}%");

                if ($hasIdInstansi && Schema::hasTable($tableInstansi)) {
                    $w->orWhere("{$tableInstansi}.{$colNama}", 'like', "%{$q}%");
                }
            });
        }

        // Urutan: yang lebih dulu dibuat tetap di atas (ASC)
        $data = $base->orderBy("{$this->tableAdmin}.{$this->pkAdmin}", 'asc')->paginate($perPage);

        return response()->json([
            'message' => 'OK',
            'data' => $data,
            'meta' => [
                'table' => $this->tableAdmin,
                'pk' => $this->pkAdmin,
                'has_id_instansi' => $hasIdInstansi,
                'has_status' => $hasStatus,
                'has_role' => $hasRole,
            ],
        ]);
    }

    /**
     * GET /api/super-admin/pengguna/{id}
     * Sumber data: tabel admin
     */
    public function show($id)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');
        $hasRole       = Schema::hasColumn($this->tableAdmin, 'role');

        $q = DB::table($this->tableAdmin)
            ->where("{$this->tableAdmin}.{$this->pkAdmin}", $id)
            ->select([
                "{$this->tableAdmin}.{$this->pkAdmin} as id",
                "{$this->tableAdmin}.nama_lengkap",
                "{$this->tableAdmin}.username",
                "{$this->tableAdmin}.email",
                "{$this->tableAdmin}.created_at",
                "{$this->tableAdmin}.updated_at",
            ]);

        // ✅ tambahkan role untuk frontend (deteksi super_admin)
        if ($hasRole) {
            $q->addSelect("{$this->tableAdmin}.role");
        } else {
            $q->addSelect(DB::raw("NULL as role"));
        }

        if ($hasIdInstansi) {
            $q->addSelect("{$this->tableAdmin}.id_instansi");

            $tableInstansi = $this->instansiTable();
            if (Schema::hasTable($tableInstansi)) {
                $colNama = $this->instansiNameColumn();
                $q->leftJoin($tableInstansi, "{$this->tableAdmin}.id_instansi", '=', "{$tableInstansi}.id_instansi")
                  ->addSelect("{$tableInstansi}.{$colNama} as nama_instansi");
            } else {
                $q->addSelect(DB::raw("NULL as nama_instansi"));
            }
        } else {
            $q->addSelect(DB::raw("NULL as nama_instansi"));
        }

        if ($hasStatus) {
            $q->addSelect("{$this->tableAdmin}.status");
        } else {
            $q->addSelect(DB::raw("'aktif' as status"));
        }

        $admin = $q->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'OK', 'data' => $admin]);
    }

    /**
     * (OPSIONAL) GET /api/super-admin/pengguna/instansi-list?q=
     * Dropdown instansi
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
            ->when($q !== '', fn ($qq) => $qq->where($col, 'like', "%{$q}%"))
            ->orderBy($col)
            ->get();

        return response()->json([
            'message' => 'OK',
            'data' => $rows,
        ]);
    }

    /**
     * POST /api/super-admin/pengguna
     * Insert ke tabel admin
     *
     * Field yang diterima:
     * - nama_lengkap (required)
     * - username (required, unique)
     * - email (required, unique)
     * - kata_sandi (nullable) => default admin123
     * - id_instansi (required)
     * - status (nullable) => default aktif
     * - role (nullable) => default admin_instansi
     */
    public function store(Request $request)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');
        $hasRole       = Schema::hasColumn($this->tableAdmin, 'role');

        // ✅ tambahan: cek kolom email_verified_at jika sudah kamu tambahkan di DB
        $hasEmailVerifiedAt = Schema::hasColumn($this->tableAdmin, 'email_verified_at');

        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username'     => ['required', 'string', 'max:255', 'unique:' . $this->tableAdmin . ',username'],
            'email'        => ['required', 'email', 'max:255', 'unique:' . $this->tableAdmin . ',email'],
            'kata_sandi'   => ['nullable', 'string', 'min:6'],
        ];

        if ($hasIdInstansi) {
            $rules['id_instansi'] = ['required', 'integer', 'exists:' . $this->instansiTable() . ',id_instansi'];
        }

        if ($hasStatus) {
            // status string: aktif/nonaktif
            $rules['status'] = ['nullable', 'string', Rule::in(['aktif', 'nonaktif'])];
        }

        if ($hasRole) {
            $rules['role'] = ['nullable', 'string', 'max:100'];
        }

        $validated = $request->validate($rules);

        $plainPass = $validated['kata_sandi'] ?? 'admin123';

        $payload = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'kata_sandi'   => Hash::make($plainPass),
            'created_at'   => now(),
            'updated_at'   => now(),
        ];

        if ($hasIdInstansi) {
            $payload['id_instansi'] = (int) $validated['id_instansi'];
        }

        if ($hasStatus) {
            $payload['status'] = $validated['status'] ?? 'aktif';
        }

        if ($hasRole) {
            $payload['role'] = $validated['role'] ?? 'admin_instansi';
        }

        // ✅ set email_verified_at = null ketika akun dibuat (agar dipaksa verifikasi)
        if ($hasEmailVerifiedAt) {
            $payload['email_verified_at'] = null;
        }

        $id = DB::table($this->tableAdmin)->insertGetId($payload);

        // ✅ KIRIM EMAIL VERIFIKASI (tanpa mengganggu proses pembuatan akun)
        // Syarat:
        // - Model App\Models\Admin sudah dibuat (implements MustVerifyEmail)
        // - Guard/provider admin sudah di-set di config/auth.php
        // - Mail config .env sudah benar
        if ($id) {
            try {
                $adminModel = Admin::find($id);
                if ($adminModel && method_exists($adminModel, 'sendEmailVerificationNotification')) {
                    $adminModel->sendEmailVerificationNotification();
                }
            } catch (\Throwable $e) {
                // opsional: bisa log error, tapi jangan gagalkan pembuatan akun
                // \Log::error('Gagal kirim email verifikasi admin: ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Admin berhasil dibuat',
            'data' => [
                'id' => $id,
                'nama_lengkap' => $payload['nama_lengkap'],
                'username' => $payload['username'],
                'email' => $payload['email'],
                'id_instansi' => $payload['id_instansi'] ?? null,
                'status' => $payload['status'] ?? 'aktif',
                'role' => $payload['role'] ?? null,
                'default_password' => ($validated['kata_sandi'] ?? null) ? null : 'admin123',
                'email_verified_at' => $hasEmailVerifiedAt ? null : null,
            ],
        ], 201);
    }

    /**
     * PUT /api/super-admin/pengguna/{id}
     * Update tabel admin
     */
    public function update(Request $request, $id)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        $admin = DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->first();
        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        // ✅ proteksi: super_admin tidak boleh diedit lewat fitur ini
        if ($this->isSuperAdminRow($admin)) {
            return response()->json([
                'message' => 'Super Admin tidak boleh diedit melalui fitur ini.',
            ], 403);
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');
        $hasRole       = Schema::hasColumn($this->tableAdmin, 'role');

        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username'     => ['required', 'string', 'max:255', Rule::unique($this->tableAdmin, 'username')->ignore($id, $this->pkAdmin)],
            'email'        => ['required', 'email', 'max:255', Rule::unique($this->tableAdmin, 'email')->ignore($id, $this->pkAdmin)],
            'kata_sandi'   => ['nullable', 'string', 'min:6'],
        ];

        if ($hasIdInstansi) {
            $rules['id_instansi'] = ['required', 'integer', 'exists:' . $this->instansiTable() . ',id_instansi'];
        }

        if ($hasStatus) {
            $rules['status'] = ['nullable', 'string', Rule::in(['aktif', 'nonaktif'])];
        }

        if ($hasRole) {
            $rules['role'] = ['nullable', 'string', 'max:100'];
        }

        $validated = $request->validate($rules);

        $payload = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'updated_at'   => now(),
        ];

        if (!empty($validated['kata_sandi'])) {
            $payload['kata_sandi'] = Hash::make($validated['kata_sandi']);
        }

        if ($hasIdInstansi) {
            $payload['id_instansi'] = (int) $validated['id_instansi'];
        }

        if ($hasStatus && array_key_exists('status', $validated)) {
            $payload['status'] = $validated['status'] ?? 'aktif';
        }

        if ($hasRole && array_key_exists('role', $validated)) {
            $payload['role'] = $validated['role'] ?? ($admin->role ?? 'admin_instansi');
        }

        DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->update($payload);

        return response()->json(['message' => 'Admin berhasil diupdate']);
    }

    /**
     * DELETE /api/super-admin/pengguna/{id}
     * Hapus dari tabel admin
     */
    public function destroy($id)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        // ✅ ambil dulu untuk proteksi super_admin
        $admin = DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->first();
        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        // ✅ proteksi: super_admin tidak boleh dihapus
        if ($this->isSuperAdminRow($admin)) {
            return response()->json(['message' => 'Super Admin tidak boleh dihapus.'], 403);
        }

        $deleted = DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->delete();
        if (!$deleted) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Admin berhasil dihapus']);
    }

    /**
     * PATCH /api/super-admin/pengguna/{id}/toggle-status
     * Toggle status: aktif <-> nonaktif (tabel admin)
     */
    public function toggleStatus($id)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        if (!Schema::hasColumn($this->tableAdmin, 'status')) {
            return response()->json([
                'message' => 'Fitur aktif/nonaktif belum tersedia karena tabel admin tidak punya kolom status.',
            ], 422);
        }

        $admin = DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->first();
        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        // ✅ proteksi: super_admin tidak boleh toggle status
        if ($this->isSuperAdminRow($admin)) {
            return response()->json([
                'message' => 'Super Admin tidak boleh di-nonaktifkan/diaktifkan melalui fitur ini.',
            ], 403);
        }

        $current = strtolower((string) ($admin->status ?? 'aktif'));
        $new = ($current === 'aktif') ? 'nonaktif' : 'aktif';

        DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->update([
            'status' => $new,
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Status berhasil diubah',
            'data' => ['status' => $new],
        ]);
    }

    /**
     * POST /api/super-admin/pengguna/{id}/reset-password
     * Reset kata_sandi menjadi admin123 (tabel admin)
     *
     * (Tetap dipertahankan agar fungsi lama tidak hilang)
     */
    public function resetPassword($id)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        if (!Schema::hasColumn($this->tableAdmin, 'kata_sandi')) {
            return response()->json([
                'message' => 'Kolom kata_sandi tidak ditemukan pada tabel admin.',
            ], 422);
        }

        $admin = DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->first();
        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        $newPass = 'admin123';

        DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->update([
            'kata_sandi' => Hash::make($newPass),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Password berhasil direset',
            'data' => ['new_password' => $newPass],
        ]);
    }

    /**
     * POST /api/super-admin/pengguna/{id}/send-reset-link
     * Kirim email link reset password (Laravel Password Broker)
     */
    public function sendResetLink($id)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        $admin = DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->first();
        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        if (empty($admin->email)) {
            return response()->json(['message' => 'Email admin tidak tersedia.'], 422);
        }

        // Jika kamu sudah menambahkan broker admins di config/auth.php,
        // lebih tepat pakai: Password::broker('admins')->sendResetLink([...])
        $status = Password::sendResetLink(['email' => $admin->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Link reset password berhasil dikirim.']);
        }

        return response()->json([
            'message' => 'Gagal mengirim link reset password.',
            'error' => __($status),
        ], 422);
    }

    /**
     * ===== Helper untuk tabel instansi (menyesuaikan DB kamu) =====
     */
    private function instansiTable(): string
    {
        return Schema::hasTable('instansi') ? 'instansi' : 'instansis';
    }

    private function instansiNameColumn(): string
    {
        $table = $this->instansiTable();
        if (Schema::hasColumn($table, 'nama_instansi')) return 'nama_instansi';
        return 'nama';
    }
}