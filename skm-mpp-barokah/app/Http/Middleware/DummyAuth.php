<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DummyAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->get('dummy_auth')) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Silakan login terlebih dahulu (dummy).']);
        }

        return $next($request);
    }
}
