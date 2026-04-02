<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMasyarakatStep
{
    public function handle(Request $request, Closure $next, string $step): Response
    {
        $steps = [
            'data-responden' => 1,
            'pilih-instansi' => 2,
            'survei'         => 3,
            'kritik-saran'   => 4,
        ];

        if (!isset($steps[$step])) {
            return redirect()
                ->route('masyarakat.dashboard')
                ->with('error', 'Tahapan survei tidak valid.');
        }

        $started = session('masyarakat_flow_started', false);
        $currentStep = (int) session('masyarakat_current_step', 0);

        // Belum mulai atau step session tidak valid
        if (!$started || $currentStep < 1) {
            return redirect()
                ->route('masyarakat.dashboard')
                ->with('error', 'Silakan mulai dari dashboard terlebih dahulu.');
        }

        $requestedStep = $steps[$step];

        // Kalau user mencoba membuka step yang lebih tinggi dari step aktif
        if ($requestedStep > $currentStep) {
            $redirectStepName = array_search($currentStep, $steps, true);

            if (!$redirectStepName) {
                return redirect()
                    ->route('masyarakat.dashboard')
                    ->with('error', 'Urutan survei tidak valid.');
            }

            return redirect()
                ->route('masyarakat.' . $redirectStepName)
                ->with('error', 'Anda tidak boleh melompati tahapan.');
        }

        return $next($request);
    }
}