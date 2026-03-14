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
            padding: 22px 26px;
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
            width: 82px;
            height: 82px;
            display: block;
            margin: 0 auto 10px;
            object-fit: contain;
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
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
            background: #e0ecff;
            border-left: 6px solid #2563eb;
            padding: 8px 10px;
            margin-bottom: 12px;
            border-radius: 6px;
        }

        .sub-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 12px 0 6px;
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
            padding: 5px 6px;
            vertical-align: top;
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

        .small {
            font-size: 9px;
        }

        .info-table td {
            padding: 4px 6px;
        }

        .info-table .label {
            width: 18%;
            font-weight: bold;
            background: #eff6ff;
            color: #1e3a8a;
        }

        .respondent-card {
            border: 1px solid #cbd5e1;
            border-left: 5px solid #3b82f6;
            border-radius: 10px;
            padding: 8px 10px;
            margin-bottom: 10px;
            page-break-inside: avoid;
            background: #ffffff;
        }

        .respondent-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 6px;
            padding-bottom: 4px;
            border-bottom: 1px solid #dbeafe;
        }

        .compact-table th,
        .compact-table td {
            font-size: 9px;
            padding: 4px 5px;
        }

        .compact-table th {
            background: #3b82f6;
            color: #ffffff;
        }

        .note-grid {
            width: 100%;
            margin-top: 6px;
            border-collapse: separate;
            border-spacing: 6px;
        }

        .note-grid td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .note-box {
            border-radius: 8px;
            padding: 8px 10px;
            min-height: 40px;
            font-size: 9px;
            line-height: 1.5;
        }

        .kritik-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .saran-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .note-title {
            font-weight: bold;
            margin-bottom: 4px;
            font-size: 10px;
        }

        .answers-table th,
        .answers-table td {
            font-size: 9px;
            padding: 3px 5px;
        }

        .answers-table th {
            background: #0ea5e9;
            color: #ffffff;
        }

        .footer-note {
            margin-top: 14px;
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

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama</th>
                    <th>Usia</th>
                    <th>Jenis Kelamin</th>
                    <th>Pekerjaan</th>
                    <th>Pendidikan</th>
                    <th>Alamat</th>
                    <th>Layanan</th>
                    <th>Nilai IKM</th>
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

    {{-- DETAIL SURVEI RESPONDEN --}}
    <div class="page">
        <div class="section-title">DETAIL SURVEI RESPONDEN</div>

        @forelse($surveyDetails as $index => $detail)
            @php
                $answers = collect($detail['answers'] ?? []);
                $avgNilaiDetail = $answers->avg('nilai_bintang');
            @endphp

            <div class="respondent-card">
                <div class="respondent-title">
                    Responden #{{ $index + 1 }} - {{ $detail['nama'] ?? '-' }}
                </div>

                <table class="info-table compact-table">
                    <tr>
                        <td class="label">Nama</td>
                        <td>{{ $detail['nama'] ?? '-' }}</td>
                        <td class="label">Layanan</td>
                        <td>{{ $detail['nama_layanan'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Usia</td>
                        <td>{{ $detail['usia'] ?? '-' }}</td>
                        <td class="label">Tanggal</td>
                        <td>{{ $detail['created_at'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">JK</td>
                        <td>{{ $detail['jenis_kelamin'] ?? '-' }}</td>
                        <td class="label">Pendidikan</td>
                        <td>{{ $detail['pendidikan'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Pekerjaan</td>
                        <td>{{ $detail['pekerjaan'] ?? '-' }}</td>
                        <td class="label">Rata-rata</td>
                        <td>{{ number_format($avgNilaiDetail ?? 0, 2) }}</td>
                    </tr>
                </table>

                <table class="note-grid">
                    <tr>
                        <td width="50%">
                            <div class="note-box kritik-box">
                                <div class="note-title">Kritik</div>
                                <div>{{ !empty($detail['kritik']) ? $detail['kritik'] : '-' }}</div>
                            </div>
                        </td>
                        <td width="50%">
                            <div class="note-box saran-box">
                                <div class="note-title">Saran</div>
                                <div>{{ !empty($detail['saran']) ? $detail['saran'] : '-' }}</div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table class="answers-table">
                    <thead>
                        <tr>
                            <th style="width: 8%;">No</th>
                            <th>Pertanyaan</th>
                            <th style="width: 12%;">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($answers as $aIndex => $answer)
                            <tr>
                                <td class="text-center">{{ $aIndex + 1 }}</td>
                                <td>{{ $answer->pertanyaan ?? '-' }}</td>
                                <td class="text-center">{{ $answer->nilai_bintang ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada jawaban.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @empty
            <table>
                <tr>
                    <td class="text-center">Tidak ada detail survei.</td>
                </tr>
            </table>
        @endforelse

        <div class="footer-note">
            Dicetak pada {{ $dicetak_pada }}
        </div>
    </div>

</body>
</html>