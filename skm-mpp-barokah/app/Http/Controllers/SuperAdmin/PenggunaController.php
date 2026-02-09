<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        $query = DB::table('users')
            ->select('id', 'name', 'email', 'created_at');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->orderByDesc('id')->paginate($perPage)->withQueryString();

        // sementara karena belum ada is_active
        $totalAdmin = $users->total();
        $aktifAdmin = $totalAdmin;
        $nonaktifAdmin = 0;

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