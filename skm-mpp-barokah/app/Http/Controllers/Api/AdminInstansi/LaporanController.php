<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use App\Exports\LaporanLengkapExport;

class LaporanController extends Controller
{
    protected function getAdminInstansi()
    {
        return Auth::guard('admin_instansi')->user();
    }

    protected function getDateRange(Request $request): array
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date'],
        ]);

        return [
            $request->query('start_date'),
            $request->query('end_date'),
        ];
    }

    protected function applyDateFilter($query, string $column, ?string $start, ?string $end)
    {
        if ($start && $end) {
            $query->whereBetween($column, [
                $start . ' 00:00:00',
                $end . ' 23:59:59',
            ]);
        } elseif ($start) {
            $query->where($column, '>=', $start . ' 00:00:00');
        } elseif ($end) {
            $query->where($column, '<=', $end . ' 23:59:59');
        }

        return $query;
    }

    protected function getIkmCategory(float $avgIkm): string
    {
        if ($avgIkm >= 88.31) {
            return 'Sangat Baik';
        }

        if ($avgIkm >= 76.61) {
            return 'Baik';
        }

        if ($avgIkm >= 65.00) {
            return 'Kurang Baik';
        }

        if ($avgIkm > 0) {
            return 'Tidak Baik';
        }

        return 'Belum ada data';
    }

    protected function getPeriodLabel(?string $start, ?string $end): string
    {
        if ($start && $end) {
            return $start . ' s/d ' . $end;
        }

        if ($start) {
            return 'Mulai ' . $start;
        }

        if ($end) {
            return 'Sampai ' . $end;
        }

        return 'Semua periode';
    }

    protected function baseSurveyQuery(int $idInstansi, ?string $start, ?string $end)
    {
        $query = DB::table('survei')
            ->where('survei.id_instansi', $idInstansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($query, 'survei.created_at', $start, $end);

        return $query;
    }

    protected function getSummaryData(int $idInstansi, ?string $start, ?string $end): array
    {
        $baseSurvei = $this->baseSurveyQuery($idInstansi, $start, $end);

        // Total semua survei valid yang masuk
        $totalRespondents = (clone $baseSurvei)->count();

        $avgBintang = (clone $baseSurvei)
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->avg('jawaban.nilai_bintang');

        $avgIkm = $avgBintang ? round($avgBintang * 20, 2) : 0;

        // Total undangan WhatsApp yang benar-benar berhasil dikirim
        $sentCountQuery = DB::table('penerima_survei')
            ->join('layanan', 'layanan.id_layanan', '=', 'penerima_survei.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->where('penerima_survei.send_status', 'sent');

        $this->applyDateFilter($sentCountQuery, 'penerima_survei.tanggal_kirim', $start, $end);

        $sentCount = $sentCountQuery->count();

        // Total undangan WhatsApp yang sudah mengisi
        $filledCountQuery = DB::table('penerima_survei')
            ->join('layanan', 'layanan.id_layanan', '=', 'penerima_survei.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->where('penerima_survei.status', 'filled');

        $this->applyDateFilter($filledCountQuery, 'penerima_survei.tanggal_isi', $start, $end);

        $filledCount = $filledCountQuery->count();

        $responseRate = $sentCount > 0
            ? round(($filledCount / $sentCount) * 100, 1)
            : 0;

        return [
            'message' => 'OK',
            'total_respondents' => $totalRespondents,
            'avg_ikm' => $avgIkm,
            'period' => $this->getPeriodLabel($start, $end),
            'category' => $this->getIkmCategory($avgIkm),
            'response_rate' => $responseRate,
            'sent_count' => $sentCount,
        ];
    }

    protected function buildRespondentQuery(int $idInstansi, ?string $start, ?string $end, ?string $search = null)
    {
        $query = DB::table('survei')
            ->join('responden', 'responden.id_responden', '=', 'survei.id_responden')
            ->leftJoin('layanan', 'layanan.id_layanan', '=', 'survei.id_layanan')
            ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->where('survei.id_instansi', $idInstansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($query, 'survei.created_at', $start, $end);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('responden.nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('responden.alamat', 'like', "%{$search}%")
                    ->orWhere('layanan.nama_layanan', 'like', "%{$search}%");
            });
        }

        return $query
            ->selectRaw('
                survei.id_survei,
                MAX(survei.created_at) as created_at,
                MAX(responden.nama_lengkap) as nama,
                MAX(responden.usia) as usia,
                MAX(responden.jenis_kelamin) as jenis_kelamin,
                MAX(responden.pekerjaan) as pekerjaan,
                MAX(responden.pendidikan_terakhir) as pendidikan,
                MAX(responden.alamat) as alamat,
                MAX(layanan.nama_layanan) as nama_layanan,
                ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) as nilai_ikm
            ')
            ->groupBy('survei.id_survei');
    }

    protected function getRespondentRows(int $idInstansi, ?string $start, ?string $end, ?string $search = null)
    {
        return $this->buildRespondentQuery($idInstansi, $start, $end, $search)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($row) {
                return [
                    'id_survei'      => $row->id_survei,
                    'created_at'     => $row->created_at,
                    'nama'           => $row->nama,
                    'usia'           => $row->usia,
                    'jenis_kelamin'  => $row->jenis_kelamin,
                    'pekerjaan'      => $row->pekerjaan,
                    'pendidikan'     => $row->pendidikan,
                    'alamat'         => $row->alamat,
                    'nama_layanan'   => $row->nama_layanan,
                    'nilai_ikm'      => number_format((float) ($row->nilai_ikm ?? 0), 2, '.', ''),
                ];
            })
            ->toArray();
    }

    public function summary(Request $request)
    {
        $admin = $this->getAdminInstansi();

        if (!$admin || !$admin->id_instansi) {
            return response()->json([
                'message' => 'Instansi admin tidak ditemukan.',
            ], 403);
        }

        [$start, $end] = $this->getDateRange($request);

        return response()->json(
            $this->getSummaryData($admin->id_instansi, $start, $end)
        );
    }

    public function chartByService(Request $request)
    {
        $admin = $this->getAdminInstansi();

        if (!$admin || !$admin->id_instansi) {
            return response()->json([
                'message' => 'Instansi admin tidak ditemukan.',
            ], 403);
        }

        [$start, $end] = $this->getDateRange($request);

        $rows = DB::table('survei')
            ->join('layanan', 'layanan.id_layanan', '=', 'survei.id_layanan')
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->where('survei.id_instansi', $admin->id_instansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($rows, 'survei.created_at', $start, $end);

        $rows = $rows
            ->selectRaw('layanan.nama_layanan, ROUND(AVG(jawaban.nilai_bintang) * 20, 2) as nilai')
            ->groupBy('layanan.nama_layanan')
            ->orderByDesc('nilai')
            ->get();

        return response()->json([
            'message' => 'OK',
            'labels' => $rows->pluck('nama_layanan'),
            'values' => $rows->pluck('nilai'),
        ]);
    }

    public function satisfactionDistribution(Request $request)
    {
        $admin = $this->getAdminInstansi();

        if (!$admin || !$admin->id_instansi) {
            return response()->json([
                'message' => 'Instansi admin tidak ditemukan.',
            ], 403);
        }

        [$start, $end] = $this->getDateRange($request);

        $rows = DB::table('survei')
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->where('survei.id_instansi', $admin->id_instansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($rows, 'survei.created_at', $start, $end);

        $rows = $rows
            ->select('jawaban.nilai_bintang', DB::raw('COUNT(*) as total'))
            ->groupBy('jawaban.nilai_bintang')
            ->pluck('total', 'jawaban.nilai_bintang');

        $map = [
            4 => 'Sangat Puas',
            3 => 'Puas',
            2 => 'Cukup',
            1 => 'Kurang Puas',
        ];

        $labels = [];
        $values = [];

        foreach ($map as $nilai => $label) {
            $labels[] = $label;
            $values[] = (int) ($rows[$nilai] ?? 0);
        }

        return response()->json([
            'message' => 'OK',
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    public function respondents(Request $request)
    {
        try {
            $admin = $this->getAdminInstansi();

            if (!$admin || !$admin->id_instansi) {
                return response()->json([
                    'message' => 'Instansi admin tidak ditemukan.',
                ], 403);
            }

            [$start, $end] = $this->getDateRange($request);
            $search = $request->query('search');

            $rows = $this->buildRespondentQuery($admin->id_instansi, $start, $end, $search)
                ->orderByDesc('created_at')
                ->paginate(10);

            $rows->getCollection()->transform(function ($row) {
                $row->nilai_ikm = number_format((float) ($row->nilai_ikm ?? 0), 2, '.', '');
                return $row;
            });

            return response()->json($rows);
        } catch (\Throwable $e) {
            \Log::error('Laporan respondents error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memuat data responden.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function respondentDetail(Request $request, $id)
    {
        try {
            $admin = $this->getAdminInstansi();

            if (!$admin || !$admin->id_instansi) {
                return response()->json([
                    'message' => 'Instansi admin tidak ditemukan.',
                ], 403);
            }

            $survey = DB::table('survei')
                ->join('responden', 'responden.id_responden', '=', 'survei.id_responden')
                ->leftJoin('layanan', 'layanan.id_layanan', '=', 'survei.id_layanan')
                ->where('survei.id_instansi', $admin->id_instansi)
                ->where('survei.id_survei', $id)
                ->select([
                    'survei.id_survei',
                    'survei.created_at',
                    'survei.id_responden',
                    'survei.kritik',
                    'survei.saran',
                    'responden.nama_lengkap as nama',
                    'responden.usia',
                    'responden.jenis_kelamin',
                    'responden.pekerjaan',
                    'responden.pendidikan_terakhir as pendidikan',
                    'responden.alamat',
                    'layanan.nama_layanan',
                ])
                ->first();

            if (!$survey) {
                return response()->json([
                    'message' => 'Data survei tidak ditemukan.',
                ], 404);
            }

            $answers = DB::table('jawaban')
                ->leftJoin('pertanyaan', 'pertanyaan.id_pertanyaan', '=', 'jawaban.id_pertanyaan')
                ->where('jawaban.id_survei', $id)
                ->select([
                    'jawaban.id_jawaban',
                    'jawaban.nilai_bintang',
                    'pertanyaan.teks_pertanyaan as pertanyaan',
                ])
                ->get()
                ->map(function ($item) {
                    return [
                        'id_jawaban'    => $item->id_jawaban,
                        'nilai_bintang' => $item->nilai_bintang,
                        'pertanyaan'    => $item->pertanyaan,
                        'jawaban_teks'  => null,
                    ];
                })
                ->values();

            return response()->json([
                'message' => 'OK',
                'data' => [
                    'survey' => [
                        'id_survei'      => $survey->id_survei,
                        'created_at'     => $survey->created_at,
                        'id_responden'   => $survey->id_responden,
                        'kritik'         => $survey->kritik,
                        'saran'          => $survey->saran,
                        'kritik_saran'   => trim(($survey->kritik ?? '') . ' | ' . ($survey->saran ?? '')) ?: '-',
                        'nama'           => $survey->nama,
                        'usia'           => $survey->usia,
                        'jenis_kelamin'  => $survey->jenis_kelamin,
                        'pekerjaan'      => $survey->pekerjaan,
                        'pendidikan'     => $survey->pendidikan,
                        'alamat'         => $survey->alamat,
                        'nama_layanan'   => $survey->nama_layanan,
                    ],
                    'answers' => $answers,
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Laporan respondentDetail error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
                'id'      => $id,
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memuat detail jawaban.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function export(Request $request)
    {
        $request->validate([
            'format'     => ['required', 'in:pdf,xlsx,csv'],
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
        ], [
            'format.required'            => 'Format file wajib dipilih.',
            'format.in'                  => 'Format file tidak valid.',
            'start_date.required'        => 'Tanggal awal wajib diisi.',
            'start_date.date'            => 'Tanggal awal tidak valid.',
            'start_date.before_or_equal' => 'Tanggal awal tidak boleh melebihi hari ini.',
            'end_date.required'          => 'Tanggal akhir wajib diisi.',
            'end_date.date'              => 'Tanggal akhir tidak valid.',
            'end_date.after_or_equal'    => 'Rentang tanggal tidak valid. Tanggal akhir harus sama atau setelah tanggal awal.',
            'end_date.before_or_equal'   => 'Tanggal akhir tidak boleh melebihi hari ini.',
        ]);

        $admin = $this->getAdminInstansi();

        if (!$admin || !$admin->id_instansi) {
            abort(403, 'Instansi admin tidak ditemukan.');
        }

        [$start, $end] = $this->getDateRange($request);
        $format = $request->query('format');

        $kpi = $this->getSummaryData($admin->id_instansi, $start, $end);
        $respondents = $this->getRespondentRows($admin->id_instansi, $start, $end);

        $instansiNama = optional($admin->instansi)->nama_instansi
            ?? optional($admin->instansi)->nama
            ?? 'Instansi';

        $chartByService = DB::table('survei')
            ->join('layanan', 'layanan.id_layanan', '=', 'survei.id_layanan')
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->where('survei.id_instansi', $admin->id_instansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($chartByService, 'survei.created_at', $start, $end);

        $chartByService = $chartByService
            ->selectRaw('layanan.nama_layanan, ROUND(AVG(jawaban.nilai_bintang) * 20, 2) as nilai')
            ->groupBy('layanan.nama_layanan')
            ->orderByDesc('nilai')
            ->get();

        $distribution = DB::table('survei')
            ->join('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->where('survei.id_instansi', $admin->id_instansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($distribution, 'survei.created_at', $start, $end);

        $distribution = $distribution
            ->select('jawaban.nilai_bintang', DB::raw('COUNT(*) as total'))
            ->groupBy('jawaban.nilai_bintang')
            ->pluck('total', 'jawaban.nilai_bintang');

        $distributionLabels = [
            4 => 'Sangat Puas',
            3 => 'Puas',
            2 => 'Cukup',
            1 => 'Kurang Puas',
        ];

        $distributionRows = [];
        foreach ($distributionLabels as $nilai => $label) {
            $distributionRows[] = [
                'label' => $label,
                'total' => (int) ($distribution[$nilai] ?? 0),
            ];
        }

        $surveyDetailsQuery = DB::table('survei')
            ->join('responden', 'responden.id_responden', '=', 'survei.id_responden')
            ->leftJoin('layanan', 'layanan.id_layanan', '=', 'survei.id_layanan')
            ->where('survei.id_instansi', $admin->id_instansi)
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($surveyDetailsQuery, 'survei.created_at', $start, $end);

        $surveyDetails = $surveyDetailsQuery
            ->select([
                'survei.id_survei',
                'survei.created_at',
                'survei.kritik',
                'survei.saran',
                'responden.nama_lengkap as nama',
                'responden.usia',
                'responden.jenis_kelamin',
                'responden.pekerjaan',
                'responden.pendidikan_terakhir as pendidikan',
                'responden.alamat',
                'layanan.nama_layanan',
            ])
            ->orderByDesc('survei.created_at')
            ->get()
            ->map(function ($survey) {
                $answers = DB::table('jawaban')
                    ->leftJoin('pertanyaan', 'pertanyaan.id_pertanyaan', '=', 'jawaban.id_pertanyaan')
                    ->where('jawaban.id_survei', $survey->id_survei)
                    ->select([
                        'pertanyaan.teks_pertanyaan as pertanyaan',
                        'jawaban.nilai_bintang',
                    ])
                    ->get();

                return [
                    'id_survei'      => $survey->id_survei,
                    'created_at'     => $survey->created_at,
                    'nama'           => $survey->nama,
                    'usia'           => $survey->usia,
                    'jenis_kelamin'  => $survey->jenis_kelamin,
                    'pekerjaan'      => $survey->pekerjaan,
                    'pendidikan'     => $survey->pendidikan,
                    'alamat'         => $survey->alamat,
                    'nama_layanan'   => $survey->nama_layanan,
                    'kritik'         => $survey->kritik,
                    'saran'          => $survey->saran,
                    'answers'        => $answers,
                ];
            })
            ->toArray();

        $data = [
            'judul'            => 'Laporan Survei Kepuasan Masyarakat',
            'instansi'         => $instansiNama,
            'periode'          => $this->getPeriodLabel($start, $end),
            'tahun'            => now()->format('Y'),
            'dicetak_pada'     => now()->format('d-m-Y H:i'),
            'kpi'              => $kpi,
            'chartByService'   => $chartByService,
            'distributionRows' => $distributionRows,
            'respondents'      => $respondents,
            'surveyDetails'    => $surveyDetails,
        ];

        $filename = 'laporan_' . now()->format('Ymd_His');

        if ($format === 'pdf') {
            return Pdf::loadView('admin-instansi.laporan-pdf', $data)
                ->setPaper('a4', 'portrait')
                ->download($filename . '.pdf');
        }

        $ringkasanSheet = [
            ['Judul Laporan', 'Laporan Survei Kepuasan Masyarakat'],
            ['Nama Instansi', $instansiNama],
            ['Periode', $this->getPeriodLabel($start, $end)],
            ['Tahun', now()->format('Y')],
            ['Tanggal Cetak', now()->format('d-m-Y H:i')],
            ['Total Responden', $kpi['total_respondents'] ?? 0],
            ['Rata-rata IKM', $kpi['avg_ikm'] ?? 0],
            ['Kategori', $kpi['category'] ?? '-'],
            ['Tingkat Respon', ($kpi['response_rate'] ?? 0) . '%'],
            ['Survei Dikirim', $kpi['sent_count'] ?? 0],
        ];

        $layananSheet = collect($chartByService)->map(function ($item, $index) {
            return [
                'No' => $index + 1,
                'Nama Layanan' => $item->nama_layanan ?? '-',
                'Nilai IKM' => $item->nilai ?? 0,
            ];
        })->toArray();

        $distribusiSheet = collect($distributionRows)->map(function ($item, $index) {
            return [
                'No' => $index + 1,
                'Kategori' => $item['label'] ?? '-',
                'Jumlah' => $item['total'] ?? 0,
            ];
        })->toArray();

        $respondenSheet = collect($respondents)->map(function ($row, $index) {
            return [
                'No' => $index + 1,
                'ID Survei' => $row['id_survei'] ?? '-',
                'Tanggal Isi' => $row['created_at'] ?? '-',
                'Nama' => $row['nama'] ?? '-',
                'Usia' => $row['usia'] ?? '-',
                'Jenis Kelamin' => $row['jenis_kelamin'] ?? '-',
                'Pekerjaan' => $row['pekerjaan'] ?? '-',
                'Pendidikan' => $row['pendidikan'] ?? '-',
                'Alamat' => $row['alamat'] ?? '-',
                'Layanan' => $row['nama_layanan'] ?? '-',
                'Nilai IKM' => $row['nilai_ikm'] ?? '0.00',
            ];
        })->toArray();

        $detailSurveiSheet = collect($surveyDetails)->map(function ($row, $index) {
            return [
                'No' => $index + 1,
                'ID Survei' => $row['id_survei'] ?? '-',
                'Tanggal Isi' => $row['created_at'] ?? '-',
                'Nama' => $row['nama'] ?? '-',
                'Usia' => $row['usia'] ?? '-',
                'Jenis Kelamin' => $row['jenis_kelamin'] ?? '-',
                'Pekerjaan' => $row['pekerjaan'] ?? '-',
                'Pendidikan' => $row['pendidikan'] ?? '-',
                'Alamat' => $row['alamat'] ?? '-',
                'Layanan' => $row['nama_layanan'] ?? '-',
                'Kritik' => $row['kritik'] ?? '-',
                'Saran' => $row['saran'] ?? '-',
            ];
        })->toArray();

        $jawabanSheet = [];
        foreach ($surveyDetails as $detail) {
            foreach (($detail['answers'] ?? []) as $aIndex => $answer) {
                $jawabanSheet[] = [
                    'No' => count($jawabanSheet) + 1,
                    'ID Survei' => $detail['id_survei'] ?? '-',
                    'Nama Responden' => $detail['nama'] ?? '-',
                    'Layanan' => $detail['nama_layanan'] ?? '-',
                    'No Pertanyaan' => $aIndex + 1,
                    'Pertanyaan' => $answer->pertanyaan ?? '-',
                    'Nilai' => $answer->nilai_bintang ?? '-',
                    'Tanggal Isi' => $detail['created_at'] ?? '-',
                ];
            }
        }

        if ($format === 'csv') {
            $rows = [];

            $rows[] = [
                'No',
                'ID Survei',
                'Tanggal Isi',
                'Nama',
                'Usia',
                'Jenis Kelamin',
                'Pekerjaan',
                'Pendidikan',
                'Alamat',
                'Layanan',
                'Nilai IKM',
                'Nama Instansi',
                'Periode',
                'Total Responden',
                'Rata-rata IKM',
                'Kategori',
                'Tingkat Respon',
                'Survei Dikirim',
                'Tanggal Cetak',
            ];

            foreach ($respondents as $index => $row) {
                $rows[] = [
                    $index + 1,
                    $row['id_survei'] ?? '-',
                    $row['created_at'] ?? '-',
                    $row['nama'] ?? '-',
                    $row['usia'] ?? '-',
                    $row['jenis_kelamin'] ?? '-',
                    $row['pekerjaan'] ?? '-',
                    $row['pendidikan'] ?? '-',
                    $row['alamat'] ?? '-',
                    $row['nama_layanan'] ?? '-',
                    $row['nilai_ikm'] ?? '0.00',
                    $instansiNama,
                    $this->getPeriodLabel($start, $end),
                    $kpi['total_respondents'] ?? 0,
                    $kpi['avg_ikm'] ?? 0,
                    $kpi['category'] ?? '-',
                    ($kpi['response_rate'] ?? 0) . '%',
                    $kpi['sent_count'] ?? 0,
                    now()->format('d-m-Y H:i'),
                ];
            }

            return Excel::download(new class($rows) implements FromArray {
                public function __construct(private array $rows) {}

                public function array(): array
                {
                    return $this->rows;
                }
            }, $filename . '.csv');
        }

        $excelData = [
            'ringkasan' => $ringkasanSheet,
            'layanan' => $layananSheet,
            'distribusi' => $distribusiSheet,
            'responden' => $respondenSheet,
            'detail_survei' => $detailSurveiSheet,
            'jawaban' => $jawabanSheet,
        ];

        return Excel::download(
            new LaporanLengkapExport($excelData),
            $filename . '.xlsx'
        );
    }
}