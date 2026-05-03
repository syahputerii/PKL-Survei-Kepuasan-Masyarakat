<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminQrSurveyController extends Controller
{
    public function download()
    {
        $adminInstansi = Auth::guard('admin_instansi')->user();

        $adminInstansiId = $adminInstansi && $adminInstansi->id_instansi
            ? $adminInstansi->id_instansi
            : null;

        $surveyUrl = $adminInstansiId
            ? route('masyarakat.scan-instansi', [
                'id_instansi' => $adminInstansiId,
                'src' => 'qr_admin_instansi',
            ])
            : route('masyarakat.dashboard');

        $qr = QrCode::format('svg')
            ->size(800)
            ->margin(2)
            ->generate($surveyUrl);

        return response($qr, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-survei-instansi.svg"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }
}