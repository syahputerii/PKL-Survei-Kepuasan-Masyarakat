<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PenggunaController extends Controller
{
    private string $tableAdmin = 'admin';
    private string $pkAdmin    = 'id_pengguna';

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        // pastikan tabel admin ada
        if (!Schema::hasTable($this->tableAdmin)) {
            abort(500, 'Tabel admin tidak ditemukan.');
        }

        $hasIdInstansi = Schema::hasColumn($this->tableAdmin, 'id_instansi');
        $hasStatus     = Schema::hasColumn($this->tableAdmin, 'status');

        $hasInstansiTable   = Schema::hasTable('instansi');
        $hasNamaInstansiCol = $hasInstansiTable && Schema::hasColumn('instansi', 'nama_instansi');
        $hasNamaFallbackCol = $hasInstansiTable && Schema::hasColumn('instansi', 'nama');

        // base query: tabel admin
        $query = DB::table($this->tableAdmin)->select([
            "{$this->tableAdmin}.{$this->pkAdmin} as id",
            "{$this->tableAdmin}.nama_lengkap",
            "{$this->tableAdmin}.username",
            "{$this->tableAdmin}.email",
            "{$this->tableAdmin}.created_at",
        ]);

        // status (fallback 'aktif' biar view aman)
        if ($hasStatus) {
            $query->addSelect("{$this->tableAdmin}.status");
        } else {
            $query->addSelect(DB::raw("'aktif' as status"));
        }

        // join instansi jika ada
        if ($hasIdInstansi && $hasInstansiTable) {
            $query->leftJoin('instansi', "{$this->tableAdmin}.id_instansi", '=', 'instansi.id_instansi');
            $query->addSelect("{$this->tableAdmin}.id_instansi");

            if ($hasNamaInstansiCol) {
                $query->addSelect('instansi.nama_instansi as nama_instansi');
            } elseif ($hasNamaFallbackCol) {
                $query->addSelect('instansi.nama as nama_instansi');
            } else {
                $query->addSelect(DB::raw('NULL as nama_instansi'));
            }
        } else {
            $query->addSelect(DB::raw('NULL as nama_instansi'));
            $query->addSelect(DB::raw('NULL as id_instansi'));
        }

        // search
        if ($q !== '') {
            $query->where(function ($w) use ($q, $hasIdInstansi, $hasInstansiTable, $hasNamaInstansiCol, $hasNamaFallbackCol) {
                $w->where("{$this->tableAdmin}.nama_lengkap", 'like', "%{$q}%")
                  ->orWhere("{$this->tableAdmin}.username", 'like', "%{$q}%")
                  ->orWhere("{$this->tableAdmin}.email", 'like', "%{$q}%");

                if ($hasIdInstansi && $hasInstansiTable) {
                    if ($hasNamaInstansiCol) {
                        $w->orWhere('instansi.nama_instansi', 'like', "%{$q}%");
                    } elseif ($hasNamaFallbackCol) {
                        $w->orWhere('instansi.nama', 'like', "%{$q}%");
                    }
                }
            });
        }

        // urutan: yang lebih dulu dibuat tetap di atas (ASC)
        $admins = $query
            ->orderBy("{$this->tableAdmin}.{$this->pkAdmin}", 'asc')
            ->paginate($perPage)
            ->withQueryString();

        // statistik (lebih aman hitung dari DB, bukan dari pagination)
        $totalAdmin = (int) DB::table($this->tableAdmin)->count();

        if ($hasStatus) {
            $aktifAdmin    = (int) DB::table($this->tableAdmin)->where('status', 'aktif')->count();
            $nonaktifAdmin = (int) DB::table($this->tableAdmin)->where('status', 'nonaktif')->count();
        } else {
            $aktifAdmin = $totalAdmin;
            $nonaktifAdmin = 0;
        }

        // variabel yang dipakai view pengguna.blade.php versi JS biasanya pakai API,
        // tapi kalau blade butuh pagination server-side, kita kirim $admins.
        return view('super-admin.pengguna', [
            'users' => $admins,     // biar view lama yang pakai $users tetap jalan
            'admins' => $admins,    // tambahan, kalau kamu mau pakai nama $admins
            'q' => $q,
            'perPage' => $perPage,
            'totalAdmin' => $totalAdmin,
            'aktifAdmin' => $aktifAdmin,
            'nonaktifAdmin' => $nonaktifAdmin,
        ]);
    }
}