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
         * - role:super_admin,super_admin
         * - role:admin_instansi,admin_instansi
         * - multi role: role:super_admin|admin_instansi,super_admin
         */

        $rolesArg = $params[0] ?? null;
        $guard = $params[1] ?? 'web';

        $user = Auth::guard($guard)->user();

        // Sesi habis / belum login -> arahkan ke login atau balas 401 untuk API/AJAX
        if (!$user) {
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

        // role bisa multi: "a|b|c"
        $allowedRoles = array_map(
            fn($role) => strtolower(trim($role)),
            array_filter(explode('|', $rolesArg))
        );

        $userRole = strtolower(trim((string) $user->role));

        // Role salah -> 403
        if (!in_array($userRole, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Forbidden.'
                ], 403);
            }

            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}