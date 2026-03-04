<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$params)
    {
        /**
         * Mendukung:
         * - role:super_admin
         * - role:super_admin,admin
         * - role:admin_instansi,admin
         * - multi role: role:super_admin|admin_instansi,admin
         */

        $rolesArg = $params[0] ?? null;
        $guard = $params[1] ?? 'admin'; // default guard admin

        $user = Auth::guard($guard)->user();

        // ✅ Sesi habis / belum login -> langsung ke login + pesan
        if (!$user) {
            // Jika request API/AJAX (expectsJson), balas 401 agar frontend bisa handle
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi login habis. Silakan login kembali.'
                ], 401);
            }

            return redirect()->route('login')
                ->with('error', 'Sesi login habis. Silakan login kembali.');
        }

        // Jika tidak ada role yang diminta, lanjut
        if (!$rolesArg) {
            return $next($request);
        }

        // role bisa multi "a|b|c"
        $allowedRoles = array_filter(explode('|', $rolesArg));

        // ✅ Role salah -> 403 (ini benar)
        if (!in_array($user->role, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}