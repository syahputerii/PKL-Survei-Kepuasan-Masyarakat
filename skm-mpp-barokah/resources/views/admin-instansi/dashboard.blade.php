@extends('layouts.admin-instansi')
@section('title', 'Dashboard - Admin Instansi')
@section('page_title', 'Dashboard')

@section('content')
<div class="row g-3">

  {{-- HEADER + FILTER --}}
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div></div>

      <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Periode</span>
        <select id="aiPeriodeSelect" class="form-select form-select-sm" style="width: 140px;">
          <option value="harian">Harian</option>
          <option value="bulanan" selected>Bulanan</option>
          <option value="triwulan">Triwulan</option>
        </select>
      </div>
    </div>
  </div>

  {{-- KPI: Total Survei Dikirim --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Total Survei Dikirim</div>
      <div class="d-flex align-items-end justify-content-between mt-2">
        <div id="totalSent" class="display-6 fw-bold">0</div>
        <span id="sentDelta" class="badge badge-soft">+0 minggu ini</span>
      </div>
      <div class="skm-muted small mt-2">Jumlah link survei yang sudah dikirim ke penerima.</div>
    </div>
  </div>

  {{-- KPI: Total Respon Masuk --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="skm-muted small">Total Respon Masuk</div>
      <div class="d-flex align-items-end justify-content-between mt-2">
        <div id="totalResponses" class="display-6 fw-bold">0</div>
        <span id="responsesDelta" class="badge badge-soft">+0 minggu ini</span>
      </div>
      <div class="skm-muted small mt-2">Jumlah respon yang masuk dari masyarakat.</div>
    </div>
  </div>

  {{-- KPI: Rata-rata IKM Instansi --}}
  <div class="col-12 col-lg-4">
    <div class="skm-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
        <div class="skm-muted small">Rata-rata IKM Instansi</div>
        <span id="activePeriodeLabel" class="badge badge-soft text-capitalize">Bulanan</span>
      </div>
      <div class="d-flex align-items-end justify-content-between mt-2">
        <div id="avgIkm" class="display-6 fw-bold">0.00</div>
      </div>
      <div class="skm-muted small mt-2">Nilai rata-rata IKM berdasarkan respon pada periode yang dipilih.</div>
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
        <div id="notifText" class="skm-muted">
          Belum ada pemberitahuan.
        </div>
      </div>
    </div>
  </div>

  {{-- Chart --}}
  <div class="col-12 col-lg-8">
    <div class="skm-card p-4 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
        <div class="fw-bold">Kinerja Instansi</div>
        <div id="chartSubtitle" class="skm-muted small">Periode bulanan</div>
      </div>

      <div style="height: 320px;">
        <canvas id="chartMonthly"></canvas>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const periodeSelect = document.getElementById('aiPeriodeSelect');
    const chartCanvas = document.getElementById('chartMonthly');
    const activePeriodeLabel = document.getElementById('activePeriodeLabel');
    const chartSubtitle = document.getElementById('chartSubtitle');

    let chartInstance = null;
    let activeController = null;
    let latestRequestId = 0;

    function periodeLabel(periode) {
        switch (periode) {
            case 'harian':
                return 'Harian';
            case 'triwulan':
                return 'Triwulan';
            case 'bulanan':
            default:
                return 'Bulanan';
        }
    }

    function renderChart(labels, values, periode) {
        if (!chartCanvas || typeof Chart === 'undefined') return;

        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(chartCanvas, {
            type: 'line',
            data: {
                labels,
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
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        if (chartSubtitle) {
            chartSubtitle.textContent = `Periode ${periodeLabel(periode).toLowerCase()}`;
        }
    }

    async function loadDashboard() {
        const requestId = ++latestRequestId;
        const periode = periodeSelect?.value || 'bulanan';

        try {
            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();

            const url = `/api/admin-instansi/dashboard?periode=${encodeURIComponent(periode)}`;

            const res = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                },
                signal: activeController.signal
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const d = await res.json();

            if (requestId !== latestRequestId) {
                return;
            }

            document.getElementById('totalSent').innerText = d.totalSent ?? 0;
            document.getElementById('totalResponses').innerText = d.totalResponses ?? 0;
            document.getElementById('avgIkm').innerText = Number(d.avgIkm ?? 0).toFixed(2);

            document.getElementById('sentDelta').innerText =
                `+${d.sentDelta ?? 0} minggu ini`;

            document.getElementById('responsesDelta').innerText =
                `+${d.responsesDelta ?? 0} minggu ini`;

            if (activePeriodeLabel) {
                activePeriodeLabel.textContent = periodeLabel(d.periode ?? periode);
            }

            const notif = document.getElementById('notifText');
            notif.innerText = d.notification ?? 'Belum ada pemberitahuan.';

            if (d.notification) {
                notif.style.color = '#dc3545';
                notif.style.fontWeight = '600';
            } else {
                notif.style.color = '';
                notif.style.fontWeight = '';
            }

            renderChart(d.chartLabels || [], d.chartValues || [], d.periode ?? periode);

        } catch (e) {
            if (e.name === 'AbortError') return;
            console.error('Gagal memuat dashboard admin instansi:', e);
        }
    }

    loadDashboard();

    periodeSelect?.addEventListener('change', () => {
        const periode = periodeSelect.value;

        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('periode', periode);
        window.history.replaceState({}, '', currentUrl);

        loadDashboard();
    });
});
</script>
@endpush