<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DummyLoginController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function show()
    {
        return view('auth.login');
    }

    /**
     * Proses login dummy (tanpa DB)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        /**
         * ==========================
         * DATA AKUN DUMMY
         * ==========================
         */
        $dummyAccounts = [
            'superadmin@skm.go.id' => [
                'role'     => 'super_admin',
                'password' => 'admin123',
                'redirect' => 'superadmin.dashboard',
            ],
            'instansi@skm.go.id' => [
                'role'     => 'admin_instansi',
                'password' => 'admin123',
                'redirect' => 'admin-instansi.dashboard',
            ],
        ];

        $email    = $request->email;
        $password = $request->password;

        /**
         * ==========================
         * CEK LOGIN DUMMY
         * ==========================
         */
        if (
            isset($dummyAccounts[$email]) &&
            $password === $dummyAccounts[$email]['password']
        ) {
            // simpan session dummy
            session([
                'dummy_login' => true,
                'dummy_email' => $email,
                'dummy_role'  => $dummyAccounts[$email]['role'],
            ]);

            return redirect()->route($dummyAccounts[$email]['redirect']);
        }

        return back()
            ->withErrors([
                'email' => 'Login dummy gagal. Email atau password tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    /**
     * Logout dummy
     */
    public function logout(Request $request)
    {
        $request->session()->flush();

        return redirect()->route('login');
    }
}
