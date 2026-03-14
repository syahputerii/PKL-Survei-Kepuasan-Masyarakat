<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Survei Kepuasan Masyarakat' }}</title>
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
            padding: 24px 28px;
        }

        .page-break {
            page-break-after: always;
        }

        .cover {
            padding: 0;
            text-align: center;
        }

        .cover-header {
            background: #0f3d91;
            color: #ffffff;
            padding: 36px 24px 28px;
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

        .cover-body {
            padding: 34px 40px;
        }

        .logo-img {
            width: 86px;
            height: 86px;
            display: block;
            margin: 0 auto 12px;
            object-fit: contain;
            background: transparent;
        }

        .logo-box {
            width: 86px;
            height: 86px;
            margin: 0 auto 12px;
            border: 2px solid #dbeafe;
            border-radius: 50%;
            line-height: 86px;
            font-size: 12px;
            color: #dbeafe;
            background: rgba(255,255,255,0.08);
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
            min-height: 82px;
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

        .kpi-purple {
            background: #ede9fe;
            border: 1px solid #c4b5fd;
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
            padding: 6px 7px;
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

        .text-right {
            text-align: right;
        }

        .small {
            font-size: 9px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }

        .badge-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }

        .badge-muted {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 10px;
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
                <div class="logo-box">SKM</div>
            @endif

            <h1>{{ $judul ?? 'Laporan Survei Kepuasan Masyarakat' }}</h1>
            <h2>SUPER ADMIN - REKAP SELURUH INSTANSI</h2>
        </div>

        <div class="cover-body">
            <div class="meta-card">
                <table>
                    <tr>
                        <td style="width: 35%;"><strong>Jenis Laporan</strong></td>
                        <td>: Rekap Kinerja Seluruh Instansi</td>
                    </tr>
                    <tr>
                        <td><strong>Periode Laporan</strong></td>
                        <td>: {{ $periode ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tahun</strong></td>
                        <td>: {{ $tahun ?? now()->format('Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Cetak</strong></td>
                        <td>: {{ isset($generated_at) ? $generated_at->format('d-m-Y H:i') : now()->format('d-m-Y H:i') }}</td>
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
        <div class="section-title">RINGKASAN KINERJA SELURUH INSTANSI</div>

        <table class="kpi-table">
            <tr>
                <td width="25%">
                    <div class="kpi-box kpi-blue">
                        <div class="kpi-label">Total Instansi</div>
                        <div class="kpi-value">{{ $summary['total_instansi'] ?? 0 }}</div>
                        <div class="kpi-foot">Seluruh instansi terdaftar</div>
                    </div>
                </td>
                <td width="25%">
                    <div class="kpi-box kpi-green">
                        <div class="kpi-label">Instansi Aktif</div>
                        <div class="kpi-value">{{ $summary['instansi_aktif'] ?? 0 }}</div>
                        <div class="kpi-foot">Instansi dengan survei masuk</div>
                    </div>
                </td>
                <td width="25%">
                    <div class="kpi-box kpi-yellow">
                        <div class="kpi-label">Total Survei</div>
                        <div class="kpi-value">{{ $summary['total_survei'] ?? 0 }}</div>
                        <div class="kpi-foot">Jumlah survei terkumpul</div>
                    </div>
                </td>
                <td width="25%">
                    <div class="kpi-box kpi-purple">
                        <div class="kpi-label">Total Responden</div>
                        <div class="kpi-value">{{ $summary['total_responden'] ?? 0 }}</div>
                        <div class="kpi-foot">Jumlah responden unik</div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="kpi-table">
            <tr>
                <td width="50%">
                    <div class="kpi-box kpi-blue">
                        <div class="kpi-label">Rata-rata IKM</div>
                        <div class="kpi-value">{{ number_format($summary['avg_ikm'] ?? 0, 2) }}</div>
                        <div class="kpi-foot">Nilai rata-rata seluruh instansi</div>
                    </div>
                </td>
                <td width="50%">
                    <div class="kpi-box kpi-green">
                        <div class="kpi-label">Kategori Mutu</div>
                        <div class="kpi-value" style="font-size:16px;">{{ $summary['kategori'] ?? '-' }}</div>
                        <div class="kpi-foot">Periode: {{ $summary['periode'] ?? ($periode ?? '-') }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="narrative">
            Laporan ini merupakan rekap hasil <span class="highlight">Survei Kepuasan Masyarakat</span>
            untuk seluruh instansi pada periode <span class="highlight">{{ $summary['periode'] ?? ($periode ?? '-') }}</span>.
            Berdasarkan hasil pengolahan data, diperoleh rata-rata Indeks Kepuasan Masyarakat sebesar
            <span class="highlight">{{ number_format($summary['avg_ikm'] ?? 0, 2) }}</span>
            dengan kategori <span class="highlight">{{ $summary['kategori'] ?? '-' }}</span>.
            Dalam periode ini terdapat
            <span class="highlight">{{ $summary['total_instansi'] ?? 0 }}</span> instansi,
            dengan <span class="highlight">{{ $summary['instansi_aktif'] ?? 0 }}</span> instansi aktif,
            total <span class="highlight">{{ $summary['total_survei'] ?? 0 }}</span> survei,
            dan <span class="highlight">{{ $summary['total_responden'] ?? 0 }}</span> responden.
        </div>

        <div class="info-box">
            <strong>Keterangan:</strong><br>
            Nilai IKM dihitung berdasarkan rata-rata nilai bintang jawaban yang dikonversi ke skala 0–100.
            Kategori mutu pelayanan mengikuti rentang penilaian sistem yang digunakan pada aplikasi.
        </div>
    </div>

    {{-- TABEL KINERJA INSTANSI --}}
    <div class="page">
        <div class="section-title">TABEL KINERJA INSTANSI</div>

        <div class="sub-title">Daftar Nilai IKM Antar Instansi</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th>Nama Instansi</th>
                    <th style="width: 14%;">Nilai IKM</th>
                    <th style="width: 14%;">Kategori</th>
                    <th style="width: 14%;">Total Survei</th>
                    <th style="width: 14%;">Responden</th>
                    <th style="width: 12%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item['nama_instansi'] ?? '-' }}</td>
                        <td class="text-center">{{ number_format((float) ($item['nilai_ikm'] ?? 0), 2) }}</td>
                        <td class="text-center">{{ $item['kategori'] ?? '-' }}</td>
                        <td class="text-center">{{ $item['total_survei'] ?? 0 }}</td>
                        <td class="text-center">{{ $item['responden'] ?? 0 }}</td>
                        <td class="text-center">
                            @if(($item['status'] ?? '') === 'Aktif')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-muted">{{ $item['status'] ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data instansi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="sub-title">Rekap Ringkas</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 35%;">Indikator</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Instansi</td>
                    <td>{{ $summary['total_instansi'] ?? 0 }}</td>
                </tr>
                <tr>
                    <td>Instansi Aktif</td>
                    <td>{{ $summary['instansi_aktif'] ?? 0 }}</td>
                </tr>
                <tr>
                    <td>Total Survei</td>
                    <td>{{ $summary['total_survei'] ?? 0 }}</td>
                </tr>
                <tr>
                    <td>Total Responden</td>
                    <td>{{ $summary['total_responden'] ?? 0 }}</td>
                </tr>
                <tr>
                    <td>Rata-rata IKM</td>
                    <td>{{ number_format($summary['avg_ikm'] ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Kategori Mutu</td>
                    <td>{{ $summary['kategori'] ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer-note">
            Dicetak pada {{ isset($generated_at) ? $generated_at->format('d-m-Y H:i') : now()->format('d-m-Y H:i') }}
        </div>
    </div>

</body>
</html>