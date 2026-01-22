<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DummyLoginController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|in:super_admin,admin_instansi',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // DATA DUMMY (hardcode)
        $dummyUsers = [
            [
                'id' => 1,
                'name' => 'Super Admin',
                'role' => 'super_admin',
                'email' => 'admin@skm.go.id',
                'password' => 'admin123',
                'redirect' => 'superadmin.dashboard',
            ],
            [
                'id' => 2,
                'name' => 'Admin Instansi',
                'role' => 'admin_instansi',
                'email' => 'instansi@skm.go.id',
                'password' => 'instansi123',
                'redirect' => 'admin-instansi.dashboard',
            ],
        ];

        foreach ($dummyUsers as $u) {
            $match = $validated['role'] === $u['role']
                && $validated['email'] === $u['email']
                && $validated['password'] === $u['password'];

            if ($match) {
                // SIMPAN KE SESSION (anggap ini "user login")
                $request->session()->put('dummy_auth', true);
                $request->session()->put('dummy_user', [
                    'id' => $u['id'],
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'role' => $u['role'],
                ]);

                // regen session biar aman
                $request->session()->regenerate();

                return redirect()->route($u['redirect']);
            }
        }

        throw ValidationException::withMessages([
            'login' => 'Login dummy gagal. Role / email / password tidak sesuai.',
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['dummy_auth', 'dummy_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
