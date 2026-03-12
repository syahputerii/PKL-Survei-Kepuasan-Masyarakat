<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    private int $maxAttempts = 3;
    private int $decaySeconds = 300; // 5 menit

    public function show(Request $request)
    {
        // Kalau masih terkunci, kirim sisa detik ke blade (untuk countdown)
        $lockSeconds = 0;
        $key = $this->throttleKey($request);

        if ($key && RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            $lockSeconds = RateLimiter::availableIn($key);
            // agar tampilan mulai dari 04:59 saat awal lock (300 => tampil 299)
            $lockSeconds = max($lockSeconds - 1, 0);
        }

        return view('auth.login', [
            'lockSeconds' => $lockSeconds,
        ]);
    }

    public function login(Request $request)
    {
        // 1) Cek lock dulu (biar refresh tetap terkunci)
        $key = $this->throttleKey($request);

        if ($key && RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            $lockSeconds = RateLimiter::availableIn($key);
            $lockSeconds = max($lockSeconds - 1, 0);

            return back()
                ->withErrors(['email' => 'Terlalu banyak percobaan login. Akun sementara dikunci.'])
                ->withInput($request->only('email'))
                ->with('lock_seconds', $lockSeconds);
        }

        // 2) Validasi input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'string'],
        ]);

        // 3) Cek captcha (CAPTCHA salah juga dihitung sebagai percobaan)
        $inputCaptcha   = strtoupper((string) $request->captcha);
        $sessionCaptcha = (string) session('captcha_code');

        if (!$sessionCaptcha || $inputCaptcha !== strtoupper($sessionCaptcha)) {
            if ($key) {
                RateLimiter::hit($key, $this->decaySeconds);

                // kalau setelah hit jadi terkunci, kirim lock_seconds
                if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
                    $lockSeconds = RateLimiter::availableIn($key);
                    $lockSeconds = max($lockSeconds - 1, 0);

                    return back()
                        ->withErrors(['captcha' => 'Captcha tidak sesuai.'])
                        ->withInput($request->only('email'))
                        ->with('lock_seconds', $lockSeconds);
                }
            }

            return back()
                ->withErrors(['captcha' => 'Captcha tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        // captcha sekali pakai
        $request->session()->forget('captcha_code');

        // 4) Attempt login admin
        $authCredentials = [
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ];

        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($authCredentials, $remember)) {
            // sukses: reset counter throttle
            if ($key) RateLimiter::clear($key);

            $request->session()->regenerate();
            $user = Auth::guard('admin')->user();

            // blokir nonaktif
            if (($user->status ?? '') !== 'aktif') {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['email' => 'Akun Anda sedang nonaktif. Hubungi Super Admin.'])
                    ->onlyInput('email');
            }

            // admin instansi wajib verifikasi email
            if ($user->role === 'admin_instansi') {
                if (empty($user->email_verified_at ?? null)) {
                    return redirect()->route('admin-instansi.verification.notice');
                }
                return redirect()->route('admin-instansi.dashboard');
            }

            // super admin
            if ($user->role === 'super_admin') {
                return redirect()->route('superadmin.dashboard');
            }

            // role tidak dikenal
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Role akun tidak dikenali. Hubungi Super Admin.'])
                ->onlyInput('email');
        }

        // 5) Password salah juga dihitung
        if ($key) {
            RateLimiter::hit($key, $this->decaySeconds);

            if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
                $lockSeconds = RateLimiter::availableIn($key);
                $lockSeconds = max($lockSeconds - 1, 0);

                return back()
                    ->withErrors(['email' => 'Email atau password salah. Akun sementara dikunci.'])
                    ->withInput($request->only('email'))
                    ->with('lock_seconds', $lockSeconds);
            }
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil logout.');
    }

    private function throttleKey(Request $request): ?string
    {
        $email = trim(strtolower((string) $request->input('email', '')));
        $ip    = (string) $request->ip();

        // kalau email kosong (misalnya GET /login), jangan bikin key
        if ($email === '') return null;

        return $email . '|' . $ip;
    }
}