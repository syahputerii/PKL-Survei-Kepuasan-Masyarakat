@extends('layouts.admin-instansi')
@section('title', 'Dashboard - Admin Instansi')
@section('page_title', 'Dashboard')

@section('content')
<div class="container-fluid px-0 ai-dashboard-page">
  <div class="row g-3">

    {{-- HERO HEADER --}}
    <div class="col-12">
      <div class="dashboard-hero">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 dashboard-hero-inner position-relative">
          <div>
            <div class="hero-badge mb-2">Dashboard Admin Instansi</div>
            <div class="hero-title">Pantau Hasil Survei Kepuasan Masyarakat</div>
          </div>

          <div class="filter-box">
            <div class="d-flex align-items-center gap-2">
              <span class="small fw-semibold text-white">Periode</span>
              <select id="aiPeriodeSelect" class="form-select form-select-sm dashboard-periode-select">
                <option value="harian" {{ request('periode') === 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="bulanan" {{ request('periode', 'bulanan') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="triwulan" {{ request('periode') === 'triwulan' ? 'selected' : '' }}>Triwulan</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- KPI 1 --}}
    <div class="col-12 col-md-6 col-xl-4">
      <div class="skm-card kpi-card kpi-sent h-100">
        <div>
          <div class="kpi-label">Total Survei Dikirim</div>
          <div id="totalSent" class="kpi-number">0</div>
          <div class="kpi-desc">Jumlah link survei yang sudah dikirim ke penerima.</div>
        </div>

        <div class="mt-3">
          <span id="sentDelta" class="badge-soft">+0 minggu ini</span>
        </div>
      </div>
    </div>

    {{-- KPI 2 --}}
    <div class="col-12 col-md-6 col-xl-4">
      <div class="skm-card kpi-card kpi-response h-100">
        <div>
          <div class="kpi-label">Total Respon Masuk</div>
          <div id="totalResponses" class="kpi-number">0</div>
          <div class="kpi-desc">Jumlah respon yang masuk dari masyarakat.</div>
        </div>

        <div class="mt-3">
          <span id="responsesDelta" class="badge-soft">+0 minggu ini</span>
        </div>
      </div>
    </div>

    {{-- KPI 3 --}}
    <div class="col-12 col-md-12 col-xl-4">
      <div class="skm-card kpi-card kpi-ikm h-100">
        <div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="kpi-label">Rata-rata IKM Instansi</div>
            <span id="activePeriodeLabel" class="badge-soft">Bulanan</span>
          </div>
          <div id="avgIkm" class="kpi-number">0.00</div>
          <div class="kpi-desc">Nilai rata-rata IKM berdasarkan respon pada periode yang dipilih.</div>
        </div>
      </div>
    </div>

    {{-- NOTIFIKASI --}}
    <div class="col-12 col-lg-4">
      <div class="skm-card notif-panel h-100">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div>
            <div class="section-title">Pemberitahuan</div>
            <div class="section-subtitle">Informasi terbaru terkait aktivitas survei</div>
          </div>
          <span class="badge-soft-dark">Info</span>
        </div>

        <div class="glass-divider"></div>

        <div class="notif-box">
          <div class="d-flex align-items-start gap-3">
            <div class="notif-icon">🔔</div>
            <div>
              <div class="fw-bold text-dark mb-1">Status Sistem</div>
              <div id="notifText" class="notif-text">
                Belum ada pemberitahuan.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- CHART --}}
    <div class="col-12 col-lg-8">
      <div class="skm-card chart-card h-100">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
          <div>
            <div class="section-title">Kinerja Instansi</div>
            <div id="chartSubtitle" class="section-subtitle">Periode bulanan</div>
          </div>

          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge-soft-dark">Visual Data</span>
            <span class="badge-soft-dark">IKM 0 - 100</span>
          </div>
        </div>

        <div class="chart-wrap">
          <canvas id="chartMonthly"></canvas>
        </div>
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

    function gradientFill(ctx, chartArea) {
        const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        gradient.addColorStop(1, 'rgba(6, 182, 212, 0.03)');
        return gradient;
    }

    function renderChart(labels, values, periode, periodeLabelText = '') {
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
                  borderColor: '#2563eb',
                  backgroundColor: (context) => {
                      const { chart } = context;
                      const { ctx, chartArea } = chart;
                      if (!chartArea) return 'rgba(37,99,235,0.12)';
                      return gradientFill(ctx, chartArea);
                  },
                  pointBackgroundColor: '#ffffff',
                  pointBorderColor: '#2563eb',
                  pointBorderWidth: 3,
                  pointRadius: 4,
                  pointHoverRadius: 6,
                  pointHoverBackgroundColor: '#06b6d4',
                  pointHoverBorderColor: '#ffffff',
                  pointHoverBorderWidth: 3,
                  tension: 0.4,
                  fill: true,
                  borderWidth: 3,
                  clip: false
              }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 12,
                        right: 8,
                        left: 4,
                        bottom: 0
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 10,
                            color: '#334155',
                            font: {
                                size: 12,
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 12,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                return ` ${context.dataset.label}: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(148, 163, 184, 0.12)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 105,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.12)',
                            drawBorder: false
                        },
                        ticks: {
                            stepSize: 10,
                            color: '#64748b',
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });

        if (chartSubtitle) {
            chartSubtitle.textContent = periodeLabelText || `Periode ${periodeLabel(periode).toLowerCase()}`;
        }
    }

    function setNotification(message) {
        const notif = document.getElementById('notifText');
        if (!notif) return;

        notif.innerText = message || 'Belum ada pemberitahuan.';

        if (message) {
            notif.style.color = '#b91c1c';
            notif.style.fontWeight = '700';
        } else {
            notif.style.color = '';
            notif.style.fontWeight = '';
        }
    }

    function setKPIValue(id, value, digits = 0) {
        const el = document.getElementById(id);
        if (!el) return;

        if (digits > 0) {
            el.innerText = Number(value ?? 0).toFixed(digits);
        } else {
            el.innerText = value ?? 0;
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

            setKPIValue('totalSent', d.totalSent ?? 0);
            setKPIValue('totalResponses', d.totalResponses ?? 0);
            setKPIValue('avgIkm', d.avgIkm ?? 0, 2);

            document.getElementById('sentDelta').innerText = `+${d.sentDelta ?? 0} minggu ini`;
            document.getElementById('responsesDelta').innerText = `+${d.responsesDelta ?? 0} minggu ini`;

            if (activePeriodeLabel) {
                activePeriodeLabel.textContent = d.periodeLabel || periodeLabel(d.periode ?? periode);
            }

            setNotification(d.notification ?? '');

            renderChart(
                d.chartLabels || [],
                d.chartValues || [],
                d.periode ?? periode,
                d.periodeLabel || ''
            );

        } catch (e) {
            if (e.name === 'AbortError') return;

            console.error('Gagal memuat dashboard admin instansi:', e);
            setNotification('Gagal memuat data dashboard. Silakan coba beberapa saat lagi.');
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