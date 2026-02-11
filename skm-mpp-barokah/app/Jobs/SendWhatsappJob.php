<?php

namespace App\Jobs;

use App\Models\PenerimaSurvei;
use App\Services\FonnteService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsappJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $penerimaId) {}

    public function handle(FonnteService $fonnte): void
    {
        $p = PenerimaSurvei::find($this->penerimaId);
        if (!$p) return;

        $message = $this->buildMessage($p);

        $result = $fonnte->sendMessage($p->no_whatsapp, $message);

        if ($result['ok']) {
            $p->update([
                'send_status'  => 'sent',
                'status'       => 'sent',
                'tanggal_kirim'=> now(),
                'last_sent_at' => now(),
                'last_error'   => null,
            ]);
        } else {
            $p->update([
                'send_status' => 'failed',
                'last_error'  => is_array($result['body']) ? json_encode($result['body']) : (string) $result['body'],
            ]);
        }
    }

    private function buildMessage(PenerimaSurvei $p): string
    {
        // pesan dibuat "tidak identik" (anti spam)
        $link = route('masyarakat.survei', ['token' => $p->token]);

        return "Halo! Kami mengundang Anda untuk mengisi survei kepuasan layanan.\n"
            . "Klik link berikut: {$link}\n"
            . "Kode: {$p->token}\n"
            . "Waktu: " . now()->format('Y-m-d H:i') . "\n"
            . "Terima kasih! 🙏";
    }
}