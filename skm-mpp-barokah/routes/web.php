<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Auth\Events\Verified;

use App\Models\Admin;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Masyarakat\MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\DataRespondenController;
use App\Http\Controllers\Masyarakat\PilihInstansiController;
use App\Http\Controllers\Masyarakat\SurveiController;
use App\Http\Controllers\Masyarakat\KritikSaranController;

use App\Http\Controllers\AdminInstansi\AdminDashboardController;
use App\Http\Controllers\AdminInstansi\PenerimaController;
use App\Http\Controllers\AdminInstansi\LaporanController;

use App\Http\Controllers\SuperAdmin\SuperDashboardController;
use App\Http\Controllers\SuperAdmin\InstansiController;
use App\Http\Controllers\SuperAdmin\PertanyaanController;
use App\Http\Controllers\SuperAdmin\PenggunaController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGIN ASLI - DATABASE)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| CAPTCHA
|--------------------------------------------------------------------------
*/
Route::get('/captcha', function () {
    // kode captcha: 6 karakter (hindari O/0, I/1)
    $pool = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 6; $i++) $code .= $pool[random_int(0, strlen($pool) - 1)];

    session(['captcha_code' => $code]);

    $w = 160; $h = 50;
    $img = imagecreatetruecolor($w, $h);

    $bg = imagecolorallocate($img, 245, 245, 245);
    imagefilledrectangle($img, 0, 0, $w, $h, $bg);

    // noise titik
    for ($i = 0; $i < 150; $i++) {
        $c = imagecolorallocate($img, random_int(120, 200), random_int(120, 200), random_int(120, 200));
        imagesetpixel($img, random_int(0, $w - 1), random_int(0, $h - 1), $c);
    }

    // garis acak
    for ($i = 0; $i < 6; $i++) {
        $c = imagecolorallocate($img, random_int(80, 160), random_int(80, 160), random_int(80, 160));
        imageline($img, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h), $c);
    }

    // tulis teks (font bawaan GD)
    $textColor = imagecolorallocate($img, 30, 30, 30);
    $x = 18; $y = 16;
    for ($i = 0; $i < strlen($code); $i++) {
        imagestring($img, 5, $x, $y + random_int(-4, 4), $code[$i], $textColor);
        $x += 22;
    }

    ob_start();
    imagepng($img);
    $png = ob_get_clean();
    imagedestroy($img);

    return response($png, 200)->header('Content-Type', 'image/png');
})->name('captcha');


/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION (FIX UNTUK ADMIN GUARD)
|--------------------------------------------------------------------------
| Ini WAJIB supaya link dari email yang mengarah ke:
| /email/verify/{id}/{hash}?expires=...&signature=...
| tidak error "getKey() on null" (karena user admin belum ter-load oleh guard web).
|
| Route name HARUS "verification.verify" karena Laravel memakai ini saat membuat link.
|--------------------------------------------------------------------------
*/
Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {

    // Pastikan signature valid
    if (! $request->hasValidSignature()) {
        abort(403, 'Invalid or expired verification link.');
    }

    // Cari admin berdasarkan PK id_pengguna
    $admin = Admin::find($id);
    if (! $admin) {
        abort(404, 'Admin not found.');
    }

    // Cocokkan hash email
    if (! hash_equals(sha1($admin->getEmailForVerification()), (string) $hash)) {
        abort(403, 'Invalid verification hash.');
    }

    // Mark verified jika belum
    if (! $admin->hasVerifiedEmail()) {
        $admin->forceFill([
            'email_verified_at' => Carbon::now(),
        ])->save();

        event(new Verified($admin));
    }

    // Login admin supaya session terbentuk (guard admin)
    Auth::guard('admin')->login($admin);

    // Arahkan ke dashboard admin-instansi
    return redirect()->route('admin-instansi.dashboard')
        ->with('status', 'Email berhasil diverifikasi.');

})->middleware(['signed'])->name('verification.verify');



/*
|--------------------------------------------------------------------------
| ROUTES MASYARAKAT (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::name('masyarakat.')->group(function () {
    Route::get('/', [MasyarakatDashboardController::class, 'index'])->name('dashboard');

    Route::get('/data-responden', [DataRespondenController::class, 'index'])->name('data-responden');
    Route::get('/pilih-instansi', [PilihInstansiController::class, 'index'])->name('pilih-instansi');
    Route::get('/survei', [SurveiController::class, 'index'])->name('survei');
    Route::get('/kritik-saran', [KritikSaranController::class, 'index'])->name('kritik-saran');
});


/*
|--------------------------------------------------------------------------
| SUPER ADMIN (AUTH DB - PROTECTED)
|--------------------------------------------------------------------------
| ✅ Pakai auth:admin karena super admin ada di tabel admin
*/
Route::prefix('super-admin')
    ->as('superadmin.')
    ->middleware(['auth:admin', 'role:super_admin'])
    ->group(function () {

        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi');
        Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    });


/*
|--------------------------------------------------------------------------
| ADMIN INSTANSI - EMAIL VERIFICATION ROUTES (NOTICE + RESEND)
|--------------------------------------------------------------------------
| ✅ Bisa diakses setelah login admin-instansi walau belum verified
| ✅ Guard: admin
*/
Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    ->middleware(['auth:admin', 'role:admin_instansi'])
    ->group(function () {

        // Halaman notice verifikasi
        Route::get('/email/verify', function () {
            return view('admin-instansi.verify-email');
        })->name('verification.notice');

        // Kirim ulang email verifikasi (resend)
        Route::post('/email/verification-notification', function (Request $request) {
            $user = Auth::guard('admin')->user();

            if (!$user) {
                return redirect()->route('login');
            }

            // Ini harus ada karena Admin pakai MustVerifyEmailTrait
            $user->sendEmailVerificationNotification();

            return back()->with('status', 'Link verifikasi telah dikirim ulang ke email Anda.');
        })->middleware(['throttle:6,1'])->name('verification.send');
    });


/*
|--------------------------------------------------------------------------
| ADMIN INSTANSI (AUTH DB - PROTECTED + VERIFIED)
|--------------------------------------------------------------------------
| ✅ Semua menu inti wajib verified
*/
Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    ->middleware(['auth:admin', 'role:admin_instansi', 'verified'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
        Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');
        Route::post('/penerima/ajax', [PenerimaController::class, 'storeAjax'])->name('penerima.store.ajax');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

        Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
    });