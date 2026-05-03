<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TempatSampahControllerSA extends Controller
{
    /*
    =========================
    LIST DATA TEMPAT SAMPAH
    =========================
    */
    public function index()
    {
        $data = [
            'instansi'   => $this->getInstansiTrashed(),
            'layanan'    => $this->getLayananTrashed(),
            'pertanyaan' => $this->getPertanyaanTrashed(),
            'pengguna'   => $this->getPenggunaTrashed(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Data tempat sampah berhasil diambil.',
            'data' => $data,
        ]);
    }

    /*
    =========================
    RESTORE DATA
    =========================
    */
    public function restore($jenis, $id)
    {
        if (!$this->isValidJenis($jenis)) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis data tidak valid.',
            ], 404);
        }

        DB::beginTransaction();

        try {
            if ($jenis === 'instansi') {
                $result = $this->restoreInstansi($id);
            } elseif ($jenis === 'layanan') {
                $result = $this->restoreLayanan($id);
            } elseif ($jenis === 'pertanyaan') {
                $result = $this->restorePertanyaan($id);
            } elseif ($jenis === 'pengguna') {
                $result = $this->restorePengguna($id);
            } else {
                $result = false;
            }

            if (!$result) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan di Tempat Sampah.',
                ], 404);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dipulihkan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /*
    =========================
    HAPUS PERMANEN
    =========================
    */
    public function forceDelete($jenis, $id)
    {
        if (!$this->isValidJenis($jenis)) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis data tidak valid.',
            ], 404);
        }

        DB::beginTransaction();

        try {
            if ($jenis === 'instansi') {
                $result = $this->forceDeleteInstansi($id);
            } elseif ($jenis === 'layanan') {
                $result = $this->forceDeleteLayanan($id);
            } elseif ($jenis === 'pertanyaan') {
                $result = $this->forceDeletePertanyaan($id);
            } elseif ($jenis === 'pengguna') {
                $result = $this->forceDeletePengguna($id);
            } else {
                $result = false;
            }

            if (!$result) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan di Tempat Sampah.',
                ], 404);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus permanen.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /*
    =========================
    GET DATA TERHAPUS
    =========================
    */
    private function getInstansiTrashed()
    {
        if (!Schema::hasTable('instansi') || !Schema::hasColumn('instansi', 'deleted_at')) {
            return [];
        }

        return DB::table('instansi as i')
            ->leftJoin('admin as a', 'i.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('i.deleted_at')
            ->select([
                'i.id_instansi as id',
                'i.nama_instansi as nama',
                'i.singkatan',
                'i.status',
                'i.deleted_at',
                'i.deleted_by',
                'a.nama_lengkap as deleted_by_name',
                DB::raw("'instansi' as jenis"),
            ])
            ->orderByDesc('i.deleted_at')
            ->get();
    }

    private function getLayananTrashed()
    {
        if (!Schema::hasTable('layanan') || !Schema::hasColumn('layanan', 'deleted_at')) {
            return [];
        }

        return DB::table('layanan as l')
            ->leftJoin('instansi as i', 'l.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('admin as a', 'l.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('l.deleted_at')
            ->select([
                'l.id_layanan as id',
                'l.nama_layanan as nama',
                'l.id_instansi',
                'i.nama_instansi',
                'l.deleted_at',
                'l.deleted_by',
                'a.nama_lengkap as deleted_by_name',
                DB::raw("'layanan' as jenis"),
            ])
            ->orderByDesc('l.deleted_at')
            ->get();
    }

    private function getPertanyaanTrashed()
    {
        if (!Schema::hasTable('pertanyaan') || !Schema::hasColumn('pertanyaan', 'deleted_at')) {
            return [];
        }

        return DB::table('pertanyaan as p')
            ->leftJoin('kategori_pertanyaan as k', 'p.id_kategori', '=', 'k.id_kategori')
            ->leftJoin('admin as a', 'p.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('p.deleted_at')
            ->select([
                'p.id_pertanyaan as id',
                'p.teks_pertanyaan as nama',
                'p.jenis_jawaban',
                'p.urutan',
                'k.nama_kategori',
                'p.deleted_at',
                'p.deleted_by',
                'a.nama_lengkap as deleted_by_name',
                DB::raw("'pertanyaan' as jenis"),
            ])
            ->orderByDesc('p.deleted_at')
            ->get();
    }

    private function getPenggunaTrashed()
    {
        if (!Schema::hasTable('admin') || !Schema::hasColumn('admin', 'deleted_at')) {
            return [];
        }

        return DB::table('admin as u')
            ->leftJoin('instansi as i', 'u.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('admin as a', 'u.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('u.deleted_at')
            ->select([
                'u.id_pengguna as id',
                'u.nama_lengkap as nama',
                'u.username',
                'u.email',
                'u.role',
                'u.status',
                'u.id_instansi',
                'i.nama_instansi',
                'u.deleted_at',
                'u.deleted_by',
                'a.nama_lengkap as deleted_by_name',
                DB::raw("'pengguna' as jenis"),
            ])
            ->orderByDesc('u.deleted_at')
            ->get();
    }

    /*
    =========================
    RESTORE PER JENIS DATA
    =========================
    */
    private function restoreInstansi($id)
    {
        $restored = DB::table('instansi')
            ->where('id_instansi', $id)
            ->whereNotNull('deleted_at')
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'restored_at' => now(),
                'restored_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        if (!$restored) {
            return false;
        }

        DB::table('layanan')
            ->where('id_instansi', $id)
            ->whereNotNull('deleted_at')
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'restored_at' => now(),
                'restored_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        return true;
    }

    private function restoreLayanan($id)
    {
        return DB::table('layanan')
            ->where('id_layanan', $id)
            ->whereNotNull('deleted_at')
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'restored_at' => now(),
                'restored_by' => auth()->id(),
                'updated_at' => now(),
            ]);
    }

    private function restorePertanyaan($id)
    {
        return DB::table('pertanyaan')
            ->where('id_pertanyaan', $id)
            ->whereNotNull('deleted_at')
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'restored_at' => now(),
                'restored_by' => auth()->id(),
                'updated_at' => now(),
            ]);
    }

    private function restorePengguna($id)
    {
        $pengguna = DB::table('admin')
            ->where('id_pengguna', $id)
            ->whereNotNull('deleted_at')
            ->first();

        if (!$pengguna) {
            return false;
        }

        if (isset($pengguna->role) && strtolower((string) $pengguna->role) === 'super_admin') {
            return false;
        }

        return DB::table('admin')
            ->where('id_pengguna', $id)
            ->whereNotNull('deleted_at')
            ->update([
                'deleted_at' => null,
                'deleted_by' => null,
                'restored_at' => now(),
                'restored_by' => auth()->id(),
                'status' => 'aktif',
                'updated_at' => now(),
            ]);
    }

    /*
    =========================
    FORCE DELETE PER JENIS DATA
    =========================
    */
    private function forceDeleteInstansi($id)
    {
        $exists = DB::table('instansi')
            ->where('id_instansi', $id)
            ->whereNotNull('deleted_at')
            ->exists();

        if (!$exists) {
            return false;
        }

        DB::table('layanan')
            ->where('id_instansi', $id)
            ->whereNotNull('deleted_at')
            ->delete();

        return DB::table('instansi')
            ->where('id_instansi', $id)
            ->whereNotNull('deleted_at')
            ->delete();
    }

    private function forceDeleteLayanan($id)
    {
        return DB::table('layanan')
            ->where('id_layanan', $id)
            ->whereNotNull('deleted_at')
            ->delete();
    }

    private function forceDeletePertanyaan($id)
    {
        return DB::table('pertanyaan')
            ->where('id_pertanyaan', $id)
            ->whereNotNull('deleted_at')
            ->delete();
    }

    private function forceDeletePengguna($id)
    {
        $pengguna = DB::table('admin')
            ->where('id_pengguna', $id)
            ->whereNotNull('deleted_at')
            ->first();

        if (!$pengguna) {
            return false;
        }

        if (isset($pengguna->role) && strtolower((string) $pengguna->role) === 'super_admin') {
            return false;
        }

        return DB::table('admin')
            ->where('id_pengguna', $id)
            ->whereNotNull('deleted_at')
            ->delete();
    }

    /*
    =========================
    HELPER
    =========================
    */
    private function isValidJenis($jenis): bool
    {
        return in_array($jenis, [
            'instansi',
            'layanan',
            'pertanyaan',
            'pengguna',
        ], true);
    }
}