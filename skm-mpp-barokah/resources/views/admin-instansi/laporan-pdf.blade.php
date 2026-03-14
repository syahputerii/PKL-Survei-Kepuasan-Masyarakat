<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
        }

        .header {
            text-align: center;
            margin-bottom: 18px;
        }

        .header h2 {
            margin: 0 0 6px 0;
            font-size: 18px;
        }

        .header .meta {
            margin: 2px 0;
        }

        .section-title {
            margin: 16px 0 8px 0;
            font-size: 13px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .small {
            font-size: 10px;
            color: #444;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>{{ $judul ?? 'Laporan Survei Kepuasan Masyarakat' }}</h2>
        <div class="meta"><strong>Instansi:</strong> {{ $instansi ?? '-' }}</div>
        <div class="meta"><strong>Periode:</strong> {{ $periode ?? 'Semua periode' }}</div>
        <div class="meta"><strong>Dicetak:</strong> {{ $dicetak_pada ?? now()->format('d-m-Y H:i') }}</div>
    </div>

    <div class="section-title">Ringkasan</div>
    <table>
        <thead>
            <tr>
                <th>Total Responden</th>
                <th>Rata-rata Nilai IKM</th>
                <th>Kategori</th>
                <th>Tingkat Respon</th>
                <th>Total Survei Dikirim</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">{{ $kpi['total_respondents'] ?? 0 }}</td>
                <td class="text-center">{{ number_format($kpi['avg_ikm'] ?? 0, 2) }}</td>
                <td class="text-center">{{ $kpi['category'] ?? 'Belum ada data' }}</td>
                <td class="text-center">{{ number_format($kpi['response_rate'] ?? 0, 1) }}%</td>
                <td class="text-center">{{ $kpi['sent_count'] ?? 0 }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Detail Responden</div>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 16%;">Nama</th>
                <th style="width: 6%;">Usia</th>
                <th style="width: 10%;">Jenis Kelamin</th>
                <th style="width: 12%;">Pekerjaan</th>
                <th style="width: 12%;">Pendidikan</th>
                <th style="width: 18%;">Alamat</th>
                <th style="width: 12%;">Layanan</th>
                <th style="width: 10%;">Nilai IKM</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($respondents ?? []) as $index => $r)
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

</body>
</html>