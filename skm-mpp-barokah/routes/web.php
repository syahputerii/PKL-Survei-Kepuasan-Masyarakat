<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Auth\Events\Verified;

use App\Models\Admin;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AdminForgotPasswordController;
use App\Http\Controllers\Auth\AdminResetPasswordController;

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
use App\Http\Controllers\SuperAdmin\TempatSampahController;

use App\Http\Controllers\Api\Masyarakat\DashboardController as ApiMasyarakatDashboard;
use App\Http\Controllers\Api\Masyarakat\RespondenController as ApiMasyarakatResponden;
use App\Http\Controllers\Api\Masyarakat\InstansiController as ApiMasyarakatInstansi;
use App\Http\Controllers\Api\Masyarakat\PertanyaanController as ApiMasyarakatPertanyaan;
use App\Http\Controllers\Api\Masyarakat\LayananController as ApiMasyarakatLayanan;
use App\Http\Controllers\Api\Masyarakat\SurveiController as ApiMasyarakatSurvei;
use App\Http\Controllers\Api\Masyarakat\DraftSurveiController as ApiMasyarakatDraftSurvei;

use App\Http\Controllers\Api\SuperAdmin\DashboardController as ApiSuperDashboard;
use App\Http\Controllers\Api\SuperAdmin\InstansiControllerSA;
use App\Http\Controllers\Api\SuperAdmin\LayananControllerSA;
use App\Http\Controllers\Api\SuperAdmin\PertanyaanControllerSA;
use App\Http\Controllers\Api\SuperAdmin\PenggunaControllerSA;
use App\Http\Controllers\Api\SuperAdmin\LaporanControllerSA;
use App\Http\Controllers\Api\SuperAdmin\TempatSampahControllerSA;

use App\Http\Controllers\Api\AdminInstansi\DashboardControllerIns;
use App\Http\Controllers\Api\AdminInstansi\LaporanController as ApiLaporanIns;
use App\Http\Controllers\Api\AdminInstansi\ProfilControllerIns;

use App\Http\Controllers\SuperAdmin\QrSurveyController;
use App\Http\Controllers\AdminInstansi\AdminQrSurveyController;

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
Route::get('/login/lock-status', [LoginController::class, 'lockStatus'])
    ->name('login.lock-status');
Route::post('/logout/super-admin', [LoginController::class, 'logoutSuperAdmin'])
    ->name('logout.super_admin');

Route::post('/logout/admin-instansi', [LoginController::class, 'logoutAdminInstansi'])
    ->name('logout.admin_instansi');

Route::get('/forgot-password', [AdminForgotPasswordController::class, 'show'])
    ->name('password.request');

Route::post('/forgot-password', [AdminForgotPasswordController::class, 'send'])
    ->middleware(['throttle:6,1'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AdminResetPasswordController::class, 'show'])
    ->name('password.reset');

Route::post('/reset-password', [AdminResetPasswordController::class, 'update'])
    ->name('password.update');

/*
|--------------------------------------------------------------------------
| Captcha
|--------------------------------------------------------------------------
*/

Route::get('/captcha', function () {
    $pool = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';

    for ($i = 0; $i < 6; $i++) {
        $code .= $pool[random_int(0, strlen($pool) - 1)];
    }

    session(['captcha_code' => $code]);

    $w = 160;
    $h = 50;
    $img = imagecreatetruecolor($w, $h);

    $bg = imagecolorallocate($img, 245, 245, 245);
    imagefilledrectangle($img, 0, 0, $w, $h, $bg);

    for ($i = 0; $i < 150; $i++) {
        $c = imagecolorallocate(
            $img,
            random_int(120, 200),
            random_int(120, 200),
            random_int(120, 200)
        );
        imagesetpixel($img, random_int(0, $w - 1), random_int(0, $h - 1), $c);
    }

    for ($i = 0; $i < 6; $i++) {
        $c = imagecolorallocate(
            $img,
            random_int(80, 160),
            random_int(80, 160),
            random_int(80, 160)
        );
        imageline(
            $img,
            random_int(0, $w),
            random_int(0, $h),
            random_int(0, $w),
            random_int(0, $h),
            $c
        );
    }

    $textColor = imagecolorallocate($img, 30, 30, 30);
    $x = 18;
    $y = 16;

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
| Email Verification Admin Instansi
|--------------------------------------------------------------------------
*/

Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    if (!$request->hasValidSignature()) {
        abort(403, 'Invalid or expired verification link.');
    }

    $admin = Admin::find($id);
    if (!$admin) {
        abort(404, 'Admin not found.');
    }

    if (!hash_equals(sha1($admin->getEmailForVerification()), (string) $hash)) {
        abort(403, 'Invalid verification hash.');
    }

    if (!$admin->hasVerifiedEmail()) {
        $admin->forceFill([
            'email_verified_at' => Carbon::now(),
        ])->save();

        event(new Verified($admin));
    }

    // Login ke guard admin_instansi setelah verifikasi
    Auth::guard('admin_instansi')->login($admin);

    return redirect()->route('admin-instansi.dashboard')
        ->with('status', 'Email berhasil diverifikasi.');
})->middleware(['signed'])->name('verification.verify');

/*
|--------------------------------------------------------------------------
| Masyarakat
|--------------------------------------------------------------------------
*/

Route::name('masyarakat.')->group(function () {
    Route::get('/', [MasyarakatDashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/mulai-survei', function () {
        /*
            Ketika masyarakat mulai survei dari halaman/link default,
            hapus semua penanda auto-select instansi dari QR/WhatsApp.
            Tujuannya agar masyarakat memilih instansi secara manual.
        */
        session()->forget([
            'qr_auto_select_instansi',
            'qr_id_instansi',
            'qr_nama_instansi',
            'qr_source',

            // key lama, boleh tetap dihapus untuk membersihkan sisa session sebelumnya
            'qr_from_scan',
            'qr_instansi_id',
            'qr_instansi_active',
        ]);

        session([
            'masyarakat_flow_started' => true,
            'masyarakat_current_step' => 1,
        ]);

        return redirect()->route('masyarakat.data-responden');
    })->name('mulai-survei');

    Route::get('/survey/instansi/{id_instansi}', [SurveiController::class, 'scanInstansi'])
        ->whereNumber('id_instansi')
        ->name('scan-instansi');

    Route::get('/data-responden', [DataRespondenController::class, 'index'])
        ->middleware('masyarakat.step:data-responden')
        ->name('data-responden');

    Route::get('/pilih-instansi', [PilihInstansiController::class, 'index'])
        ->middleware('masyarakat.step:pilih-instansi')
        ->name('pilih-instansi');

    Route::get('/survei', [SurveiController::class, 'index'])
        ->middleware('masyarakat.step:survei')
        ->name('survei');

    Route::get('/kritik-saran', [KritikSaranController::class, 'index'])
        ->middleware('masyarakat.step:kritik-saran')
        ->name('kritik-saran');
});

/*
|--------------------------------------------------------------------------
| Super Admin Web
|--------------------------------------------------------------------------
*/

Route::prefix('super-admin')
    ->as('superadmin.')
    ->middleware(['auth:super_admin', 'role:super_admin,super_admin'])
    ->group(function () {
        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi');
        Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
        Route::get('/tempat-sampah', [TempatSampahController::class, 'index'])->name('tempat-sampah');

        Route::get('/qr-survei/preview', [QrSurveyController::class, 'preview'])->name('qr.preview');
        Route::get('/qr-survei/download', [QrSurveyController::class, 'download'])->name('qr.download');
    });

/*
|--------------------------------------------------------------------------
| Admin Instansi Verification Notice
|--------------------------------------------------------------------------
*/

Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    ->middleware(['auth:admin_instansi', 'role:admin_instansi,admin_instansi'])
    ->group(function () {
        Route::get('/email/verify', function () {
            return view('admin-instansi.verify-email');
        })->name('verification.notice');

        Route::post('/email/verification-notification', function (Request $request) {
            $user = Auth::guard('admin_instansi')->user();

            if (!$user) {
                return redirect()->route('login');
            }

            $user->sendEmailVerificationNotification();

            return back()->with('status', 'Link verifikasi telah dikirim ulang ke email Anda.');
        })->middleware(['throttle:6,1'])->name('verification.send');
    });

/*
|--------------------------------------------------------------------------
| Admin Instansi Web
|--------------------------------------------------------------------------
*/

Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    ->middleware(['auth:admin_instansi', 'role:admin_instansi,admin_instansi', 'verified'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
        Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');
        Route::post('/penerima/ajax', [PenerimaController::class, 'storeAjax'])->name('penerima.store.ajax');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/qr-survei/download', [AdminQrSurveyController::class, 'download'])->name('qr.download');

        Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
    });

/*
|--------------------------------------------------------------------------
| API Masyarakat
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {
    Route::get('/dashboard', [ApiMasyarakatDashboard::class, 'index']);
    Route::post('/responden', [ApiMasyarakatResponden::class, 'store']);
    Route::get('/instansi', [ApiMasyarakatInstansi::class, 'index']);
    Route::get('/pertanyaan', [ApiMasyarakatPertanyaan::class, 'index']);
    Route::get('/layanan/{id_instansi}', [ApiMasyarakatLayanan::class, 'byInstansi']);
    Route::post('/survei/submit', [ApiMasyarakatSurvei::class, 'submit']);
});

/*
|--------------------------------------------------------------------------
| API Super Admin
|--------------------------------------------------------------------------
*/

Route::prefix('api/super-admin')
    ->middleware(['auth:super_admin', 'role:super_admin,super_admin'])
    ->group(function () {
        Route::get('/dashboard', [ApiSuperDashboard::class, 'index']);
        Route::get('/dashboard/public-setting', [ApiSuperDashboard::class, 'publicSetting']);
        Route::post('/dashboard/public-setting', [ApiSuperDashboard::class, 'savePublicSetting']);
        Route::get('/dashboard/responden-instansi/{id_instansi}', [ApiSuperDashboard::class, 'respondenInstansi']);

        Route::get('/laporan/export', [LaporanControllerSA::class, 'export']);

        Route::get('/instansi', [InstansiControllerSA::class, 'index']);
        Route::post('/instansi', [InstansiControllerSA::class, 'store']);
        Route::put('/instansi/{id}', [InstansiControllerSA::class, 'update']);
        Route::delete('/instansi/{id}', [InstansiControllerSA::class, 'destroy']);

        Route::get('/instansi/{id}/layanan', [LayananControllerSA::class, 'byInstansi']);
        Route::post('/instansi/{id}/layanan', [LayananControllerSA::class, 'store']);
        Route::put('/layanan/{id}', [LayananControllerSA::class, 'update']);
        Route::delete('/layanan/{id}', [LayananControllerSA::class, 'destroy']);

        Route::get('/pertanyaan', [PertanyaanControllerSA::class, 'index']);
        Route::get('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'show']);
        Route::post('/pertanyaan', [PertanyaanControllerSA::class, 'store']);
        Route::put('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'update']);
        Route::delete('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'destroy']);
        Route::patch('/pertanyaan/{id}/toggle-public', [PertanyaanControllerSA::class, 'togglePublic']);
        Route::post('/pertanyaan/reorder', [PertanyaanControllerSA::class, 'reorder']);

        Route::get('/pengguna', [PenggunaControllerSA::class, 'index']);
        Route::post('/pengguna', [PenggunaControllerSA::class, 'store']);
        Route::put('/pengguna/{id}', [PenggunaControllerSA::class, 'update']);
        Route::delete('/pengguna/{id}', [PenggunaControllerSA::class, 'destroy']);
        Route::patch('/pengguna/{id}/toggle-status', [PenggunaControllerSA::class, 'toggleStatus']);
        Route::post('/pengguna/{id}/reset-password', [PenggunaControllerSA::class, 'resetPassword']);
        Route::get('/tempat-sampah', [TempatSampahControllerSA::class, 'index']);
        Route::post('/tempat-sampah/{jenis}/{id}/restore', [TempatSampahControllerSA::class, 'restore']);
        Route::delete('/tempat-sampah/{jenis}/{id}/force-delete', [TempatSampahControllerSA::class, 'forceDelete']);
    });

/*
|--------------------------------------------------------------------------
| API Admin Instansi
|--------------------------------------------------------------------------
*/

Route::prefix('api/admin-instansi')
    ->middleware(['auth:admin_instansi', 'role:admin_instansi,admin_instansi'])
    ->group(function () {
        Route::get('/profil', [ProfilControllerIns::class, 'show']);
        Route::post('/profil/password', [ProfilControllerIns::class, 'updatePassword']);

        Route::middleware('verified')->group(function () {
            Route::get('/dashboard', [DashboardControllerIns::class, 'index']);

            Route::get('/laporan/summary', [ApiLaporanIns::class, 'summary']);
            Route::get('/laporan/chart-by-service', [ApiLaporanIns::class, 'chartByService']);
            Route::get('/laporan/satisfaction-distribution', [ApiLaporanIns::class, 'satisfactionDistribution']);
            Route::get('/laporan/respondents', [ApiLaporanIns::class, 'respondents']);
            Route::get('/laporan/respondents/{id}', [ApiLaporanIns::class, 'respondentDetail']);
            Route::get('/laporan/export', [ApiLaporanIns::class, 'export']);
        });
    });

/*
|--------------------------------------------------------------------------
| Debug
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {
    Route::get('/debug-db', function () {
        return [
            'survei'    => \DB::table('survei')->count(),
            'responden' => \DB::table('responden')->count(),
            'instansi'  => \DB::table('instansi')->count(),
        ];
    });
}

/*
|--------------------------------------------------------------------------
| Draft Survei
|--------------------------------------------------------------------------
*/

Route::get('/draft-survei/load', [ApiMasyarakatDraftSurvei::class, 'load']);
Route::post('/draft-survei/save', [ApiMasyarakatDraftSurvei::class, 'save']);
Route::post('/draft-survei/submit', [ApiMasyarakatDraftSurvei::class, 'submit']);
Route::post('/draft-survei/reset', [ApiMasyarakatDraftSurvei::class, 'reset']);