<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Super Admin</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { margin: 0 0 6px 0; }
        .meta { margin: 0 0 12px 0; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 6px 8px; }
        th { background: #f2f2f2; }
        .right { text-align: right; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Super Admin</h2>

    <div class="meta">
        Periode: <b>{{ ucfirst($periode ?? '-') }}</b><br>
        Dibuat: <b>{{ isset($generated_at) ? $generated_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</b>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:50px" class="center">No</th>
                <th>Nama Instansi</th>
                <th style="width:110px" class="right">Nilai IKM</th>
                <th style="width:120px" class="right">Total Survei</th>
                <th style="width:120px" class="right">Responden</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($items ?? []) as $i => $it)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $it['nama_instansi'] ?? '-' }}</td>
                    <td class="right">{{ $it['nilai_ikm'] ?? 0 }}</td>
                    <td class="right">{{ $it['total_survei'] ?? 0 }}</td>
                    <td class="right">{{ $it['responden'] ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center" style="color:#777">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>