<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public function sendMessage(string $targetPhone, string $message): array
    {
        $endpoint = config('services.fonnte.endpoint', 'https://api.fonnte.com/send');
        $token    = config('services.fonnte.token');

        if (!$token) {
            return ['ok' => false, 'message' => 'Token FONNTE_TOKEN belum di-set.'];
        }

        $min = (int) config('whatsapp.min_delay_seconds', 8);
        $max = (int) config('whatsapp.max_delay_seconds', 20);
        $delay = "{$min}-{$max}";

        try {
            /** @var \Illuminate\Http\Client\Response $res */
            $res = Http::timeout(25)
                ->withHeaders([
                    'Authorization' => $token,
                    'Accept'        => 'application/json',
                ])
                ->asForm()
                ->post($endpoint, [
                    'target'      => $targetPhone,
                    'message'     => $message,
                    'countryCode' => '62',
                    'delay'       => $delay,
                    'typing'      => true,
                ]);

            $statusCode = $res->status();
            $body       = $res->body();

            $json = null;
            try {
                $json = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
            } catch (\Throwable $e) {
                $json = null;
            }

            $httpOk = ($statusCode >= 200 && $statusCode < 300);

            $gatewayOk = null;
            if (is_array($json)) {
                if (array_key_exists('status', $json)) $gatewayOk = (bool) $json['status'];
                elseif (array_key_exists('success', $json)) $gatewayOk = (bool) $json['success'];
                elseif (array_key_exists('ok', $json)) $gatewayOk = (bool) $json['ok'];
            }

            $ok = $httpOk && ($gatewayOk === null ? true : $gatewayOk);

            $msg = null;
            if (is_array($json)) {
                $msg = $json['message'] ?? $json['reason'] ?? $json['error'] ?? null;
            }
            if (!$msg) $msg = $httpOk ? 'OK' : ('HTTP ' . $statusCode);

            if (!$ok) {
                Log::warning('Fonnte send failed', [
                    'status' => $statusCode,
                    'json'   => $json,
                    'body'   => $body,
                ]);
            }

            return [
                'ok'      => $ok,
                'message' => $msg,
                'raw'     => $json ?? $body,
                'status'  => $statusCode,
            ];
        } catch (\Throwable $e) {
            Log::error('Fonnte exception', ['error' => $e->getMessage()]);
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}