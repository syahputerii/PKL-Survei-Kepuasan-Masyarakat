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
            return [
                'ok'      => false,
                'message' => 'Token FONNTE_TOKEN belum di-set.',
                'raw'     => null,
                'status'  => 0,
            ];
        }

        if (trim($targetPhone) === '') {
            return [
                'ok'      => false,
                'message' => 'Nomor tujuan kosong.',
                'raw'     => null,
                'status'  => 0,
            ];
        }

        if (trim($message) === '') {
            return [
                'ok'      => false,
                'message' => 'Pesan kosong.',
                'raw'     => null,
                'status'  => 0,
            ];
        }

        $min = (int) config('whatsapp.min_delay_seconds', 15);
        $max = (int) config('whatsapp.max_delay_seconds', 35);

        if ($min < 0) {
            $min = 0;
        }

        if ($max < $min) {
            $max = $min;
        }

        $delay = "{$min}-{$max}";
        $typing = (bool) config('whatsapp.typing', true);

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
                    'typing'      => $typing,
                ]);

            $statusCode = $res->status();
            $body       = $res->body();

            $json = null;
            try {
                $json = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
            } catch (\Throwable $e) {
                $json = null;
            }

            $httpOk = $statusCode >= 200 && $statusCode < 300;
            $gatewayOk = $this->resolveGatewayOk($json);
            $ok = $httpOk && ($gatewayOk === null ? true : $gatewayOk);

            $msg = null;
            if (is_array($json)) {
                $msg = $json['message'] ?? $json['reason'] ?? $json['error'] ?? null;
            }

            if (!$msg) {
                $msg = $httpOk ? 'OK' : ('HTTP ' . $statusCode);
            }

            if (!$ok) {
                Log::warning('Fonnte send failed', [
                    'target' => $targetPhone,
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
            Log::error('Fonnte exception', [
                'target' => $targetPhone,
                'error'  => $e->getMessage(),
            ]);

            return [
                'ok'      => false,
                'message' => $e->getMessage(),
                'raw'     => null,
                'status'  => 0,
            ];
        }
    }

    private function resolveGatewayOk(?array $json): ?bool
    {
        if (!is_array($json)) {
            return null;
        }

        if (array_key_exists('status', $json)) {
            return (bool) $json['status'];
        }

        if (array_key_exists('success', $json)) {
            return (bool) $json['success'];
        }

        if (array_key_exists('ok', $json)) {
            return (bool) $json['ok'];
        }

        return null;
    }
}