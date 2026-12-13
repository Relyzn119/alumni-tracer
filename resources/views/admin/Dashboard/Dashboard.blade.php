@extends('Partials.AdminDashboard')
@section('title', 'Dashboard')

@section('content')
<style>
    /* Modern Interactive Dashboard Styles (Light & Dark Tabler compatible) */
    .dash-hero {
        position: relative;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(32, 107, 196, 0.10) 0%, rgba(47, 179, 68, 0.06) 50%, rgba(66, 153, 225, 0.08) 100%);
        border: 1px solid var(--tblr-border-color, rgba(98, 105, 118, 0.16));
        padding: 1.5rem 1.75rem;
        overflow: hidden;
    }

    .dash-card {
        position: relative;
        border-radius: 14px;
        border: 1px solid var(--tblr-border-color, rgba(98, 105, 118, 0.16));
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    /* Cursor-tracking spotlight glow on compact KPI cards only */
    .kpi-card::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.25s ease;
        background: radial-gradient(
            260px circle at var(--mouse-x, 50%) var(--mouse-y, 50%),
            rgba(32, 107, 196, 0.12),
            transparent 65%
        );
        z-index: 0;
    }

    .kpi-card:hover::before {
        opacity: 1;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.16);
        border-color: rgba(32, 107, 196, 0.45);
    }

    .dash-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
    }

    .dash-card:hover .dash-avatar {
        transform: scale(1.08) rotate(-4deg);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .dash-link-arrow i {
        transition: transform 0.22s ease;
    }

    .dash-card:hover .dash-link-arrow i {
        transform: translateX(4px);
    }

    .quick-pill {
        border-radius: 999px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .quick-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(32, 107, 196, 0.18);
    }

    .breakdown-row {
        padding: 0.75rem 0.9rem;
        border-radius: 10px;
        border: 1px solid transparent;
        transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
    }

    .breakdown-row:hover {
        background-color: rgba(32, 107, 196, 0.06);
        border-color: rgba(32, 107, 196, 0.22);
        transform: translateX(4px);
    }

    .breakdown-scroll {
        max-height: 390px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .breakdown-scroll::-webkit-scrollbar,
    .chart-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .breakdown-scroll::-webkit-scrollbar-thumb,
    .chart-scroll::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.45);
        border-radius: 999px;
    }

    .chart-scroll {
        max-height: 440px;
        overflow-y: auto;
    }

    .kpi-value {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
</style>

<div class="container-xl min-vh-100 pb-5">
    <!-- Hero Header -->
    <div class="dash-hero mt-3 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="text-uppercase text-primary fw-bold small mb-1" style="letter-spacing: 0.08em;">
                    <i class="fa-solid fa-chart-pie me-1"></i> SIKAK UMI // ANALYTICS OVERVIEW
                </div>
                <h2 class="page-title mb-1 fs-2">Dashboard Administrator</h2>
                <p class="text-secondary mb-0">
                    Ringkasan statistik alumni per fakultas &amp; program studi, status verifikasi, serta persebaran mahasiswa.
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('alumni.index') }}" class="btn btn-primary btn-sm quick-pill px-3">
                    <i class="fa-solid fa-graduation-cap me-1"></i> Kelola Alumni
                </a>
                <a href="{{ route('tracer-alumni.index') }}" class="btn btn-outline-primary btn-sm quick-pill px-3">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Tracer Alumni
                </a>
                <a href="{{ route('admin.kuisioner.index') }}" class="btn btn-outline-info btn-sm quick-pill px-3">
                    <i class="fa-solid fa-list-check me-1"></i> Kuisioner
                </a>
                <a href="{{ route('admin.download.index') }}" class="btn btn-outline-success btn-sm quick-pill px-3">
                    <i class="fa-solid fa-file-arrow-down me-1"></i> Download
                </a>
            </div>
        </div>
    </div>

    <!-- KPI Cards Row -->
    @php
        $approvedPercent = $alumni > 0 ? round(($approvedAlumni / $alumni) * 100) : 0;
    @endphp
    <div class="row row-cards mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card dash-card kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="dash-avatar bg-primary text-white">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </span>
                        <span class="badge bg-primary-lt">{{ $approvedPercent }}% Terverifikasi</span>
                    </div>
                    <div class="text-secondary small fw-medium mb-1">Total Alumni</div>
                    <div class="kpi-value count-up" data-target="{{ $alumni }}">{{ $alumni }}</div>
                    <div class="progress progress-sm mt-3 mb-2">
                        <div class="progress-bar bg-primary" style="width: {{ $approvedPercent }}%"></div>
                    </div>
                    <a href="{{ route('alumni.index') }}" class="d-flex justify-content-between align-items-center text-decoration-none small fw-medium dash-link-arrow">
                        <span>Lihat Data Alumni</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card dash-card kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="dash-avatar bg-azure text-white">
                            <i class="fa-solid fa-users"></i>
                        </span>
                        <span class="badge bg-azure-lt">Akun Aktif</span>
                    </div>
                    <div class="text-secondary small fw-medium mb-1">Total Pengguna</div>
                    <div class="kpi-value count-up" data-target="{{ $user }}">{{ $user }}</div>
                    <div class="text-muted small mt-3 mb-2">Admin, Fakultas &amp; Alumni</div>
                    <a href="{{ route('kelolauser.index') }}" class="d-flex justify-content-between align-items-center text-decoration-none small fw-medium dash-link-arrow">
                        <span>Kelola Pengguna</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card dash-card kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="dash-avatar bg-green text-white">
                            <i class="fa-solid fa-user-graduate"></i>
                        </span>
                        <span class="badge bg-green-lt">Terdata</span>
                    </div>
                    <div class="text-secondary small fw-medium mb-1">Total Mahasiswa</div>
                    <div class="kpi-value count-up" data-target="{{ $mahasiswa }}">{{ $mahasiswa }}</div>
                    <div class="text-muted small mt-3 mb-2">Basis Data Kemahasiswaan</div>
                    <a href="{{ route('mahasiswa.index') }}" class="d-flex justify-content-between align-items-center text-decoration-none small fw-medium dash-link-arrow">
                        <span>Lihat Mahasiswa</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card dash-card kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="dash-avatar bg-danger text-white">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </span>
                        <span class="badge bg-danger-lt">Perlu Tindakan</span>
                    </div>
                    <div class="text-secondary small fw-medium mb-1">Alumni Pending</div>
                    <div class="kpi-value count-up" data-target="{{ $pending }}">{{ $pending }}</div>
                    <div class="text-muted small mt-3 mb-2">Menunggu Persetujuan Admin</div>
                    <a href="{{ route('alumni.index') }}" class="d-flex justify-content-between align-items-center text-decoration-none small fw-medium text-danger dash-link-arrow">
                        <span>Verifikasi Sekarang</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: TOTAL ALUMNI PER FAKULTAS & PER PROGRAM STUDI -->
    <div class="row row-cards mb-4">
        <!-- Total Alumni Per Fakultas -->
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fa-solid fa-building-columns me-2 text-primary"></i>Total Alumni Per Fakultas
                        </h3>
                        <div class="text-secondary small">{{ $alumniPerFakultas->count() }} Fakultas tercatat</div>
                    </div>
                    <ul class="nav nav-pills nav-sm" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active py-1 px-2" data-bs-toggle="tab" data-bs-target="#fak-list-tab" type="button">
                                <i class="fa-solid fa-list me-1"></i>Daftar
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link py-1 px-2" data-bs-toggle="tab" data-bs-target="#fak-chart-tab" type="button">
                                <i class="fa-solid fa-chart-pie me-1"></i>Grafik
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="fak-list-tab">
                            @if ($alumniPerFakultas->isEmpty())
                                <div class="text-center text-muted py-5">
                                    <i class="fa-solid fa-inbox fs-2 mb-2 d-block"></i>
                                    Belum ada data alumni per fakultas.
                                </div>
                            @else
                                @php $maxFak = max(1, (int) $alumniPerFakultas->max('total')); @endphp
                                <div class="breakdown-scroll">
                                    @foreach ($alumniPerFakultas as $fak)
                                        @php
                                            $pct = round(($fak->total / $maxFak) * 100);
                                            $share = $alumni > 0 ? round(($fak->total / $alumni) * 100, 1) : 0;
                                        @endphp
                                        <div class="breakdown-row mb-2">
                                            <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                                <div class="fw-semibold text-truncate">{{ $fak->nama_fakultas }}</div>
                                                <div class="d-flex align-items-center gap-1 shrink-0">
                                                    <span class="badge bg-teal-lt" title="Approved">{{ $fak->approved }} Approved</span>
                                                    @if ($fak->pending > 0)
                                                        <span class="badge bg-warning-lt" title="Pending">{{ $fak->pending }} Pending</span>
                                                    @endif
                                                    <span class="badge bg-primary text-white ms-1">{{ $fak->total }}</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress progress-sm flex-fill">
                                                    <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="text-muted small" style="min-width: 42px; text-align: right;">{{ $share }}%</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="fak-chart-tab">
                            <div id="chart-alumni-fakultas" style="min-height: 360px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Alumni Per Prodi -->
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fa-solid fa-book-bookmark me-2 text-teal"></i>Total Alumni Per Program Studi
                        </h3>
                        <div class="text-secondary small">{{ $alumniPerProdi->count() }} Program Studi terdaftar</div>
                    </div>
                    <ul class="nav nav-pills nav-sm" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active py-1 px-2" data-bs-toggle="tab" data-bs-target="#prodi-list-tab" type="button">
                                <i class="fa-solid fa-list me-1"></i>Daftar
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link py-1 px-2" data-bs-toggle="tab" data-bs-target="#prodi-chart-tab" type="button">
                                <i class="fa-solid fa-chart-bar me-1"></i>Grafik
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="prodi-list-tab">
                            @if ($alumniPerProdi->isEmpty())
                                <div class="text-center text-muted py-5">
                                    <i class="fa-solid fa-inbox fs-2 mb-2 d-block"></i>
                                    Belum ada data program studi.
                                </div>
                            @else
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </span>
                                    <input type="text"
                                           id="search-prodi-input"
                                           class="form-control form-control-sm"
                                           placeholder="Cari program studi...">
                                </div>

                                @php $maxProdi = max(1, (int) $alumniPerProdi->max('total')); @endphp
                                <div class="breakdown-scroll" id="prodi-breakdown-list" style="max-height: 338px;">
                                    @foreach ($alumniPerProdi as $prodi)
                                        @php
                                            $pct = round(($prodi->total / $maxProdi) * 100);
                                            $share = $alumni > 0 ? round(($prodi->total / $alumni) * 100, 1) : 0;
                                        @endphp
                                        <div class="breakdown-row mb-2 prodi-item" data-name="{{ strtolower($prodi->nama_prodi . ' ' . $prodi->kd_prodi) }}">
                                            <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                                <div class="fw-semibold text-truncate">
                                                    @if ($prodi->kd_prodi)
                                                        <span class="badge bg-secondary-lt me-1">{{ $prodi->kd_prodi }}</span>
                                                    @endif
                                                    {{ $prodi->nama_prodi }}
                                                </div>
                                                <div class="d-flex align-items-center gap-1 shrink-0">
                                                    <span class="badge bg-teal-lt">{{ $prodi->approved }} Approved</span>
                                                    @if ($prodi->pending > 0)
                                                        <span class="badge bg-warning-lt">{{ $prodi->pending }} Pending</span>
                                                    @endif
                                                    <span class="badge bg-teal text-white ms-1">{{ $prodi->total }}</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress progress-sm flex-fill">
                                                    <div class="progress-bar bg-teal" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="text-muted small" style="min-width: 42px; text-align: right;">{{ $share }}%</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="prodi-chart-tab">
                            <div class="chart-scroll" style="max-height: 380px;">
                                <div id="chart-alumni-prodi"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3: TREN ALUMNI PER STAMBUK & MAHASISWA PER TAHUN MASUK -->
    <div class="row row-cards mb-4">
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fa-solid fa-chart-column me-2 text-primary"></i>Jumlah Alumni Per Stambuk (Approved)
                    </h3>
                </div>
                <div class="card-body">
                    <div id="chart-tasks-overview"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fa-solid fa-calendar-days me-2 text-azure"></i>Jumlah Mahasiswa Per Tahun Masuk
                    </h3>
                </div>
                <div class="card-body">
                    <div id="bar-chart-mahasiswa-per-tahun"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 4: SEBARAN GEOGRAFIS MAHASISWA -->
    <div class="card dash-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="card-title mb-0">
                    <i class="fa-solid fa-map-location-dot me-2 text-success"></i>Sebaran Geografis Mahasiswa
                </h3>
                <div class="text-secondary small">Filter tahun masuk untuk melihat distribusi asal kota dan provinsi secara interaktif.</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label for="year-filter" class="form-label mb-0 small fw-semibold text-nowrap">Tahun Masuk:</label>
                <select id="year-filter" class="form-select form-select-sm" style="min-width: 170px;">
                    <option value="">Semua Tahun</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="row row-cards">
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h4 class="fw-semibold fs-4 text-center mb-2">Proporsi Mahasiswa Per Kota</h4>
                        <div id="simple-pie-chart"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h4 class="fw-semibold fs-4 text-center mb-2">Proporsi Mahasiswa Per Provinsi</h4>
                        <div id="provinsi-pie-chart"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h4 class="fw-semibold fs-4 text-center mb-2">Peringkat Kabupaten / Kota</h4>
                        <div class="chart-scroll">
                            <div id="bar-chart-city"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h4 class="fw-semibold fs-4 text-center mb-2">Peringkat Provinsi</h4>
                        <div class="chart-scroll">
                            <div id="bar-chart-province"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('graph')
<script>
    // 1. Lightweight rAF Cursor Spotlight (KPI cards only) & KPI Count-Up
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.kpi-card').forEach(card => {
            let rafId = null;
            card.addEventListener('mousemove', function(e) {
                if (rafId) return;
                const clientX = e.clientX;
                const clientY = e.clientY;
                rafId = requestAnimationFrame(() => {
                    const rect = card.getBoundingClientRect();
                    card.style.setProperty('--mouse-x', (clientX - rect.left) + 'px');
                    card.style.setProperty('--mouse-y', (clientY - rect.top) + 'px');
                    rafId = null;
                });
            });
        });

        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseInt(el.getAttribute('data-target') || '0', 10);
            if (!target || target <= 0) {
                el.textContent = '0';
                return;
            }
            const duration = 550;
            const startTime = performance.now();
            function tick(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            }
            requestAnimationFrame(tick);
        });

        // Live search Program Studi
        const prodiSearch = document.getElementById('search-prodi-input');
        if (prodiSearch) {
            prodiSearch.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                document.querySelectorAll('.prodi-item').forEach(item => {
                    const name = item.getAttribute('data-name') || '';
                    item.style.display = name.includes(q) ? '' : 'none';
                });
            });
        }
    });
</script>

<script>
    // 2. Alumni Per Fakultas & Per Prodi Charts (Lazy-rendered on tab click)
    document.addEventListener("DOMContentLoaded", function() {
        if (!window.ApexCharts) return;

        const fakData = @json($alumniPerFakultas);
        const prodiData = @json($alumniPerProdi);
        let fakChartRendered = false;
        let prodiChartRendered = false;

        const fakTabBtn = document.querySelector('[data-bs-target="#fak-chart-tab"]');
        if (fakTabBtn) {
            fakTabBtn.addEventListener('shown.bs.tab', function() {
                if (fakChartRendered) return;
                const fakEl = document.getElementById('chart-alumni-fakultas');
                if (fakEl && fakData.length > 0) {
                    fakChartRendered = true;
                    new ApexCharts(fakEl, {
                        chart: {
                            type: 'donut',
                            height: 360,
                            fontFamily: 'inherit',
                            animations: { enabled: false },
                        },
                        series: fakData.map(item => Number(item.total)),
                        labels: fakData.map(item => item.nama_fakultas),
                        colors: ['#206bc4', '#2fb344', '#f59f00', '#ae3ec9', '#d63939', '#0ca678', '#4299e1'],
                        legend: { position: 'bottom' },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '62%',
                                    labels: {
                                        show: true,
                                        total: { show: true, label: 'Total Alumni' }
                                    }
                                }
                            }
                        },
                        tooltip: { y: { formatter: val => val + ' Alumni' } }
                    }).render();
                }
            });
        }

        const prodiTabBtn = document.querySelector('[data-bs-target="#prodi-chart-tab"]');
        if (prodiTabBtn) {
            prodiTabBtn.addEventListener('shown.bs.tab', function() {
                if (prodiChartRendered) return;
                const prodiEl = document.getElementById('chart-alumni-prodi');
                if (prodiEl && prodiData.length > 0) {
                    prodiChartRendered = true;
                    const chartHeight = Math.max(340, prodiData.length * 32);
                    new ApexCharts(prodiEl, {
                        chart: {
                            type: 'bar',
                            height: chartHeight,
                            fontFamily: 'inherit',
                            toolbar: { show: false },
                            animations: { enabled: false },
                        },
                        plotOptions: {
                            bar: { horizontal: true, borderRadius: 4, barHeight: '62%' }
                        },
                        series: [
                            { name: 'Approved', data: prodiData.map(item => Number(item.approved)) },
                            { name: 'Pending', data: prodiData.map(item => Number(item.pending)) }
                        ],
                        xaxis: { categories: prodiData.map(item => item.nama_prodi) },
                        colors: ['#0ca678', '#f59f00'],
                        dataLabels: { enabled: true },
                        legend: { position: 'top' },
                        grid: { strokeDashArray: 4 },
                        tooltip: { y: { formatter: val => val + ' Alumni' } }
                    }).render();
                }
            });
        }
    });
</script>

<script>
    // 3. Stambuk & Tahun Masuk Charts
    document.addEventListener("DOMContentLoaded", function() {
        if (!window.ApexCharts) return;

        new ApexCharts(document.getElementById('chart-tasks-overview'), {
            chart: {
                type: "bar",
                fontFamily: 'inherit',
                height: 320,
                toolbar: { show: false },
                animations: { enabled: false },
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%',
                    borderRadius: 5,
                }
            },
            dataLabels: { enabled: false },
            series: [{
                name: "Jumlah Alumni",
                data: @json($data)
            }],
            tooltip: {
                y: { formatter: val => val + ' Alumni' }
            },
            grid: { strokeDashArray: 4 },
            xaxis: {
                categories: @json($categories),
            },
            colors: ['#206bc4'],
        }).render();

        new ApexCharts(document.getElementById('bar-chart-mahasiswa-per-tahun'), {
            chart: {
                type: "bar",
                fontFamily: 'inherit',
                height: 320,
                toolbar: { show: false },
                animations: { enabled: false },
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%',
                    borderRadius: 5,
                }
            },
            dataLabels: { enabled: false },
            series: [{
                name: "Jumlah Mahasiswa",
                data: @json($countstahunmasuk)
            }],
            xaxis: {
                categories: @json($yearstahunmasuk),
            },
            colors: ['#4299e1'],
            grid: { strokeDashArray: 4 },
            tooltip: {
                y: { formatter: val => val + ' Mahasiswa' }
            }
        }).render();
    });
</script>

<script>
    // 4. Geographic Charts with Year Filter
    document.addEventListener("DOMContentLoaded", function() {
        const years = @json($years);
        const uniqueYears = [...new Set(years)].filter(Boolean).sort();
        const selectElement = document.getElementById("year-filter");

        uniqueYears.forEach(year => {
            const option = document.createElement("option");
            option.value = year;
            option.textContent = year;
            selectElement.appendChild(option);
        });

        if (!window.ApexCharts) return;

        const cityLabels = {!! json_encode($labels) !!};
        const cityValues = {!! json_encode($values) !!};
        const cityYears = {!! json_encode($years) !!};

        const provinceNames = {!! json_encode($province_names) !!};
        const provinceValues = {!! json_encode($province_values) !!};
        const provinceYears = {!! json_encode($province_years) !!};

        function aggregateByKey(keys, values, yearsArr, selectedYear = '') {
            const totals = {};
            keys.forEach((key, index) => {
                if (selectedYear && String(yearsArr[index]) !== String(selectedYear)) {
                    return;
                }
                const label = key || 'Lainnya';
                totals[label] = (totals[label] || 0) + Number(values[index] || 0);
            });
            return Object.entries(totals).sort(([, a], [, b]) => b - a);
        }

        const sortedCityData = aggregateByKey(cityLabels, cityValues, cityYears);
        const sortedProvinceData = aggregateByKey(provinceNames, provinceValues, provinceYears);

        const piePalette = ["#206bc4", "#2fb344", "#f59f00", "#d63939", "#ae3ec9", "#0ca678", "#4299e1"];

        const cityPieChart = new ApexCharts(document.querySelector("#simple-pie-chart"), {
            chart: { type: "donut", height: 340, fontFamily: 'inherit', animations: { enabled: false } },
            series: sortedCityData.map(([, v]) => v),
            labels: sortedCityData.map(([k]) => k),
            colors: piePalette,
            legend: { position: 'bottom' },
            tooltip: { y: { formatter: val => Math.round(val) + " Mahasiswa" } }
        });
        cityPieChart.render();

        const provincePieChart = new ApexCharts(document.querySelector("#provinsi-pie-chart"), {
            chart: { type: "donut", height: 340, fontFamily: 'inherit', animations: { enabled: false } },
            series: sortedProvinceData.map(([, v]) => v),
            labels: sortedProvinceData.map(([k]) => k),
            colors: piePalette,
            legend: { position: 'bottom' },
            tooltip: { y: { formatter: val => Math.round(val) + " Mahasiswa" } }
        });
        provincePieChart.render();

        const cityBarChart = new ApexCharts(document.querySelector("#bar-chart-city"), {
            chart: {
                type: 'bar',
                height: Math.max(360, sortedCityData.length * 28),
                fontFamily: 'inherit',
                toolbar: { show: false },
                animations: { enabled: false },
            },
            plotOptions: {
                bar: { horizontal: true, borderRadius: 4 }
            },
            series: [{
                name: 'Jumlah Mahasiswa',
                data: sortedCityData.map(([, v]) => v)
            }],
            xaxis: {
                categories: sortedCityData.map(([k]) => k),
            },
            colors: ['#206bc4'],
            dataLabels: { enabled: true },
            grid: { strokeDashArray: 4 },
            tooltip: { y: { formatter: val => Math.round(val) + " Mahasiswa" } }
        });
        cityBarChart.render();

        const provinceBarChart = new ApexCharts(document.querySelector("#bar-chart-province"), {
            chart: {
                type: 'bar',
                height: Math.max(360, sortedProvinceData.length * 28),
                fontFamily: 'inherit',
                toolbar: { show: false },
                animations: { enabled: false },
            },
            plotOptions: {
                bar: { horizontal: true, borderRadius: 4 }
            },
            series: [{
                name: 'Jumlah Mahasiswa',
                data: sortedProvinceData.map(([, v]) => v)
            }],
            xaxis: {
                categories: sortedProvinceData.map(([k]) => k),
            },
            colors: ['#0ca678'],
            dataLabels: { enabled: true },
            grid: { strokeDashArray: 4 },
            tooltip: { y: { formatter: val => Math.round(val) + " Mahasiswa" } }
        });
        provinceBarChart.render();

        selectElement.addEventListener("change", function() {
            const selectedYear = this.value;
            const filteredCities = aggregateByKey(cityLabels, cityValues, cityYears, selectedYear);
            const filteredProvinces = aggregateByKey(provinceNames, provinceValues, provinceYears, selectedYear);

            cityPieChart.updateOptions({
                series: filteredCities.map(([, v]) => v),
                labels: filteredCities.map(([k]) => k),
            });
            provincePieChart.updateOptions({
                series: filteredProvinces.map(([, v]) => v),
                labels: filteredProvinces.map(([k]) => k),
            });
            cityBarChart.updateOptions({
                chart: { height: Math.max(360, filteredCities.length * 28) },
                series: [{ data: filteredCities.map(([, v]) => v) }],
                xaxis: { categories: filteredCities.map(([k]) => k) }
            });
            provinceBarChart.updateOptions({
                chart: { height: Math.max(360, filteredProvinces.length * 28) },
                series: [{ data: filteredProvinces.map(([, v]) => v) }],
                xaxis: { categories: filteredProvinces.map(([k]) => k) }
            });
        });
    });
</script>
@endpush
