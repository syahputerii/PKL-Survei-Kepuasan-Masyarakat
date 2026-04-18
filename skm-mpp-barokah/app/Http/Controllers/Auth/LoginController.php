<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // aturan:
    // - boleh salah 3x
    // - percobaan ke-4 salah => LOCK
    private int $maxFailsBeforeLock = 4;
    private int $lockSeconds = 300;

    public function show(Request $request)
    {
        $retryAfter = $this->getRetryAfter($request);

        return view('auth.login', [
            'retryAfter' => $retryAfter,
        ]);
    }

    public function login(Request $request)
    {
        // JANGAN strtolower, supaya email case-sensitive
        $email = trim((string) $request->input('email', ''));
        $key = $this->failKey($request, $email);

        $retryAfter = $this->getRetryAfter($request, $key);
        if ($retryAfter > 0) {
            return back()
                ->withInput($request->only('email'))
                ->with('retry_after', $retryAfter)
                ->with('locked_email', $email)
                ->withErrors([
                    'email' => 'Terlalu banyak percobaan login. Akun sementara dikunci.'
                ]);
        }

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'string'],
        ]);

        $inputCaptcha = strtoupper($request->captcha);
        $sessionCaptcha = session('captcha_code');

        if (!$sessionCaptcha || $inputCaptcha !== $sessionCaptcha) {
            $request->session()->forget('captcha_code');

            $retryAfter = $this->hitFail($request, $key);

            return back()
                ->withInput($request->only('email'))
                ->with('retry_after', $retryAfter)
                ->with('locked_email', $retryAfter > 0 ? $email : null)
                ->withErrors([
                    'captcha' => 'Captcha tidak sesuai.'
                ]);
        }

        $request->session()->forget('captcha_code');

        $remember = $request->boolean('remember');

        // Cari user berdasarkan email ASLI, tanpa strtolower
        $user = Admin::whereRaw('BINARY email = ?', [$email])->first();

        if (!$user) {
            $retryAfter = $this->hitFail($request, $key);

            return back()
                ->withInput($request->only('email'))
                ->with('retry_after', $retryAfter)
                ->with('locked_email', $retryAfter > 0 ? $email : null)
                ->withErrors([
                    'email' => 'Alamat email yang dimasukkan tidak terdaftar.'
                ]);
        }

        // Password sudah case-sensitive secara default
        if (!Hash::check($credentials['password'], $user->kata_sandi)) {
            $retryAfter = $this->hitFail($request, $key);

            return back()
                ->withInput($request->only('email'))
                ->with('retry_after', $retryAfter)
                ->with('locked_email', $retryAfter > 0 ? $email : null)
                ->withErrors([
                    'password' => 'Email atau password salah.'
                ]);
        }

        $this->clearFail($key);

        if (($user->status ?? '') !== 'aktif') {
            return back()
                ->withErrors([
                    'email' => 'Akun Anda sedang nonaktif. Hubungi Super Admin.'
                ])
                ->onlyInput('email');
        }

        if ($user->role === 'super_admin') {
            Auth::guard('super_admin')->login($user, $remember);
            $request->session()->regenerate();

            return redirect()->route('superadmin.dashboard');
        }

        if ($user->role === 'admin_instansi') {
            Auth::guard('admin_instansi')->login($user, $remember);
            $request->session()->regenerate();

            if (empty($user->email_verified_at)) {
                return redirect()->route('admin-instansi.verification.notice');
            }

            return redirect()->route('admin-instansi.dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Role akun tidak dikenali. Hubungi Super Admin.'
            ])
            ->onlyInput('email');
    }

    public function lockStatus(Request $request)
    {
        // JANGAN strtolower
        $email = trim((string) $request->query('email', ''));

        if (!$email) {
            return response()->json([
                'locked' => false,
                'retry_after' => 0,
            ]);
        }

        $failKey = $this->failKey($request, $email);
        $retryAfter = $this->getRetryAfter($request, $failKey);

        return response()->json([
            'locked' => $retryAfter > 0,
            'retry_after' => $retryAfter,
        ]);
    }

    public function logoutSuperAdmin(Request $request)
    {
        Auth::guard('super_admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Super Admin berhasil logout.');
    }

    public function logoutAdminInstansi(Request $request)
    {
        Auth::guard('admin_instansi')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Admin Instansi berhasil logout.');
    }

    private function failKey(Request $request, string $email): string
    {
        // JANGAN strtolower
        $email = trim($email);
        $ip = $request->ip() ?? '0.0.0.0';

        return "login_fail:{$email}|{$ip}";
    }

    private function lockKey(string $failKey): string
    {
        return "login_lock_until:" . $failKey;
    }

    private function hitFail(Request $request, string $failKey): int
    {
        $count = (int) Cache::get($failKey, 0);
        $count++;

        Cache::put($failKey, $count, now()->addHours(6));

        if ($count >= $this->maxFailsBeforeLock) {
            $lockUntil = time() + $this->lockSeconds;

            Cache::put($this->lockKey($failKey), $lockUntil, $this->lockSeconds);
            Cache::forget($failKey);

            return $this->lockSeconds;
        }

        return 0;
    }

    private function clearFail(string $failKey): void
    {
        Cache::forget($failKey);
        Cache::forget($this->lockKey($failKey));
    }

    private function getRetryAfter(Request $request, ?string $failKey = null): int
    {
        if (!$failKey) {
            // JANGAN strtolower
            $email = trim((string) $request->input('email', ''));
            if (!$email) {
                return 0;
            }

            $failKey = $this->failKey($request, $email);
        }

        $lockUntil = (int) Cache::get($this->lockKey($failKey), 0);
        if ($lockUntil <= 0) {
            return 0;
        }

        $remaining = $lockUntil - time();
        return $remaining > 0 ? $remaining : 0;
    }
}