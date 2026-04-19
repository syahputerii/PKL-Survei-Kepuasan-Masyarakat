<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsappJob;
use App\Models\Instansi;
use App\Models\Layanan;
use App\Models\PenerimaSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PenerimaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('admin_instansi')->user();

        if (!$user || !$user->id_instansi) {
            abort(403, 'Instansi admin tidak ditemukan.');
        }

        $idInstansi = $user->id_instansi;

        $instansi = Instansi::find($idInstansi);

        if (!$instansi) {
            abort(403, 'Data instansi tidak ditemukan.');
        }

        $isInstansiAktif = strtolower((string) ($instansi->status ?? '')) === 'aktif';

        $services = Layanan::where('id_instansi', $idInstansi)
            ->orderBy('nama_layanan')
            ->get(['id_layanan', 'nama_layanan']);

        $request->validate([
            'status'     => ['nullable', 'string'],
            'start_date' => ['nullable', 'date', 'before_or_equal:today'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
        ], [
            'start_date.date'              => 'Tanggal mulai tidak valid.',
            'start_date.before_or_equal'   => 'Tanggal mulai tidak boleh melebihi hari ini.',
            'end_date.date'                => 'Tanggal akhir tidak valid.',
            'end_date.after_or_equal'      => 'Rentang tanggal tidak valid. Tanggal akhir harus sama atau setelah tanggal mulai.',
            'end_date.before_or_equal'     => 'Tanggal akhir tidak boleh melebihi hari ini.',
        ]);

        $query = PenerimaSurvei::query()
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->select('penerima_survei.*');

        $hasAnyFilter =
            $request->filled('status') ||
            $request->filled('start_date') ||
            $request->filled('end_date');

        if ($hasAnyFilter) {
            $request->validate([
                'start_date' => ['required', 'date', 'before_or_equal:today'],
                'end_date'   => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            ], [
                'start_date.required'        => 'Tanggal mulai wajib diisi.',
                'start_date.date'            => 'Tanggal mulai tidak valid.',
                'start_date.before_or_equal' => 'Tanggal mulai tidak boleh melebihi hari ini.',
                'end_date.required'          => 'Tanggal akhir wajib diisi.',
                'end_date.date'              => 'Tanggal akhir tidak valid.',
                'end_date.after_or_equal'    => 'Rentang tanggal tidak valid. Tanggal akhir harus sama atau setelah tanggal mulai.',
                'end_date.before_or_equal'   => 'Tanggal akhir tidak boleh melebihi hari ini.',
            ]);

            if ($request->filled('status') && $request->status !== 'Semua') {
                $status = $request->status;

                if (in_array($status, ['queued', 'sending', 'failed'], true)) {
                    $query->where('penerima_survei.send_status', $status);
                } else {
                    $query->where('penerima_survei.status', $status);
                }
            }

            $query->whereDate('penerima_survei.created_at', '>=', $request->start_date);
            $query->whereDate('penerima_survei.created_at', '<=', $request->end_date);
        }

        $rows = $query->latest('penerima_survei.id_penerima')->get();

        $summary = [
            'sent' => PenerimaSurvei::join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
                ->where('layanan.id_instansi', $idInstansi)
                ->where('penerima_survei.send_status', 'sent')
                ->count(),

            'not_filled' => PenerimaSurvei::join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
                ->where('layanan.id_instansi', $idInstansi)
                ->where('penerima_survei.send_status', 'sent')
                ->where('penerima_survei.status', 'not_filled')
                ->count(),

            'filled' => PenerimaSurvei::join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
                ->where('layanan.id_instansi', $idInstansi)
                ->where('penerima_survei.status', 'filled')
                ->count(),
        ];

        $recipients = $rows->map(function ($p) {
            $serviceName = Layanan::where('id_layanan', $p->id_layanan)->value('nama_layanan');

            return [
                'id'          => $p->id_penerima,
                'name'        => $p->nama,
                'wa'          => $p->no_whatsapp,
                'service'     => $serviceName ?? '-',
                'sent_at'     => $p->tanggal_kirim ? $p->tanggal_kirim->format('Y-m-d') : null,
                'status'      => $this->resolveDisplayStatus($p),
                'filled_at'   => $p->tanggal_isi ? $p->tanggal_isi->format('Y-m-d') : null,
                'send_status' => $p->send_status,
                'last_error'  => $p->last_error,
            ];
        });

        $exampleSurveyUrl = url('/survei?token=contoh-token');

        return view('admin-instansi.penerima', compact(
            'services',
            'recipients',
            'summary',
            'exampleSurveyUrl',
            'isInstansiAktif'
        ));
    }

    public function store(Request $request)
    {
        $resp = $this->storeAjax($request);
        $data = $resp->getData(true);

        if (!($data['ok'] ?? false)) {
            return back()
                ->withErrors(['wa' => $data['message'] ?? 'Gagal memproses pengiriman.'])
                ->withInput();
        }

        return redirect()
            ->route('admin-instansi.penerima')
            ->with('success', $data['message'] ?? 'Berhasil.');
    }

    public function storeAjax(Request $request)
    {
        $user = Auth::guard('admin_instansi')->user();

        if (!$user || !$user->id_instansi) {
            return response()->json([
                'ok' => false,
                'message' => 'Instansi admin tidak ditemukan.',
            ], 403);
        }

        $idInstansi = $user->id_instansi;

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'wa'      => ['required', 'string', 'max:20', 'regex:/^62[0-9]{8,15}$/'],
            'service' => ['required', 'integer'],
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'wa.required'      => 'Nomor WhatsApp wajib diisi.',
            'wa.regex'         => 'Format nomor WhatsApp tidak valid. Gunakan format 62xxxxxxxxxx.',
            'service.required' => 'Jenis layanan wajib dipilih.',
        ]);

        $phone = $data['wa'];

        $layanan = Layanan::where('id_layanan', $data['service'])
            ->where('id_instansi', $idInstansi)
            ->first();

        if (!$layanan) {
            return response()->json([
                'ok' => false,
                'message' => 'Layanan tidak valid untuk instansi Anda.',
            ], 422);
        }

        $lock = Cache::lock("wa:lock:{$phone}", 20);

        if (!$lock->get()) {
            return response()->json([
                'ok' => false,
                'message' => 'Permintaan untuk nomor ini sedang diproses. Coba lagi sebentar.',
            ], 429);
        }

        try {
            $cooldownMinutes = (int) config('whatsapp.cooldown_minutes', 10);

            $recent = PenerimaSurvei::where('no_whatsapp', $phone)
                ->whereNotNull('last_sent_at')
                ->where('last_sent_at', '>=', now()->subMinutes($cooldownMinutes))
                ->exists();

            if ($recent) {
                return response()->json([
                    'ok' => false,
                    'message' => "Nomor ini baru saja dikirimi. Coba lagi {$cooldownMinutes} menit lagi.",
                ], 429);
            }

            $perMinute = (int) config('whatsapp.quota_per_minute', 6);
            $perHour   = (int) config('whatsapp.quota_per_hour', 40);

            if (RateLimiter::tooManyAttempts('wa:minute', $perMinute)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Terlalu banyak permintaan pengiriman per menit. Coba lagi sebentar.',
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

            $token = Str::random(32);

            $penerima = PenerimaSurvei::create([
                'nama'        => $data['name'],
                'no_whatsapp' => $phone,
                'id_layanan'  => $layanan->id_layanan,
                'token'       => $token,
                'status'      => 'not_filled',
                'send_status' => 'queued',
                'last_error'  => null,
            ]);

            SendWhatsappJob::dispatch($penerima->id_penerima)->onQueue('whatsapp');

            return response()->json([
                'ok' => true,
                'message' => 'Penerima tersimpan dan pesan masuk antrean pengiriman.',
                'recipient' => [
                    'id'        => $penerima->id_penerima,
                    'name'      => $penerima->nama,
                    'wa'        => $penerima->no_whatsapp,
                    'service'   => $layanan->nama_layanan,
                    'sent_at'   => null,
                    'status'    => 'queued',
                    'filled_at' => null,
                ],
            ]);
        } finally {
            optional($lock)->release();
        }
    }

    private function resolveDisplayStatus(PenerimaSurvei $p): string
    {
        if ($p->status === 'filled') {
            return 'filled';
        }

        if ($p->send_status === 'queued') {
            return 'queued';
        }

        if ($p->send_status === 'sending') {
            return 'sending';
        }

        if ($p->send_status === 'failed') {
            return 'failed';
        }

        if ($p->send_status === 'sent' && $p->status === 'not_filled') {
            return 'not_filled';
        }

        if ($p->send_status === 'sent') {
            return 'sent';
        }

        return $p->status ?? 'queued';
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone);
    }
}