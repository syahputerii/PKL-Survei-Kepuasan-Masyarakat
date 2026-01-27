<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DummyLoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // ===== DATA DUMMY =====
        $dummyUsers = [
            'superadmin@skm.go.id' => [
                'password' => 'admin123',
                'role' => 'super_admin',
                'redirect' => 'superadmin.dashboard',
            ],
            'instansi@skm.go.id' => [
                'password' => 'admin123',
                'role' => 'admin_instansi',
                'redirect' => 'admin-instansi.dashboard',
            ],
        ];

        if (!isset($dummyUsers[$request->email])) {
            return back()->withErrors([
                'email' => 'Login dummy gagal. Email tidak terdaftar.',
            ])->withInput();
        }

        $user = $dummyUsers[$request->email];

        if ($request->password !== $user['password']) {
            return back()->withErrors([
                'password' => 'Password salah.',
            ])->withInput();
        }

        // Simpan session dummy
        session([
            'dummy_login' => true,
            'dummy_role'  => $user['role'],
            'dummy_email' => $request->email,
        ]);

        return redirect()->route($user['redirect']);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
}
