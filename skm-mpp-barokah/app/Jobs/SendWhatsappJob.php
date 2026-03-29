<?php

namespace App\Jobs;

use App\Models\PenerimaSurvei;
use App\Services\FonnteService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SendWhatsappJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 180;

    public function __construct(public int $penerimaId)
    {
    }

    public function backoff(): array
    {
        return [300, 900];
    }

    public function handle(FonnteService $fonnte): void
    {
        $p = PenerimaSurvei::find($this->penerimaId);

        if (!$p) {
            return;
        }

        if (in_array($p->send_status, ['sent', 'sending'], true)) {
            return;
        }

        if ($p->status === 'filled') {
            return;
        }

        $lock = Cache::lock('fonnte:single-device', 120);

        if (!$lock->get()) {
            $this->release(random_int(20, 60));
            return;
        }

        try {
            $p->update([
                'send_status' => 'sending',
            ]);

            sleep(random_int(
                (int) config('whatsapp.queue_min_gap_seconds', 25),
                (int) config('whatsapp.queue_max_gap_seconds', 60)
            ));

            $message = $this->buildMessage($p);

            $result = $fonnte->sendMessage($p->no_whatsapp, $message);

            if ($result['ok']) {
                $p->update([
                    'send_status'   => 'sent',
                    'status'        => 'not_filled',
                    'tanggal_kirim' => now(),
                    'last_sent_at'  => now(),
                    'last_error'    => null,
                ]);

                return;
            }

            $p->update([
                'send_status' => 'failed',
                'last_error'  => $result['message'] ?? 'Unknown error',
            ]);

            Log::warning('SendWhatsappJob failed', [
                'penerima_id' => $p->id_penerima,
                'phone'       => $p->no_whatsapp,
                'error'       => $result['message'] ?? 'Unknown error',
                'result'      => $result,
            ]);
        } catch (\Throwable $e) {
            $p->update([
                'send_status' => 'failed',
                'last_error'  => $e->getMessage(),
            ]);

            Log::error('SendWhatsappJob exception', [
                'penerima_id' => $p->id_penerima,
                'phone'       => $p->no_whatsapp,
                'error'       => $e->getMessage(),
            ]);

            throw $e;
        } finally {
            optional($lock)->release();
        }
    }

    private function buildMessage(PenerimaSurvei $p): string
    {
        $layanan = optional($p->layanan)->nama_layanan ?? 'layanan';
        $link = route('masyarakat.survei', ['token' => $p->token]);

        return "Halo {$p->nama}!\n"
            . "Mohon bantu isi survei kepuasan untuk layanan \"{$layanan}\".\n"
            . "Link survei: {$link}\n"
            . "Terima kasih 🙏\n\n";
    }
}