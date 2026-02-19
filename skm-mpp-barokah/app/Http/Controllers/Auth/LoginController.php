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

        /*
         |--------------------------------------------------------------------------
         | 1) Coba login sebagai ADMIN (tabel admin, guard: admin)
         |--------------------------------------------------------------------------
         | Ini untuk role: super_admin & admin_instansi (dan data ada di tabel admin)
         */
        if (Auth::guard('admin')->attempt($authCredentials)) {
            $request->session()->regenerate();

            $user = Auth::guard('admin')->user();

            // ✅ BLOKIR kalau status nonaktif (khusus admin instansi & super admin)
            if (in_array($user->role, ['super_admin', 'admin_instansi'], true)) {
                if (($user->status ?? '') !== 'aktif') {
                    Auth::guard('admin')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()
                        ->withErrors(['email' => 'Akun Anda sedang nonaktif. Hubungi Super Admin.'])
                        ->onlyInput('email');
                }
            }

            // ✅ Kalau admin instansi belum verifikasi email -> arahkan ke halaman verifikasi
            if ($user->role === 'admin_instansi') {
                // kolom email_verified_at harus ada di tabel admin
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

            // fallback: kalau ada role lain di tabel admin
            return redirect()->route('masyarakat.dashboard');
        }

        /*
         |--------------------------------------------------------------------------
         | 2) Kalau bukan admin, coba login sebagai USER biasa (guard default/web)
         |--------------------------------------------------------------------------
         */
        if (Auth::attempt($authCredentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // ✅ BLOKIR kalau status nonaktif (khusus admin instansi & super admin)
            // (ini untuk jaga-jaga kalau role admin tersimpan di tabel users pada implementasi lama)
            if (in_array($user->role ?? null, ['super_admin', 'admin_instansi'], true)) {
                if (($user->status ?? '') !== 'aktif') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()
                        ->withErrors(['email' => 'Akun Anda sedang nonaktif. Hubungi Super Admin.'])
                        ->onlyInput('email');
                }
            }

            // Redirect sesuai role (untuk pengguna lama yang mungkin masih di users)
            if (($user->role ?? null) === 'super_admin') {
                return redirect()->route('superadmin.dashboard');
            }

            if (($user->role ?? null) === 'admin_instansi') {
                // Jika ternyata admin_instansi login lewat web, tetap paksa verify kalau ada kolomnya
                $verifiedAt = $user->email_verified_at ?? null;
                if (empty($verifiedAt)) {
                    return redirect()->route('admin-instansi.verification.notice');
                }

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
        // ✅ Logout kedua guard agar aman (yang aktif akan logout)
        Auth::guard('admin')->logout();
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}