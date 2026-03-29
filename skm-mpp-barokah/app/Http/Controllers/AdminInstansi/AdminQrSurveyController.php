<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminQrSurveyController extends Controller
{
    public function download()
    {
        $surveyUrl = route('masyarakat.survei');

        $qr = QrCode::format('svg')
            ->size(800)
            ->margin(2)
            ->generate($surveyUrl);

        return response($qr, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-survei.svg"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }
}