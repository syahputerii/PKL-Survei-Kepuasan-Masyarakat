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
                'target'  => (string) $target,
                'message' => $message,
            ]);

        $json = $res->json(); // bisa null kalau bukan json

        // ✅ "ok" jangan cuma HTTP sukses, tapi cek juga isi json kalau ada
        // beberapa respon fonnte punya field seperti status/reason/requestid
        $ok = $res->successful();

        if (is_array($json)) {
            // kalau ada status false, anggap gagal
            if (array_key_exists('status', $json) && $json['status'] === false) {
                $ok = false;
            }
        }

        return [
            'ok'        => $ok,
            'http'      => $res->status(),
            'json'      => $json,
            'raw_body'  => $res->body(),
            'reason'    => is_array($json) ? ($json['reason'] ?? null) : null,
            'requestid' => is_array($json) ? ($json['requestid'] ?? null) : null,
        ];
    }
}