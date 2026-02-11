<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsappJob;
use App\Models\PenerimaSurvei;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PenerimaController extends Controller
{
    public function index(Request $request)
    {
        // Dropdown layanan
        $services = Layanan::orderBy('nama_layanan')->get(['id_layanan', 'nama_layanan']);

        // Query penerima
        $query = PenerimaSurvei::query();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $rows = $query->latest()->get();

        // Summary
        $summary = [
            'sent'       => PenerimaSurvei::where('status', 'sent')->count(),
            'not_filled' => PenerimaSurvei::where('status', 'not_filled')->count(),
            'filled'     => PenerimaSurvei::where('status', 'filled')->count(),
        ];

        // Format untuk blade
        $recipients = $rows->map(function ($p) {
            $serviceName = Layanan::where('id_layanan', $p->id_layanan)->value('nama_layanan');

            return [
                'name'      => $p->nama,
                'wa'        => $p->no_whatsapp,
                'service'   => $serviceName ?? '-',
                'sent_at'   => $p->tanggal_kirim ? $p->tanggal_kirim->format('Y-m-d H:i') : null,
                'status'    => $p->status,
                'filled_at' => $p->tanggal_isi ? $p->tanggal_isi->format('Y-m-d H:i') : null,
            ];
        });

        $exampleSurveyUrl = url('/survei?token=contoh-token');

        return view('admin-instansi.penerima', compact(
            'services',
            'recipients',
            'summary',
            'exampleSurveyUrl'
        ));
    }

    /**
     * AJAX: simpan penerima + kirim WA lewat queue (lebih aman dari limit)
     */
    public function storeAjax(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'wa'      => ['required', 'string', 'max:20'],
            'service' => ['required', 'exists:layanan,id_layanan'],
        ]);

        $phone = $this->normalizePhone($data['wa']);
        $layanan = Layanan::where('id_layanan', $data['service'])->firstOrFail();

        // ✅ Rate limit per nomor: 1x / 5 menit (boleh kirim lagi setelah 5 menit)
        $recentToSame = PenerimaSurvei::where('no_whatsapp', $phone)
            ->whereNotNull('last_sent_at') // pakai last_sent_at biar jelas trackingnya
            ->where('last_sent_at', '>=', now()->subMinutes(5))
            ->exists();

        if ($recentToSame) {
            return response()->json([
                'ok' => false,
                'message' => 'Nomor ini baru saja dikirimi. Coba lagi 5 menit lagi.',
            ], 429);
        }

        // Token unik untuk link survei
        $token = Str::random(32);

        // ✅ Link publik (masyarakat) — pastikan route masyarakat.survei menerima token
        $link = route('masyarakat.survei', ['token' => $token]);

        // Pesan (boleh kamu ganti ke template DB nanti)
        $message =
            "Halo! Kami mengundang Anda untuk mengisi survei kepuasan layanan \"{$layanan->nama_layanan}\" yang baru saja Anda terima.\n" .
            "Klik link berikut: {$link}\n" .
            "Terima kasih! 🙏\n\n" .
            "Kode: {$token}"; // ✅ pembeda aman biar tidak identik terus

        // Simpan penerima + status awal
        $penerima = PenerimaSurvei::create([
            'nama'        => $data['name'],
            'no_whatsapp' => $phone,
            'id_layanan'  => $layanan->id_layanan,
            'token'       => $token,
            'status'      => 'not_filled',

            // tracking WA
            'send_status' => 'queued',   // ✅ butuh kolom
            'last_error'  => null,       // ✅ butuh kolom
        ]);

        // ✅ Dispatch job dengan delay 3-10 detik (acak) biar lebih natural
        $delaySeconds = rand(3, 10);
        SendWhatsappJob::dispatch($penerima->id_penerima, $message)->delay(now()->addSeconds($delaySeconds));

        // Response cepat (UI tidak nunggu kirim WA)
        return response()->json([
            'ok' => true,
            'message' => 'Penerima tersimpan. Pesan sedang dikirim...',
            'recipient' => [
                'name'      => $penerima->nama,
                'wa'        => $penerima->no_whatsapp,
                'service'   => $layanan->nama_layanan,
                'sent_at'   => null,            // karena belum benar-benar terkirim
                'status'    => $penerima->status,
                'filled_at' => null,
                'send_status' => 'queued',       // opsional kalau kamu mau tampilkan di UI
            ],
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        $p = preg_replace('/\D+/', '', $phone);

        // 08xxx -> 628xxx
        if (str_starts_with($p, '08')) {
            $p = '62' . substr($p, 1);
        }

        return $p;
    }
}