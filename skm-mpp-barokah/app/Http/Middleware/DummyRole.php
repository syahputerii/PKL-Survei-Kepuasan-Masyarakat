<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DummyRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->session()->get('dummy_user');

        if (!$user || empty($user['role'])) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Session dummy tidak valid. Silakan login ulang.']);
        }

        if (!in_array($user['role'], $roles, true)) {
            abort(403, 'Akses ditolak (dummy role).');
        }

        return $next($request);
    }
}
