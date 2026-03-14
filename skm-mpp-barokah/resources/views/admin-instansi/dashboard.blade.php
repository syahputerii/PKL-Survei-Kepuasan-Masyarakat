@extends('layouts.admin-instansi')
@section('title', 'Dashboard - Admin Instansi')
@section('page_title', 'Dashboard')

@push('styles')
<style>
  :root{
    --ai-primary: #1d4ed8;
    --ai-secondary: #3b82f6;
    --ai-accent: #06b6d4;
    --ai-success: #10b981;
    --ai-warning: #f59e0b;
    --ai-danger: #ef4444;
    --ai-dark: #0f172a;
    --ai-text: #334155;
    --ai-muted: #64748b;
    --ai-border: rgba(148, 163, 184, 0.18);
    --ai-soft-bg: #f8fbff;
  }

  body{
    background: linear-gradient(180deg, #f5f9ff 0%, #eef5ff 100%);
  }

  .dashboard-hero{
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    padding: 28px;
    background:
      radial-gradient(circle at top right, rgba(255,255,255,.30), transparent 30%),
      radial-gradient(circle at bottom left, rgba(255,255,255,.18), transparent 28%),
      linear-gradient(135deg, #1d4ed8 0%, #2563eb 45%, #06b6d4 100%);
    color: #fff;
    box-shadow: 0 18px 45px rgba(37, 99, 235, 0.22);
  }

  .dashboard-hero::before{
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    top: -80px;
    right: -70px;
  }

  .dashboard-hero::after{
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
    bottom: -70px;
    left: -60px;
  }

  .hero-title{
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: .2px;
    margin-bottom: .4rem;
  }

  .hero-subtitle{
    color: rgba(255,255,255,.88);
    max-width: 680px;
    line-height: 1.6;
  }

  .hero-badge{
    background: rgba(255,255,255,.16);
    color: #fff;
    border: 1px solid rgba(255,255,255,.18);
    backdrop-filter: blur(6px);
    border-radius: 999px;
    padding: .55rem .95rem;
    font-size: .84rem;
    font-weight: 600;
  }

  .filter-box{
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(255,255,255,.18);
    padding: .5rem;
    border-radius: 16px;
    backdrop-filter: blur(6px);
  }

  .filter-box .form-select{
    border: none;
    box-shadow: none;
    border-radius: 12px;
    background-color: rgba(255,255,255,.96);
    color: var(--ai-dark);
    font-weight: 600;
  }

  .skm-card{
    position: relative;
    border-radius: 22px;
    background: rgba(255,255,255,.85);
    border: 1px solid var(--ai-border);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    backdrop-filter: blur(8px);
    transition: all .28s ease;
    overflow: hidden;
  }

  .skm-card:hover{
    transform: translateY(-4px);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.1);
  }

  .skm-card::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 5px;
    background: linear-gradient(90deg, var(--ai-primary), var(--ai-accent));
  }

  .kpi-card{
    color: #fff;
    border: none;
  }

  .kpi-card::before{
    display: none;
  }

  .kpi-sent{
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #60a5fa 100%);
    box-shadow: 0 16px 35px rgba(37, 99, 235, .22);
  }

  .kpi-response{
    background: linear-gradient(135deg, #0f766e 0%, #14b8a6 55%, #2dd4bf 100%);
    box-shadow: 0 16px 35px rgba(20, 184, 166, .22);
  }

  .kpi-ikm{
    background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 50%, #a78bfa 100%);
    box-shadow: 0 16px 35px rgba(139, 92, 246, .22);
  }

  .kpi-label{
    font-size: .92rem;
    font-weight: 600;
    opacity: .95;
  }

  .kpi-number{
    font-size: 3rem;
    font-weight: 800;
    line-height: 1;
    margin: .7rem 0 .35rem;
    letter-spacing: -.02em;
  }

  .kpi-desc{
    color: rgba(255,255,255,.9);
    font-size: .92rem;
    line-height: 1.55;
  }

  .kpi-icon{
    width: 54px;
    height: 54px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(255,255,255,.18);
    font-size: 1.3rem;
    flex-shrink: 0;
  }

  .badge-soft{
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .5rem .8rem;
    border-radius: 999px;
    font-size: .8rem;
    font-weight: 700;
    background: rgba(255,255,255,.18);
    color: #fff;
    border: 1px solid rgba(255,255,255,.2);
  }

  .badge-soft-dark{
    display: inline-flex;
    align-items: center;
    padding: .45rem .8rem;
    border-radius: 999px;
    font-size: .78rem;
    font-weight: 700;
    background: #eff6ff;
    color: var(--ai-primary);
    border: 1px solid #dbeafe;
  }

  .section-title{
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--ai-dark);
  }

  .section-subtitle{
    color: var(--ai-muted);
    font-size: .9rem;
  }

  .notif-panel{
    min-height: 100%;
    background:
      radial-gradient(circle at top right, rgba(59,130,246,.08), transparent 28%),
      linear-gradient(180deg, rgba(255,255,255,.96) 0%, rgba(248,250,252,.98) 100%);
  }

  .notif-box{
    border-radius: 18px;
    background: linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
    border: 1px dashed #bfdbfe;
    padding: 18px;
  }

  .notif-icon{
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: var(--ai-primary);
    font-size: 1.15rem;
    font-weight: 700;
  }

  .notif-text{
    color: var(--ai-text);
    line-height: 1.7;
    font-size: .96rem;
  }

  .chart-card{
    background:
      radial-gradient(circle at top right, rgba(14,165,233,.07), transparent 24%),
      linear-gradient(180deg, rgba(255,255,255,.98) 0%, rgba(248,250,252,.98) 100%);
  }

  .chart-wrap{
    position: relative;
    height: 340px;
    padding-top: 8px;
  }

  .mini-stat{
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .9rem 1rem;
    border-radius: 16px;
    background: #fff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 20px rgba(15, 23, 42, .04);
  }

  .mini-stat strong{
    display: block;
    color: var(--ai-dark);
    font-size: .95rem;
    margin-bottom: 2px;
  }

  .mini-stat span{
    font-size: .82rem;
    color: var(--ai-muted);
  }

  .mini-dot{
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--ai-primary), var(--ai-accent));
    flex-shrink: 0;
    box-shadow: 0 0 0 5px rgba(59,130,246,.10);
  }

  .skm-muted{
    color: var(--ai-muted);
  }

  .glass-divider{
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(148,163,184,.35), transparent);
    margin: 14px 0 18px;
  }

  @media (max-width: 991.98px){
    .hero-title{
      font-size: 1.3rem;
    }

    .kpi-number{
      font-size: 2.45rem;
    }
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-0">
  <div class="row g-4">

    {{-- HERO HEADER --}}
    <div class="col-12">
      <div class="dashboard-hero">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 position-relative" style="z-index:2;">
          <div>
            <div class="hero-badge mb-3">Dashboard Admin Instansi</div>
            <div class="hero-title">Pantau Survei Kepuasan Masyarakat Secara Lebih Interaktif</div>
          </div>

          <div class="filter-box">
            <div class="d-flex align-items-center gap-2">
              <span class="small fw-semibold text-white">Periode</span>
              <select id="aiPeriodeSelect" class="form-select form-select-sm" style="width: 150px;">
                <option value="harian">Harian</option>
                <option value="bulanan" selected>Bulanan</option>
                <option value="triwulan">Triwulan</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- KPI 1 --}}
    <div class="col-12 col-md-6 col-xl-4">
      <div class="skm-card kpi-card kpi-sent p-4 h-100">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="kpi-label">Total Survei Dikirim</div>
            <div id="totalSent" class="kpi-number">0</div>
            <div class="kpi-desc">Jumlah link survei yang sudah dikirim ke penerima.</div>
          </div>
        </div>

        <div class="mt-4">
          <span id="sentDelta" class="badge-soft">+0 minggu ini</span>
        </div>
      </div>
    </div>

    {{-- KPI 2 --}}
    <div class="col-12 col-md-6 col-xl-4">
      <div class="skm-card kpi-card kpi-response p-4 h-100">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="kpi-label">Total Respon Masuk</div>
            <div id="totalResponses" class="kpi-number">0</div>
            <div class="kpi-desc">Jumlah respon yang masuk dari masyarakat.</div>
          </div>
        </div>

        <div class="mt-4">
          <span id="responsesDelta" class="badge-soft">+0 minggu ini</span>
        </div>
      </div>
    </div>

    {{-- KPI 3 --}}
    <div class="col-12 col-md-12 col-xl-4">
      <div class="skm-card kpi-card kpi-ikm p-4 h-100">
        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <div class="kpi-label">Rata-rata IKM Instansi</div>
              <span id="activePeriodeLabel" class="badge-soft text-capitalize">Bulanan</span>
            </div>
            <div id="avgIkm" class="kpi-number">0.00</div>
            <div class="kpi-desc">Nilai rata-rata IKM berdasarkan respon pada periode yang dipilih.</div>
          </div>
        </div>
      </div>
    </div>

    {{-- NOTIFIKASI --}}
    <div class="col-12 col-lg-4">
      <div class="skm-card notif-panel p-4 h-100">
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
              <div class="fw-bold text-dark mb-2">Status Sistem</div>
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
      <div class="skm-card chart-card p-4 h-100">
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
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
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
                        max: 100,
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
            chartSubtitle.textContent = `Periode ${periodeLabel(periode).toLowerCase()}`;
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

            document.getElementById('sentDelta').innerText =
                `+${d.sentDelta ?? 0} minggu ini`;

            document.getElementById('responsesDelta').innerText =
                `+${d.responsesDelta ?? 0} minggu ini`;

            if (activePeriodeLabel) {
                activePeriodeLabel.textContent = periodeLabel(d.periode ?? periode);
            }

            setNotification(d.notification ?? '');

            renderChart(
                d.chartLabels || [],
                d.chartValues || [],
                d.periode ?? periode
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