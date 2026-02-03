<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DummyAuth
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        if (!$request->session()->get('dummy_login')) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Silakan login terlebih dahulu (dummy).']);
        }

        if ($role && $request->session()->get('dummy_role') !== $role) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
