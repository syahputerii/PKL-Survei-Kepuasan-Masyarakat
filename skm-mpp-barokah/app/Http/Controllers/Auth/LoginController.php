<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required|in:super_admin,admin_instansi',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($request->only('email', 'password'), $remember)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])
                         ->onlyInput('email', 'role');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if (($user->role ?? null) !== $request->role) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['role' => 'Akun tidak memiliki akses untuk role yang dipilih.'])
                         ->onlyInput('email', 'role');
        }

        return $user->role === 'super_admin'
            ? redirect()->intended(route('superadmin.dashboard'))
            : redirect()->intended(route('admin-instansi.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
