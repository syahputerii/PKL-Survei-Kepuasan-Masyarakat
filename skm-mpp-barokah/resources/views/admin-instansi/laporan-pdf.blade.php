<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        .page {
            padding: 18px 20px;
        }

        .page-break {
            page-break-after: always;
        }

        .cover {
            text-align: center;
            padding: 0;
        }

        .cover-header {
            background: #1d4ed8;
            color: #ffffff;
            padding: 28px 20px 22px;
        }

        .cover-header h1 {
            font-size: 24px;
            margin: 14px 0 8px;
        }

        .cover-header h2 {
            font-size: 14px;
            margin: 0;
            font-weight: normal;
        }

        .logo-img {
            display: block;
            margin: 0 auto 12px;
            max-width: 120px;
            max-height: 86px;
            width: auto;
            height: auto;
        }

        .logo-box {
            width: 82px;
            height: 82px;
            margin: 0 auto 10px;
            border: 2px solid #dbeafe;
            border-radius: 50%;
            line-height: 82px;
            font-size: 12px;
            color: #dbeafe;
        }

        .cover-body {
            padding: 34px 40px;
        }

        .meta-card {
            border: 1px solid #dbeafe;
            background: #f8fbff;
            border-radius: 10px;
            padding: 14px 16px;
            width: 82%;
            margin: 0 auto;
        }

        .meta-card table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-card td {
            border: none;
            padding: 6px 0;
            font-size: 11px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            background: #e0ecff;
            border-left: 6px solid #2563eb;
            padding: 6px 8px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sub-title {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 8px 0 4px;
        }

        .narrative {
            line-height: 1.7;
            text-align: justify;
            margin-top: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin-bottom: 10px;
        }

        .kpi-table td {
            border: none;
            vertical-align: top;
        }

        .kpi-box {
            border-radius: 10px;
            padding: 12px;
            min-height: 78px;
            color: #0f172a;
        }

        .kpi-blue {
            background: #dbeafe;
            border: 1px solid #93c5fd;
        }

        .kpi-green {
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .kpi-yellow {
            background: #fef3c7;
            border: 1px solid #fcd34d;
        }

        .kpi-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 6px;
        }

        .kpi-value {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .kpi-foot {
            font-size: 9px;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 4px 5px;
            vertical-align: top;
            word-break: break-word;
        }

        th {
            background: #2563eb;
            color: #ffffff;
            text-align: center;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .small {
            font-size: 8px;
        }

        .compact-table th,
        .compact-table td {
            font-size: 8px;
            padding: 3px 4px;
        }

        .answers-matrix-table th,
        .answers-matrix-table td {
            font-size: 7px;
            padding: 2px 3px;
            text-align: center;
            vertical-align: middle;
        }

        .answers-matrix-table td:nth-child(2),
        .answers-matrix-table td:nth-child(3) {
            text-align: left;
        }

        .footer-note {
            margin-top: 12px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }

        .highlight {
            color: #1d4ed8;
            font-weight: bold;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('img/logo-dpmptsp.png');
        $logoBase64 = null;

        if (file_exists($logoPath)) {
            $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
        }

        $surveyCollection = collect($surveyDetails ?? []);

        // Ambil seluruh pertanyaan unik
        $allQuestions = $surveyCollection
            ->flatMap(function ($detail) {
                return collect($detail['answers'] ?? [])->map(function ($answer) {
                    return $answer->pertanyaan ?? null;
                });
            })
            ->filter()
            ->unique()
            ->values();

        // Buat mapping pertanyaan => kode Q1, Q2, dst
        $questionMap = collect();
        $questionStats = collect();

        foreach ($allQuestions as $i => $question) {
            $kode = 'Q' . ($i + 1);
            $questionMap[$question] = $kode;

            $values = collect();

            foreach ($surveyCollection as $detail) {
                foreach (collect($detail['answers'] ?? []) as $answer) {
                    if (($answer->pertanyaan ?? null) === $question) {
                        $nilai = (int) ($answer->nilai_bintang ?? 0);
                        if ($nilai > 0) {
                            $values->push($nilai);
                        }
                    }
                }
            }

            $questionStats->push([
                'kode'       => $kode,
                'pertanyaan' => $question,
                'avg'        => $values->count() ? $values->avg() : 0,
                'count_1'    => $values->filter(function ($v) { return $v == 1; })->count(),
                'count_2'    => $values->filter(function ($v) { return $v == 2; })->count(),
                'count_3'    => $values->filter(function ($v) { return $v == 3; })->count(),
                'count_4'    => $values->filter(function ($v) { return $v == 4; })->count(),
                'count_5'    => $values->filter(function ($v) { return $v == 5; })->count(),
                'total'      => $values->count(),
            ]);
        }

        // Data responden ringkas untuk lampiran jawaban
        $respondentRows = collect();

        foreach ($surveyCollection as $index => $detail) {
            $answers = collect($detail['answers'] ?? []);
            $normalizedAnswers = [];

            foreach ($questionMap as $questionText => $kode) {
                $normalizedAnswers[$kode] = '-';
            }

            foreach ($answers as $answer) {
                $questionText = $answer->pertanyaan ?? '';
                if (isset($questionMap[$questionText])) {
                    $normalizedAnswers[$questionMap[$questionText]] = $answer->nilai_bintang ?? '-';
                }
            }

            $respondentRows->push([
                'kode_responden' => 'R' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'nama'           => $detail['nama'] ?? '-',
                'usia'           => $detail['usia'] ?? '-',
                'jenis_kelamin'  => $detail['jenis_kelamin'] ?? '-',
                'pekerjaan'      => $detail['pekerjaan'] ?? '-',
                'pendidikan'     => $detail['pendidikan'] ?? '-',
                'alamat'         => $detail['alamat'] ?? '-',
                'nama_layanan'   => $detail['nama_layanan'] ?? '-',
                'tanggal'        => $detail['created_at'] ?? '-',
                'avg'            => $answers->count() ? $answers->avg('nilai_bintang') : 0,
                'answers'        => $normalizedAnswers,
                'kritik'         => $detail['kritik'] ?? '',
                'saran'          => $detail['saran'] ?? '',
            ]);
        }

        // Hanya kritik/saran yang terisi
        $filteredNotes = $respondentRows->filter(function ($row) {
            $kritik = trim((string) ($row['kritik'] ?? ''));
            $saran = trim((string) ($row['saran'] ?? ''));
            return $kritik !== '' || $saran !== '';
        })->values();
    @endphp

    {{-- COVER --}}
    <div class="page cover page-break">
        <div class="cover-header">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo">
            @else
                <div class="logo-box">LOGO</div>
            @endif

            <h1>{{ $judul }}</h1>
            <h2>ADMIN INSTANSI - {{ strtoupper($instansi) }}</h2>
        </div>

        <div class="cover-body">
            <div class="meta-card">
                <table>
                    <tr>
                        <td style="width: 35%;"><strong>Nama Instansi</strong></td>
                        <td>: {{ $instansi }}</td>
                    </tr>
                    <tr>
                        <td><strong>Periode Laporan</strong></td>
                        <td>: {{ $periode }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tahun</strong></td>
                        <td>: {{ $tahun }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Cetak</strong></td>
                        <td>: {{ $dicetak_pada }}</td>
                    </tr>
                    <tr>
                        <td><strong>Penyusun</strong></td>
                        <td>: Sistem Survei Kepuasan Masyarakat</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="page page-break">
        <div class="section-title">RINGKASAN KINERJA INSTANSI</div>

        <table class="kpi-table">
            <tr>
                <td width="33.33%">
                    <div class="kpi-box kpi-blue">
                        <div class="kpi-label">Total Responden</div>
                        <div class="kpi-value">{{ $kpi['total_respondents'] ?? 0 }}</div>
                        <div class="kpi-foot">Periode: {{ $kpi['period'] ?? '-' }}</div>
                    </div>
                </td>
                <td width="33.33%">
                    <div class="kpi-box kpi-green">
                        <div class="kpi-label">Rata-rata IKM</div>
                        <div class="kpi-value">{{ number_format($kpi['avg_ikm'] ?? 0, 2) }}</div>
                        <div class="kpi-foot">Kategori: {{ $kpi['category'] ?? '-' }}</div>
                    </div>
                </td>
                <td width="33.33%">
                    <div class="kpi-box kpi-yellow">
                        <div class="kpi-label">Tingkat Respon</div>
                        <div class="kpi-value">{{ number_format($kpi['response_rate'] ?? 0, 1) }}%</div>
                        <div class="kpi-foot">Dari {{ $kpi['sent_count'] ?? 0 }} survei dikirim</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="narrative">
            Laporan ini memuat hasil Survei Kepuasan Masyarakat untuk
            <span class="highlight">{{ $instansi }}</span>
            pada periode <span class="highlight">{{ $periode }}</span>.
            Berdasarkan hasil pengolahan data, diperoleh nilai rata-rata Indeks Kepuasan Masyarakat sebesar
            <span class="highlight">{{ number_format($kpi['avg_ikm'] ?? 0, 2) }}</span>
            dengan kategori <span class="highlight">{{ $kpi['category'] ?? '-' }}</span>.
            Jumlah responden yang berpartisipasi sebanyak
            <span class="highlight">{{ $kpi['total_respondents'] ?? 0 }}</span> responden,
            dengan tingkat respon sebesar
            <span class="highlight">{{ number_format($kpi['response_rate'] ?? 0, 1) }}%</span>.
        </div>

        <div class="sub-title">Rekap Nilai per Jenis Layanan</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">No</th>
                    <th>Nama Layanan</th>
                    <th style="width: 20%;">Nilai IKM</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chartByService as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_layanan }}</td>
                        <td class="text-center">{{ number_format($item->nilai, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="sub-title">Distribusi Tingkat Kepuasan</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">No</th>
                    <th>Kategori</th>
                    <th style="width: 20%;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributionRows as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item['label'] }}</td>
                        <td class="text-center">{{ $item['total'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- KARAKTERISTIK RESPONDEN --}}
    <div class="page page-break">
        <div class="section-title">DETAIL KARAKTERISTIK RESPONDEN</div>

        <table class="compact-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama</th>
                    <th style="width: 6%;">Usia</th>
                    <th style="width: 10%;">Jenis Kelamin</th>
                    <th>Pekerjaan</th>
                    <th>Pendidikan</th>
                    <th>Alamat</th>
                    <th>Layanan</th>
                    <th style="width: 10%;">Nilai IKM</th>
                </tr>
            </thead>
            <tbody>
                @forelse($respondents as $index => $r)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $r['nama'] ?? '-' }}</td>
                        <td class="text-center">{{ $r['usia'] ?? '-' }}</td>
                        <td>{{ $r['jenis_kelamin'] ?? '-' }}</td>
                        <td>{{ $r['pekerjaan'] ?? '-' }}</td>
                        <td>{{ $r['pendidikan'] ?? '-' }}</td>
                        <td>{{ $r['alamat'] ?? '-' }}</td>
                        <td>{{ $r['nama_layanan'] ?? '-' }}</td>
                        <td class="text-center">{{ $r['nilai_ikm'] ?? '0.00' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- REKAP JAWABAN PER PERTANYAAN --}}
    <div class="page page-break">
        <div class="section-title">REKAP JAWABAN PER PERTANYAAN</div>

        <table class="compact-table">
            <thead>
                <tr>
                    <th style="width: 8%;">Kode</th>
                    <th>Pertanyaan</th>
                    <th style="width: 10%;">Rata-rata</th>
                    <th style="width: 6%;">1</th>
                    <th style="width: 6%;">2</th>
                    <th style="width: 6%;">3</th>
                    <th style="width: 6%;">4</th>
                    <th style="width: 6%;">5</th>
                    <th style="width: 10%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questionStats as $item)
                    <tr>
                        <td class="text-center">{{ $item['kode'] }}</td>
                        <td>{{ $item['pertanyaan'] }}</td>
                        <td class="text-center">{{ number_format($item['avg'], 2) }}</td>
                        <td class="text-center">{{ $item['count_1'] }}</td>
                        <td class="text-center">{{ $item['count_2'] }}</td>
                        <td class="text-center">{{ $item['count_3'] }}</td>
                        <td class="text-center">{{ $item['count_4'] }}</td>
                        <td class="text-center">{{ $item['count_5'] }}</td>
                        <td class="text-center">{{ $item['total'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- LAMPIRAN JAWABAN RESPONDEN --}}
    <div class="page page-break">
        <div class="section-title">LAMPIRAN JAWABAN RESPONDEN</div>

        <table class="answers-matrix-table">
            <thead>
                <tr>
                    <th style="width: 7%;">Kode</th>
                    <th style="width: 14%;">Nama</th>
                    <th style="width: 14%;">Layanan</th>
                    @foreach($questionStats as $item)
                        <th style="width: 5%;">{{ $item['kode'] }}</th>
                    @endforeach
                    <th style="width: 7%;">Avg</th>
                </tr>
            </thead>
            <tbody>
                @forelse($respondentRows as $row)
                    <tr>
                        <td class="text-center">{{ $row['kode_responden'] }}</td>
                        <td>{{ $row['nama'] }}</td>
                        <td>{{ $row['nama_layanan'] }}</td>
                        @foreach($questionStats as $item)
                            <td class="text-center">{{ $row['answers'][$item['kode']] ?? '-' }}</td>
                        @endforeach
                        <td class="text-center">{{ number_format($row['avg'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 4 + $questionStats->count() }}" class="text-center">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- LAMPIRAN KRITIK DAN SARAN --}}
    <div class="page">
        <div class="section-title">LAMPIRAN KRITIK DAN SARAN</div>

        <table class="compact-table">
            <thead>
                <tr>
                    <th style="width: 8%;">Kode</th>
                    <th style="width: 14%;">Nama</th>
                    <th style="width: 39%;">Kritik</th>
                    <th style="width: 39%;">Saran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($filteredNotes as $row)
                    <tr>
                        <td class="text-center">{{ $row['kode_responden'] }}</td>
                        <td>{{ $row['nama'] }}</td>
                        <td>{{ trim($row['kritik']) !== '' ? $row['kritik'] : '-' }}</td>
                        <td>{{ trim($row['saran']) !== '' ? $row['saran'] : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada kritik dan saran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer-note">
            Dicetak pada {{ $dicetak_pada }}
        </div>
    </div>

</body>
</html>