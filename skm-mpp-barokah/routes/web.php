<?php

use Illuminate\Support\Facades\Route;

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

use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGIN ASLI - DATABASE)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/captcha', function () {
    // kode captcha: 6 karakter (hindari O/0, I/1)
    $pool = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 6; $i++) $code .= $pool[random_int(0, strlen($pool)-1)];

    session(['captcha_code' => $code]);

    $w = 160; $h = 50;
    $img = imagecreatetruecolor($w, $h);

    $bg = imagecolorallocate($img, 245, 245, 245);
    imagefilledrectangle($img, 0, 0, $w, $h, $bg);

    // noise titik
    for ($i=0; $i<150; $i++){
        $c = imagecolorallocate($img, random_int(120,200), random_int(120,200), random_int(120,200));
        imagesetpixel($img, random_int(0,$w-1), random_int(0,$h-1), $c);
    }

    // garis acak
    for ($i=0; $i<6; $i++){
        $c = imagecolorallocate($img, random_int(80,160), random_int(80,160), random_int(80,160));
        imageline($img, random_int(0,$w), random_int(0,$h), random_int(0,$w), random_int(0,$h), $c);
    }

    // tulis teks (font bawaan GD)
    $textColor = imagecolorallocate($img, 30, 30, 30);
    $x = 18; $y = 16;
    for ($i=0; $i<strlen($code); $i++){
        imagestring($img, 5, $x, $y + random_int(-4,4), $code[$i], $textColor);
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
*/
Route::prefix('super-admin')
    ->as('superadmin.')
    ->middleware(['auth', 'role:super_admin'])
    ->group(function () {

        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi');
        Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    });

/*
|--------------------------------------------------------------------------
| ADMIN INSTANSI (AUTH DB - PROTECTED)
|--------------------------------------------------------------------------
*/
Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    ->middleware(['auth', 'role:admin_instansi'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
        Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');

        Route::post('/penerima/ajax', [PenerimaController::class, 'storeAjax'])->name('penerima.store.ajax');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
    });