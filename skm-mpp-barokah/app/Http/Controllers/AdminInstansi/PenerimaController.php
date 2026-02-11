<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use App\Models\PenerimaSurvei;
use App\Models\Layanan;
use App\Services\FonnteService;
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

    public function storeAjax(Request $request, FonnteService $fonnte)
{
    $data = $request->validate([
        'name'    => ['required', 'string', 'max:100'],
        'wa'      => ['required', 'string', 'max:20'],
        'service' => ['required', 'exists:layanan,id_layanan'],
    ]);

    $phone = $this->normalizePhone($data['wa']);

    $layanan = Layanan::where('id_layanan', $data['service'])->firstOrFail();

    // Token unik
    $token = Str::random(32);
    $link  = route('masyarakat.survei', ['token' => $token]);

    $message = "Halo! Kami mengundang Anda untuk mengisi survei kepuasan layanan \"{$layanan->nama_layanan}\" yang baru saja Anda terima.\n"
             . "Klik link berikut: {$link}\n"
             . "Terima kasih! 🙏";

    // Simpan penerima
    $penerima = PenerimaSurvei::create([
        'nama'        => $data['name'],
        'no_whatsapp' => $phone,
        'id_layanan'  => $layanan->id_layanan,
        'token'       => $token,
        'status'      => 'not_filled',
    ]);

    // Kirim WA
    $result = $fonnte->sendMessage($phone, $message);

    if (!$result['ok']) {
        return response()->json([
            'ok' => false,
            'message' => 'Data tersimpan, tapi pengiriman WhatsApp gagal.',
            'debug' => $result['body'],
        ], 422);
    }

    // Update status jika sukses
    $penerima->update([
        'status'        => 'sent',
        'tanggal_kirim' => now(),
    ]);

    return response()->json([
        'ok' => true,
        'message' => 'Penerima tersimpan & pesan WhatsApp terkirim.',
        'recipient' => [
            'name'      => $penerima->nama,
            'wa'        => $penerima->no_whatsapp,
            'service'   => $layanan->nama_layanan,
            'sent_at'   => $penerima->tanggal_kirim?->format('Y-m-d H:i'),
            'status'    => $penerima->status,
            'filled_at' => $penerima->tanggal_isi?->format('Y-m-d H:i'),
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