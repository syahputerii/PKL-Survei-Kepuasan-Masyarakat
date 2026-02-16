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
        // ✅ Tambah captcha ke validasi (fitur lain tetap sama)
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'string'],
        ]);

        // ✅ Cek captcha dulu (sebelum Auth::attempt)
        $inputCaptcha = strtoupper($request->captcha);
        $sessionCaptcha = session('captcha_code');

        if (!$sessionCaptcha || $inputCaptcha !== $sessionCaptcha) {
            return back()
                ->withErrors(['captcha' => 'Captcha tidak sesuai.'])
                ->onlyInput('email');
        }

        // ✅ sekali pakai
        $request->session()->forget('captcha_code');

        // credentials untuk Auth::attempt hanya email+password
        $authCredentials = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($authCredentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'super_admin') {
                return redirect()->route('superadmin.dashboard');
            }

            if ($user->role === 'admin_instansi') {
                return redirect()->route('admin-instansi.dashboard');
            }

            return redirect()->route('masyarakat.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
