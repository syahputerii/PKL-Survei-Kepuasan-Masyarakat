<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class LoginController extends Controller
{
    // aturan:
    // - boleh salah 3x
    // - percobaan ke-4 salah => LOCK
    private int $maxFailsBeforeLock = 4;   // lock pada gagal ke-4
    private int $lockSeconds = 300;        // 5 menit = 300 detik

    public function show(Request $request)
    {
        // kalau sedang lock, kirim retry_after supaya UI bisa countdown (persist walau refresh)
        $retryAfter = $this->getRetryAfter($request);

        return view('auth.login', [
            'retryAfter' => $retryAfter, // dipakai di blade
        ]);
    }

    public function login(Request $request)
    {
        // key: email + ip (biar per-user dan tidak ganggu user lain)
        $email = (string) $request->input('email', '');
        $key = $this->failKey($request, $email);

        // 1) Kalau sedang lock, jangan proses apa pun
        $retryAfter = $this->getRetryAfter($request, $key);
        if ($retryAfter > 0) {
            return back()
                ->withInput($request->only('email'))
                ->with('retry_after', $retryAfter)
                ->withErrors(['email' => 'Terlalu banyak percobaan login. Akun sementara dikunci.']);
        }

        // 2) Validasi form
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'string'],
        ]);

        // 3) Cek captcha dulu (✅ captcha salah ikut dihitung gagal)
        $inputCaptcha   = strtoupper($request->captcha);
        $sessionCaptcha = session('captcha_code');

        if (!$sessionCaptcha || $inputCaptcha !== $sessionCaptcha) {
            // gagal -> tambah fail counter, mungkin langsung lock (kalau ini gagal ke-4)
            $retryAfter = $this->hitFail($request, $key);

            return back()
                ->withInput($request->only('email'))
                ->with('retry_after', $retryAfter)
                ->withErrors(['captcha' => 'Captcha tidak sesuai.']);
        }

        // captcha sekali pakai
        $request->session()->forget('captcha_code');

        $authCredentials = [
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ];

        $remember = $request->boolean('remember');

        // 4) Coba login admin
        if (Auth::guard('admin')->attempt($authCredentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::guard('admin')->user();

            // kalau sukses login, reset fail counter & lock
            $this->clearFail($key);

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

            // role tidak dikenal => logout aman
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Role akun tidak dikenali. Hubungi Super Admin.'])
                ->onlyInput('email');
        }

        // 5) Password/email salah => juga dihitung gagal
        $retryAfter = $this->hitFail($request, $key);

        return back()
            ->withInput($request->only('email'))
            ->with('retry_after', $retryAfter)
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil logout.');
    }

    // =========================
    // Helper: fail counter + lock
    // =========================

    private function failKey(Request $request, string $email): string
    {
        $email = strtolower(trim($email));
        $ip = $request->ip() ?? '0.0.0.0';
        return "login_fail:{$email}|{$ip}";
    }

    private function lockKey(string $failKey): string
    {
        return "login_lock_until:" . $failKey;
    }

    /**
     * Dipanggil saat gagal (captcha salah / password salah).
     * - increment fail count
     * - kalau fail sudah mencapai 4 => set lock_until = now + 300 detik, reset fail count
     * - return retry_after (detik) supaya view bisa countdown, kalau tidak lock => 0
     */
    private function hitFail(Request $request, string $failKey): int
    {
        $count = (int) Cache::get($failKey, 0);
        $count++;

        // simpan count (dibuat "lama" supaya hitungan tetap ada sampai lock atau clear)
        Cache::put($failKey, $count, now()->addHours(6));

        if ($count >= $this->maxFailsBeforeLock) {
            $lockUntil = time() + $this->lockSeconds;

            // set lock
            Cache::put($this->lockKey($failKey), $lockUntil, $this->lockSeconds);

            // reset fail count supaya setelah lock selesai -> balik normal (3 kali kesempatan lagi)
            Cache::forget($failKey);

            // supaya countdown mulai 04:59, kita kembalikan full 300 detik (di blade akan ditampilkan 04:59 pakai floor)
            return $this->lockSeconds;
        }

        return 0;
    }

    private function clearFail(string $failKey): void
    {
        Cache::forget($failKey);
        Cache::forget($this->lockKey($failKey));
    }

    /**
     * Hitung retry_after dari cache lock_until (persist walau refresh).
     */
    private function getRetryAfter(Request $request, ?string $failKey = null): int
    {
        // kalau tidak dikasih key, coba ambil dari input email saat buka halaman
        if (!$failKey) {
            $email = (string) $request->input('email', '');
            if (!$email) return 0;
            $failKey = $this->failKey($request, $email);
        }

        $lockUntil = (int) Cache::get($this->lockKey($failKey), 0);
        if ($lockUntil <= 0) return 0;

        $remaining = $lockUntil - time();
        return $remaining > 0 ? $remaining : 0;
    }
}