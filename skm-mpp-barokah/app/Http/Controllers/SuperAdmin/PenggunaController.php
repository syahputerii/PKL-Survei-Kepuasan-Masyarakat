<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        // cek apakah kolom instansi_id & is_active sudah ada di users
        $hasInstansiId = Schema::hasColumn('users', 'instansi_id');
        $hasIsActive   = Schema::hasColumn('users', 'is_active');

        $hasInstansiTable     = Schema::hasTable('instansi');
        $hasNamaInstansiCol   = $hasInstansiTable && Schema::hasColumn('instansi', 'nama_instansi');
        $hasNamaFallbackCol   = $hasInstansiTable && Schema::hasColumn('instansi', 'nama');

        // base query
        $query = DB::table('users')
            ->select('users.id', 'users.name', 'users.email', 'users.created_at');

        // select is_active (atau fallback = 1 biar blade aman)
        if ($hasIsActive) {
            $query->addSelect('users.is_active');
        } else {
            $query->addSelect(DB::raw('1 as is_active'));
        }

        // join instansi jika memungkinkan
        if ($hasInstansiId && $hasInstansiTable) {
            $query->leftJoin('instansi', 'users.instansi_id', '=', 'instansi.id_instansi');

            // nama instansi
            if ($hasNamaInstansiCol) {
                $query->addSelect('instansi.nama_instansi as nama_instansi');
            } elseif ($hasNamaFallbackCol) {
                $query->addSelect('instansi.nama as nama_instansi');
            } else {
                $query->addSelect(DB::raw('NULL as nama_instansi'));
            }

            // instansi_id
            $query->addSelect('users.instansi_id');
        } else {
            $query->addSelect(DB::raw('NULL as nama_instansi'));
        }

        // search
        if ($q !== '') {
            $query->where(function ($w) use ($q, $hasInstansiId, $hasInstansiTable, $hasNamaInstansiCol, $hasNamaFallbackCol) {
                $w->where('users.name', 'like', "%{$q}%")
                  ->orWhere('users.email', 'like', "%{$q}%");

                // search nama instansi juga kalau join tersedia
                if ($hasInstansiId && $hasInstansiTable) {
                    if ($hasNamaInstansiCol) {
                        $w->orWhere('instansi.nama_instansi', 'like', "%{$q}%");
                    } elseif ($hasNamaFallbackCol) {
                        $w->orWhere('instansi.nama', 'like', "%{$q}%");
                    }
                }
            });
        }

        $users = $query->orderBy('users.id', 'asc')->paginate($perPage)->withQueryString();

        // hitung statistik berdasarkan DB (bukan asumsi)
        $totalAdmin = $users->total();

        if ($hasIsActive) {
            // hitung dari DB agar akurat walau pagination
            $aktifAdmin = (int) DB::table('users')->where('is_active', 1)->count();
            $nonaktifAdmin = (int) DB::table('users')->where('is_active', 0)->count();
        } else {
            $aktifAdmin = $totalAdmin;
            $nonaktifAdmin = 0;
        }

        return view('super-admin.pengguna', compact(
            'users',
            'q',
            'perPage',
            'totalAdmin',
            'aktifAdmin',
            'nonaktifAdmin'
        ));
    }
}