<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class FonnteService
{
    public function sendMessage(string $target, string $message): array
    {
        $token = config('services.fonnte.token');

        /** @var Response $res */
        $res = Http::withHeaders([
                'Authorization' => $token,
            ])
            ->asForm()
            ->post(config('services.fonnte.url', 'https://api.fonnte.com/send'), [
                'target'  => $target,
                'message' => $message,
            ]);

        return [
            'ok'     => $res->successful(),
            'status' => $res->status(),
            'body'   => $res->json() ?? $res->body(),
        ];
    }
}