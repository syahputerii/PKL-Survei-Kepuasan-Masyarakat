<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $judul ?? 'Laporan' }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h2 { margin: 0 0 6px 0; text-align: center; }
    .meta { text-align:center; margin-bottom: 14px; }
    .meta div { margin: 2px 0; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 6px; }
    th { background: #f2f2f2; }
    .right { text-align: right; }
  </style>
</head>
<body>

  <h2>{{ $judul ?? 'Laporan Survei Kepuasan Masyarakat' }}</h2>

  <div class="meta">
    <div><b>Instansi:</b> {{ $instansi ?? '-' }}</div>
    <div><b>Periode:</b> {{ $periode ?? 'Semua periode' }}</div>
    <div><b>Dicetak:</b> {{ now()->format('d-m-Y H:i') }}</div>
  </div>

  {{-- KPI --}}
  <table>
    <tr>
      <th>Total Responden</th>
      <th>Rata-rata Nilai IKM</th>
      <th>Tingkat Respon</th>
    </tr>
    <tr>
      <td class="right">{{ $kpi['total_respondents'] ?? 0 }}</td>
      <td class="right">{{ number_format($kpi['avg_ikm'] ?? 0, 2) }}</td>
      <td class="right">{{ number_format($kpi['response_rate'] ?? 0, 1) }}%</td>
    </tr>
  </table>

  {{-- Detail Responden (opsional) --}}
  <h3 style="margin:14px 0 6px 0;">Detail Responden</h3>
  <table>
    <thead>
      <tr>
        <th>Nama</th>
        <th>Usia</th>
        <th>Jenis Kelamin</th>
        <th>Pekerjaan</th>
        <th>Pendidikan</th>
        <th>Alamat</th>
        <th>Layanan</th>
      </tr>
    </thead>
    <tbody>
      @forelse(($respondents ?? []) as $r)
        <tr>
          <td>{{ $r['name'] ?? '-' }}</td>
          <td>{{ $r['age'] ?? '-' }}</td>
          <td>{{ $r['gender'] ?? '-' }}</td>
          <td>{{ $r['job'] ?? '-' }}</td>
          <td>{{ $r['education'] ?? '-' }}</td>
          <td>{{ $r['address'] ?? '-' }}</td>
          <td>{{ $r['service'] ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center; color:#777;">Tidak ada data.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

</body>
</html>