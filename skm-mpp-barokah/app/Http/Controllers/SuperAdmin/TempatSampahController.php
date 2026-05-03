<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class TempatSampahController extends Controller
{
    /*
    =========================
    HALAMAN TEMPAT SAMPAH
    =========================
    */
    public function index(Request $request)
    {
        /*
        Ambil batas hari dari config/app.php.
        Jika belum ada di .env, otomatis memakai 30 hari.
        */
        $retentionDays = (int) config('app.trash_retention_days', 30);

        return view('super-admin.tempat-sampah', [
            'instansiTrash'   => $this->withRetentionInfo($this->getInstansiTrash(), $retentionDays),
            'layananTrash'    => $this->withRetentionInfo($this->getLayananTrash(), $retentionDays),
            'pertanyaanTrash' => $this->withRetentionInfo($this->getPertanyaanTrash(), $retentionDays),
            'penggunaTrash'   => $this->withRetentionInfo($this->getPenggunaTrash(), $retentionDays),
            'retentionDays'   => $retentionDays,
        ]);
    }

    /*
    =========================
    DATA INSTANSI TERHAPUS
    =========================
    */
    private function getInstansiTrash()
    {
        if (!Schema::hasTable('instansi') || !Schema::hasColumn('instansi', 'deleted_at')) {
            return collect();
        }

        return DB::table('instansi as i')
            ->leftJoin('admin as a', 'i.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('i.deleted_at')
            ->select([
                'i.id_instansi',
                'i.nama_instansi',
                'i.singkatan',
                'i.status',
                'i.deleted_at',
                'i.deleted_by',
                'a.nama_lengkap as deleted_by_name',
            ])
            ->orderByDesc('i.deleted_at')
            ->get();
    }

    /*
    =========================
    DATA LAYANAN TERHAPUS
    =========================
    */
    private function getLayananTrash()
    {
        if (!Schema::hasTable('layanan') || !Schema::hasColumn('layanan', 'deleted_at')) {
            return collect();
        }

        return DB::table('layanan as l')
            ->leftJoin('instansi as i', 'l.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('admin as a', 'l.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('l.deleted_at')
            ->select([
                'l.id_layanan',
                'l.nama_layanan',
                'l.id_instansi',
                'i.nama_instansi',
                'l.deleted_at',
                'l.deleted_by',
                'a.nama_lengkap as deleted_by_name',
            ])
            ->orderByDesc('l.deleted_at')
            ->get();
    }

    /*
    =========================
    DATA PERTANYAAN TERHAPUS
    =========================
    */
    private function getPertanyaanTrash()
    {
        if (!Schema::hasTable('pertanyaan') || !Schema::hasColumn('pertanyaan', 'deleted_at')) {
            return collect();
        }

        return DB::table('pertanyaan as p')
            ->leftJoin('kategori_pertanyaan as k', 'p.id_kategori', '=', 'k.id_kategori')
            ->leftJoin('admin as a', 'p.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('p.deleted_at')
            ->select([
                'p.id_pertanyaan',
                'p.teks_pertanyaan',
                'p.jenis_jawaban',
                'p.urutan',
                'p.id_kategori',
                'k.nama_kategori',
                'p.deleted_at',
                'p.deleted_by',
                'a.nama_lengkap as deleted_by_name',
            ])
            ->orderByDesc('p.deleted_at')
            ->get();
    }

    /*
    =========================
    DATA PENGGUNA TERHAPUS
    =========================
    */
    private function getPenggunaTrash()
    {
        if (!Schema::hasTable('admin') || !Schema::hasColumn('admin', 'deleted_at')) {
            return collect();
        }

        return DB::table('admin as u')
            ->leftJoin('instansi as i', 'u.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('admin as a', 'u.deleted_by', '=', 'a.id_pengguna')
            ->whereNotNull('u.deleted_at')
            ->select([
                'u.id_pengguna',
                'u.nama_lengkap',
                'u.username',
                'u.email',
                'u.role',
                'u.status',
                'u.id_instansi',
                'i.nama_instansi',
                'u.deleted_at',
                'u.deleted_by',
                'a.nama_lengkap as deleted_by_name',
            ])
            ->orderByDesc('u.deleted_at')
            ->get();
    }

    /*
    =========================
    TAMBAHAN INFORMASI RETENSI
    =========================
    Fungsi ini hanya menambahkan informasi untuk ditampilkan di Blade.
    Tidak menghapus data.
    Penghapusan otomatis tetap dilakukan oleh command trash:clean.
    */
    private function withRetentionInfo($rows, int $retentionDays)
    {
        return collect($rows)->map(function ($row) use ($retentionDays) {
            if (!empty($row->deleted_at)) {
                try {
                    $deletedAt = Carbon::parse($row->deleted_at);
                    $expiredAt = $deletedAt->copy()->addDays($retentionDays);

                    $row->expired_at = $expiredAt->toDateTimeString();
                    $row->sisa_hari = max(0, now()->diffInDays($expiredAt, false));
                    $row->is_expired = now()->greaterThanOrEqualTo($expiredAt);
                } catch (\Throwable $e) {
                    $row->expired_at = null;
                    $row->sisa_hari = null;
                    $row->is_expired = false;
                }
            } else {
                $row->expired_at = null;
                $row->sisa_hari = null;
                $row->is_expired = false;
            }

            return $row;
        });
    }
}