<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

// model Admin untuk kirim email verifikasi
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;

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
            $base->addSelect(DB::raw("'aktif' as status"));
        }

        /*
        =========================
        FILTER SOFT DELETE
        =========================
        Admin yang sudah masuk Tempat Sampah
        tidak ditampilkan pada tabel utama.
        */
        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $base->whereNull("{$this->tableAdmin}.deleted_at");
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
            ->where("{$this->tableAdmin}.{$this->pkAdmin}", $id);

        /*
        =========================
        FILTER SOFT DELETE
        =========================
        Detail hanya bisa dibuka jika admin
        belum masuk Tempat Sampah.
        */
        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $q->whereNull("{$this->tableAdmin}.deleted_at");
        }

        $q->select([
            "{$this->tableAdmin}.{$this->pkAdmin} as id",
            "{$this->tableAdmin}.nama_lengkap",
            "{$this->tableAdmin}.username",
            "{$this->tableAdmin}.email",
            "{$this->tableAdmin}.created_at",
            "{$this->tableAdmin}.updated_at",
        ]);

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
            ->select('id_instansi', $col . ' as nama_instansi')
            ->when(Schema::hasColumn($table, 'deleted_at'), fn ($qq) => $qq->whereNull('deleted_at'))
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
     */
    public function store(Request $request)
    {
        if (!Schema::hasTable($this->tableAdmin)) {
            return response()->json(['message' => 'Tabel admin tidak ditemukan.'], 500);
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');
        $hasRole       = Schema::hasColumn($this->tableAdmin, 'role');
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

        if ($hasEmailVerifiedAt) {
            $payload['email_verified_at'] = null;
        }

        $id = DB::table($this->tableAdmin)->insertGetId($payload);

        if ($id) {
            try {
                $adminModel = Admin::find($id);
                if ($adminModel && method_exists($adminModel, 'sendEmailVerificationNotification')) {
                    $adminModel->sendEmailVerificationNotification();
                }
            } catch (\Throwable $e) {
                // optional logging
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

        $adminQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        /*
        =========================
        FILTER SOFT DELETE
        =========================
        Admin yang sudah masuk Tempat Sampah
        tidak boleh diedit.
        */
        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $adminQuery->whereNull('deleted_at');
        }

        $admin = $adminQuery->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');
        $hasRole       = Schema::hasColumn($this->tableAdmin, 'role');

        /**
         * Jika super_admin:
         * hanya password yang boleh diubah
         */
        if ($this->isSuperAdminRow($admin)) {
            $validated = $request->validate([
                'kata_sandi' => ['required', 'string', 'min:6'],
            ]);

            DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->update([
                'kata_sandi' => Hash::make($validated['kata_sandi']),
                'updated_at' => now(),
            ]);

            $currentSuperAdmin = Auth::guard('super_admin')->user();
            $isOwnAccount = $currentSuperAdmin
                && (string) $currentSuperAdmin->{$this->pkAdmin} === (string) $id;

            if ($isOwnAccount) {
                Auth::guard('super_admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return response()->json([
                    'message' => 'Password Super Admin berhasil diperbarui. Silakan login kembali.',
                    'data' => [
                        'force_relogin' => true,
                        'redirect_to' => route('login'),
                    ],
                ]);
            }

            return response()->json([
                'message' => 'Password Super Admin berhasil diperbarui.',
                'data' => [
                    'force_relogin' => false,
                ],
            ]);
        }

        /**
         * Jika admin_instansi:
         * semua boleh diubah kecuali role
         */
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
            $rules['status'] = ['required', 'string', Rule::in(['aktif', 'nonaktif'])];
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

        if ($hasStatus) {
            $payload['status'] = $validated['status'];
        }

        if ($hasRole) {
            $payload['role'] = 'admin_instansi';
        }

        $updateQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $updateQuery->whereNull('deleted_at');
        }

        $updateQuery->update($payload);

        return response()->json([
            'message' => 'Admin berhasil diupdate',
        ]);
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

        $adminQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        /*
        =========================
        FILTER SOFT DELETE
        =========================
        Admin yang sudah dihapus tidak diproses lagi.
        */
        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $adminQuery->whereNull('deleted_at');
        }

        $admin = $adminQuery->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        if ($this->isSuperAdminRow($admin)) {
            return response()->json(['message' => 'Super Admin tidak boleh dihapus.'], 403);
        }

        /*
        =========================
        SOFT DELETE ADMIN
        =========================
        Tidak menggunakan delete() agar data tidak hilang permanen.
        Data dipindahkan ke Tempat Sampah.
        */
        $payload = [
            'updated_at' => now(),
        ];

        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $payload['deleted_at'] = now();
        }

        if (Schema::hasColumn($this->tableAdmin, 'deleted_by')) {
            $payload['deleted_by'] = auth()->id();
        }

        if (Schema::hasColumn($this->tableAdmin, 'status')) {
            $payload['status'] = 'nonaktif';
        }

        $deleteQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $deleteQuery->whereNull('deleted_at');
        }

        $deleted = $deleteQuery->update($payload);

        if (!$deleted) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Admin berhasil dipindahkan ke Tempat Sampah']);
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

        $adminQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $adminQuery->whereNull('deleted_at');
        }

        $admin = $adminQuery->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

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
     * Reset password menjadi password sementara acak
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

        $adminQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $adminQuery->whereNull('deleted_at');
        }

        $admin = $adminQuery->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        if ($this->isSuperAdminRow($admin)) {
            return response()->json([
                'message' => 'Super Admin tidak dapat direset passwordnya melalui fitur ini.',
            ], 403);
        }

        $newPass = $this->generateTemporaryPassword(10);

        DB::table($this->tableAdmin)->where($this->pkAdmin, $id)->update([
            'kata_sandi' => Hash::make($newPass),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password sementara berhasil dibuat',
            'data' => [
                'new_password' => $newPass,
                'id' => $admin->{$this->pkAdmin},
                'nama_lengkap' => $admin->nama_lengkap ?? null,
                'username' => $admin->username ?? null,
                'email' => $admin->email ?? null,
            ],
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

        $adminQuery = DB::table($this->tableAdmin)->where($this->pkAdmin, $id);

        if (Schema::hasColumn($this->tableAdmin, 'deleted_at')) {
            $adminQuery->whereNull('deleted_at');
        }

        $admin = $adminQuery->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin tidak ditemukan'], 404);
        }

        if (empty($admin->email)) {
            return response()->json(['message' => 'Email admin tidak tersedia.'], 422);
        }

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
     * Helper generate password sementara
     */
    private function generateTemporaryPassword($length = 10): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#$%';
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $password;
    }

    /**
     * ===== Helper untuk tabel instansi =====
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