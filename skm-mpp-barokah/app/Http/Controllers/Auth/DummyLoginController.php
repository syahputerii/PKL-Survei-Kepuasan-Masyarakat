<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DummyLoginController extends Controller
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

        $dummyAccounts = [
            'super_admin' => [
                'email' => 'superadmin@skm.go.id',
                'password' => 'admin123',
                'redirect' => '/super-admin/dashboard',
            ],
            'admin_instansi' => [
                'email' => 'instansi@skm.go.id',
                'password' => 'admin123',
                'redirect' => '/admin-instansi/dashboard',
            ],
        ];

        $role = $request->role;
        $account = $dummyAccounts[$role];

        if ($request->email !== $account['email'] || $request->password !== $account['password']) {
            return back()
                ->withInput()
                ->with('error', 'Login dummy gagal. Role / email / password tidak sesuai.');
        }

        session([
            'dummy_login' => true,
            'dummy_role'  => $role,
            'dummy_email' => $account['email'],
        ]);

        return redirect($account['redirect']);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login');
    }
}
