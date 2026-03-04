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
        // ✅ Tambah captcha ke validasi
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'string'],
        ]);

        // ✅ Cek captcha dulu
        $inputCaptcha   = strtoupper($request->captcha);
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
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ];

        // ✅ ambil checkbox remember (name="remember" value="1" di blade)
        $remember = $request->boolean('remember');

        /*
         |----------------------------------------------------------------------
         | Login hanya untuk ADMIN (guard: admin) => super_admin & admin_instansi
         |----------------------------------------------------------------------
         */
        if (Auth::guard('admin')->attempt($authCredentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::guard('admin')->user();

            // ✅ BLOKIR kalau status nonaktif
            if (($user->status ?? '') !== 'aktif') {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['email' => 'Akun Anda sedang nonaktif. Hubungi Super Admin.'])
                    ->onlyInput('email');
            }

            // ✅ Admin instansi wajib verifikasi email
            if ($user->role === 'admin_instansi') {
                $verifiedAt = $user->email_verified_at ?? null;

                if (empty($verifiedAt)) {
                    return redirect()->route('admin-instansi.verification.notice');
                }

                return redirect()->route('admin-instansi.dashboard');
            }

            // ✅ Super admin langsung ke dashboard super admin
            if ($user->role === 'super_admin') {
                return redirect()->route('superadmin.dashboard');
            }

            // ✅ Jika role tidak dikenali, logout & kembali login (aman)
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Role akun tidak dikenali. Hubungi Super Admin.'])
                ->onlyInput('email');
        }

        // Jika gagal login admin
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil logout.');
    }
}