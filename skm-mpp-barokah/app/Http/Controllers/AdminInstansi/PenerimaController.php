<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\PenerimaSurvei;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PenerimaController extends Controller
{
    public function index(Request $request)
    {
        // Dropdown layanan
        $services = Layanan::orderBy('nama_layanan')->get(['id_layanan', 'nama_layanan']);

        // Query penerima
        $query = PenerimaSurvei::query();

        // Filter status (opsional)
        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        // Filter tanggal (opsional)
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

        // contoh link preview (token asli dibuat saat submit)
        $exampleSurveyUrl = url('/survei?token=contoh-token');

        return view('admin-instansi.penerima', compact(
            'services',
            'recipients',
            'summary',
            'exampleSurveyUrl'
        ));
    }

    /**
     * Fallback non-AJAX (optional)
     * Kalau form submit biasa (bukan fetch) tetap bisa jalan.
     */
    public function store(Request $request, FonnteService $fonnte)
    {
        // Kamu bisa arahkan ke storeAjax agar logic satu pintu
        $resp = $this->storeAjax($request, $fonnte);

        // Jika storeAjax return JSON, untuk store biasa kita redirect
        $data = $resp->getData(true);

        if (!($data['ok'] ?? false)) {
            return back()->withErrors(['wa' => $data['message'] ?? 'Gagal mengirim.'])->withInput();
        }

        return redirect()
            ->route('admin-instansi.penerima')
            ->with('success', $data['message'] ?? 'Berhasil.');
    }

    /**
     * ✅ AJAX endpoint: route('admin-instansi.penerima.store.ajax')
     * Kirim langsung TANPA queue, tapi minim spam:
     * - lock per nomor (anti double click)
     * - cooldown per nomor
     * - rate limit global per menit & per jam
     * - fonnte delay random + typing (di FonnteService)
     */
    public function storeAjax(Request $request, FonnteService $fonnte)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'wa'      => ['required', 'string', 'max:20'],
            'service' => ['required', 'exists:layanan,id_layanan'],
        ]);

        $phone   = $this->normalizePhone($data['wa']);
        $layanan = Layanan::where('id_layanan', $data['service'])->firstOrFail();

        // ✅ Lock per nomor (butuh cache driver yang mendukung lock; database cache OK kalau cache_locks ada)
        $lock = Cache::lock("wa:lock:{$phone}", 20);

        if (!$lock->get()) {
            return response()->json([
                'ok' => false,
                'message' => 'Permintaan sedang diproses. Coba lagi sebentar.',
            ], 429);
        }

        try {
            // ✅ Cooldown per nomor
            $cooldownMinutes = (int) config('whatsapp.cooldown_minutes', 10);

            $recent = PenerimaSurvei::where('no_whatsapp', $phone)
                ->where(function ($q) {
                    // pakai last_sent_at kalau ada, kalau tidak pakai tanggal_kirim
                    if (Schema::hasColumn('penerima_survei', 'last_sent_at')) {
                        $q->whereNotNull('last_sent_at');
                    } else {
                        $q->whereNotNull('tanggal_kirim');
                    }
                })
                ->where(function ($q) use ($cooldownMinutes) {
                    if (Schema::hasColumn('penerima_survei', 'last_sent_at')) {
                        $q->where('last_sent_at', '>=', now()->subMinutes($cooldownMinutes));
                    } else {
                        $q->where('tanggal_kirim', '>=', now()->subMinutes($cooldownMinutes));
                    }
                })
                ->exists();

            if ($recent) {
                return response()->json([
                    'ok' => false,
                    'message' => "Nomor ini baru saja dikirimi. Coba lagi {$cooldownMinutes} menit lagi.",
                ], 429);
            }

            // ✅ Rate limit global
            $perMinute = (int) config('whatsapp.quota_per_minute', 12);
            $perHour   = (int) config('whatsapp.quota_per_hour', 120);

            if (RateLimiter::tooManyAttempts('wa:minute', $perMinute)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Terlalu banyak pengiriman per menit. Coba lagi sebentar.',
                ], 429);
            }

            if (RateLimiter::tooManyAttempts('wa:hour', $perHour)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Kuota pengiriman per jam habis. Coba lagi nanti.',
                ], 429);
            }

            RateLimiter::hit('wa:minute', 60);
            RateLimiter::hit('wa:hour', 3600);

            // Token unik untuk link survei
            $token = Str::random(32);

            // Route survei kamu: masyarakat.survei -> GET /survei
            // Akan jadi /survei?token=xxx
            $link = route('masyarakat.survei', ['token' => $token]);

            // Pesan + opt-out (mengurangi report)
            $message =
                "Halo {$data['name']}!\n" .
                "Mohon bantu isi survei kepuasan layanan \"{$layanan->nama_layanan}\".\n" .
                "Link: {$link}\n" .
                "Terima kasih 🙏\n\n" .
                "Jika tidak berkenan menerima pesan ini, balas: STOP";

            // Simpan penerima dulu
            $penerima = PenerimaSurvei::create([
                'nama'        => $data['name'],
                'no_whatsapp' => $phone,
                'id_layanan'  => $layanan->id_layanan,
                'token'       => $token,
                'status'      => 'not_filled',
                'send_status' => 'pending',
            ]);

            // delay kecil random di server (opsional) biar tidak terlalu "robot instan"
            usleep(random_int(200, 900) * 1000); // 0.2 - 0.9 detik

            // Kirim via Fonnte
            $result = $fonnte->sendMessage($phone, $message);

            if ($result['ok']) {
                $penerima->update([
                    'send_status'   => 'sent',
                    'status'        => 'sent',
                    'tanggal_kirim' => now(),
                    'last_sent_at'  => now(),
                    'last_error'    => null,
                ]);

                return response()->json([
                    'ok' => true,
                    'message' => 'Penerima tersimpan dan pesan WhatsApp berhasil dikirim.',
                    'recipient' => [
                        'name' => $penerima->nama,
                        'wa' => $penerima->no_whatsapp,
                        'service' => $layanan->nama_layanan,
                        'sent_at' => now()->format('Y-m-d H:i'),
                        'status' => 'sent',
                        'filled_at' => null,
                    ],
                ]);
            }

            // gagal kirim
            $penerima->update([
                'send_status' => 'failed',
                'last_error'  => $result['message'] ?? 'Unknown error',
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Penerima tersimpan, tapi gagal mengirim WhatsApp: ' . ($result['message'] ?? '-'),
            ], 500);

        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Normalisasi nomor:
     * - hapus karakter non-digit
     * - 08xxx -> 628xxx
     */
    private function normalizePhone(string $phone): string
    {
        $p = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($p, '08')) {
            $p = '62' . substr($p, 1);
        }

        return $p;
    }
}