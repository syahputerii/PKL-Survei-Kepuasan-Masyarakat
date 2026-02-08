@extends('layouts.admin-instansi')
@section('title', 'Dashboard - Admin Instansi')
@section('page_title', 'Dashboard')

@section('content')
<div class="row g-3">

  {{-- KPI: Total Survei Dikirim --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Total Survei Dikirim</div>
      <div class="d-flex align-items-end justify-content-between mt-2">
        <div class="display-6 fw-bold">{{ $totalSent ?? 0 }}</div>
        <span class="badge badge-soft">+{{ $sentDelta ?? 0 }} minggu ini</span>
      </div>
      <div class="skm-muted small mt-2">Jumlah link survei yang sudah dikirim ke penerima.</div>
    </div>
  </div>

  {{-- KPI: Total Respon Masuk --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Total Respon Masuk</div>
      <div class="d-flex align-items-end justify-content-between mt-2">
        <div class="display-6 fw-bold">{{ $totalResponses ?? 0 }}</div>
        <span class="badge badge-soft">+{{ $responsesDelta ?? 0 }} minggu ini</span>
      </div>
      <div class="skm-muted small mt-2">Jumlah respon yang masuk dari masyarakat.</div>
    </div>
  </div>

  {{-- KPI: Rata-rata IKM Instansi --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Rata-rata IKM Instansi</div>

      <div class="d-flex align-items-end justify-content-between mt-2">
        <div class="display-6 fw-bold">
          {{ number_format((float)($avgIkm ?? 0), 2, ',', '.') }}
        </div>

        <span class="badge badge-soft">
          {{ ($ikmDelta ?? 0) >= 0 ? '+' : '' }}
          {{ number_format((float)($ikmDelta ?? 0), 2, ',', '.') }} minggu ini
        </span>
      </div>

      <div class="skm-muted small mt-2">Nilai rata-rata IKM berdasarkan seluruh respon yang masuk.</div>
    </div>
  </div>

  {{-- Info/Notifikasi --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="d-flex align-items-center justify-content-between">
        <div class="fw-bold">Pemberitahuan</div>
        <span class="badge badge-soft">Info</span>
      </div>
      <div class="mt-3">
        <div class="skm-muted">
          {{ $notification ?? 'Belum ada pemberitahuan.' }}
        </div>
      </div>
    </div>
  </div>

  {{-- Chart --}}
  <div class="col-12 col-lg-8">
    <div class="skm-card p-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="fw-bold">Kinerja instansi per bulan</div>
        <div class="skm-muted small">5 bulan terakhir</div>
      </div>

      <div style="height: 320px;">
        <canvas id="chartMonthly"></canvas>
      </div>

      {{-- kirim data ke JS lewat JSON --}}
      <script type="application/json" id="monthlyData">
        {!! json_encode([
          'labels' => $chartLabels ?? [],
          'values' => $chartValues ?? [],
        ], JSON_UNESCAPED_UNICODE) !!}
      </script>
    </div>
  </div>

</div>

{{-- Chart.js (pastikan sudah ada di layout, kalau belum, load di sini) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  (function () {
    const el = document.getElementById('monthlyData');
    if (!el) return;

    const data = JSON.parse(el.textContent || '{}');
    const labels = data.labels || [];
    const values = data.values || [];

    const ctx = document.getElementById('chartMonthly');
    if (!ctx) return;

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Rata-rata IKM',
          data: values,
          tension: 0.35,
          fill: false
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: true }
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  })();
</script>

<script>
document.addEventListener('DOMContentLoaded', async () => {

    const res = await fetch('/api/admin-instansi/dashboard', {
        credentials: 'include'
    });

    const d = await res.json();

    document.querySelectorAll('.display-6')[0].innerText = d.totalSent;
    document.querySelectorAll('.display-6')[1].innerText = d.totalResponses;
    document.querySelectorAll('.display-6')[2].innerText = d.avgIkm;

    document.getElementById('monthlyData').textContent = JSON.stringify({
        labels: d.chartLabels,
        values: d.chartValues
    });

    location.reload(); // atau re-render chart manual
});
</script>
@endsection