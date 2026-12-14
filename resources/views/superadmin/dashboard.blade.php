@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .dashboard-page {
        color: #1e293b;
        width: 100%;
    }

    .dashboard-page .welcome {
        background: linear-gradient(110deg, #1e40af, #3b82f6);
        border-radius: 16px;
        padding: 28px;
        color: white;
        margin-bottom: 24px;
    }

    .dashboard-page .stat-card,
    .dashboard-page .content-card {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
    }

    .dashboard-page .stat-card {
        transition: .2s;
    }

    .dashboard-page .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
    }

    .dashboard-page .stat-icon {
        height: 45px;
        width: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .dashboard-page .stat-value {
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .dashboard-page .stat-label {
        color: #64748b;
        font-size: 13px;
    }

    .dashboard-page .section-title {
        font-weight: 700;
        font-size: 17px;
        margin-bottom: 4px;
    }

    .dashboard-page .section-subtitle {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .dashboard-page .chart-container {
        position: relative;
        width: 100%;
        height: 290px;
    }

    .dashboard-page .table {
        font-size: 13px;
        vertical-align: middle;
    }

    .dashboard-page .table th {
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }

    .dashboard-page .group-card {
        padding: 15px;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .dashboard-page .progress {
        height: 9px;
        border-radius: 20px;
        background: #e9eef5;
    }

    .dashboard-page .activity-item {
        display: flex;
        gap: 13px;
        padding: 14px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .dashboard-page .activity-item:last-child {
        border-bottom: none;
    }

    .dashboard-page .activity-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .dashboard-page .muted {
        color: #64748b;
    }

    .dashboard-page .empty-state {
        padding: 35px 15px;
        text-align: center;
        color: #94a3b8;
    }

    @media(max-width: 768px) {
        .dashboard-page .welcome {
            padding: 22px;
        }

        .dashboard-page .stat-card {
            padding: 16px;
        }
    }
</style>

<div class="dashboard-page">

    {{-- WELCOME --}}
    <section class="welcome">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-2">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h3>
                <p class="mb-0 opacity-75">
                    Dashboard monitoring Sistem Pendukung Keputusan
                    Prioritas Perawatan Armada Suroboyo Bus.
                </p>
            </div>

            <div class="text-end">
                <div class="small opacity-75">Tanggal</div>
                <div class="fw-semibold">
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-bus-front-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($statistics['total_buses']) }}</div>
                <div class="stat-label">Total Armada</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-buildings-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($statistics['total_operators']) }}</div>
                <div class="stat-label">Operator</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-clipboard-check-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($statistics['total_sessions']) }}</div>
                <div class="stat-label">Sesi Penilaian</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="bi bi-calculator-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($statistics['total_calculations']) }}</div>
                <div class="stat-label">Perhitungan TOPSIS</div>
            </div>
        </div>

        <div class="col-6 col-xl">
            <div class="stat-card">
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-list-check"></i>
                </div>
                <div class="stat-value">{{ number_format($statistics['total_criteria']) }}</div>
                <div class="stat-label">Kriteria</div>
            </div>
        </div>

    </div>

    {{-- FLEET CHART --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="content-card">
                <h5 class="section-title">Distribusi Armada</h5>
                <p class="section-subtitle">
                    Jumlah bus berdasarkan rute dan tipe kendaraan.
                </p>

                <div class="chart-container">
                    <canvas id="fleetChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="content-card">
                <h5 class="section-title">Informasi Administrator</h5>
                <p class="section-subtitle">
                    Akun yang sedang mengelola sistem.
                </p>

                <div class="text-center py-3">
                    <div class="rounded-circle bg-primary-subtle text-primary
                        d-flex justify-content-center align-items-center mx-auto mb-3"
                        style="height:75px;width:75px;font-size:30px;font-weight:700;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <h6 class="fw-bold mb-1">{{ auth()->user()->name }}</h6>
                    <span class="badge bg-primary-subtle text-primary">
                        Superadmin
                    </span>
                </div>

                <hr>

                <div class="mb-3">
                    <small class="muted">Email</small>
                    <div class="fw-semibold small">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="mb-3">
                    <small class="muted">Status akun</small>
                    <div>
                        <span class="badge bg-success">
                            {{ ucfirst(auth()->user()->status) }}
                        </span>
                    </div>
                </div>

                <div>
                    <small class="muted">Role</small>
                    <div class="fw-semibold small">
                        {{ auth()->user()->role?->name ?? 'Superadmin' }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ASSESSMENT PROGRESS --}}
    <div class="content-card mb-4">
        <h5 class="section-title">Progres Kelengkapan Penilaian</h5>
        <p class="section-subtitle">
            Kelengkapan pengisian lima kriteria pada setiap sesi penilaian.
        </p>

        @forelse($assessmentProgress as $progress)
            <div class="group-card">

                <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                    <div>
                        <div class="fw-bold">{{ $progress['name'] }}</div>
                        <small class="muted">
                            {{ $progress['operator'] }} |
                            {{ $progress['route'] }} |
                            {{ $progress['vehicle_type'] }}
                        </small>
                    </div>

                    <div class="text-end">
                        <div class="fw-bold">
                            {{ $progress['percentage'] }}%
                        </div>
                        <small class="muted">
                            {{ $progress['complete'] }} lengkap /
                            {{ $progress['incomplete'] }} belum lengkap
                        </small>
                    </div>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-success"
                        style="width: {{ $progress['percentage'] }}%">
                    </div>
                </div>

            </div>
        @empty
            <div class="empty-state">
                Belum ada sesi penilaian.
            </div>
        @endforelse
    </div>

    {{-- TOPSIS RESULTS --}}
    <div class="content-card mb-4">
        <h5 class="section-title">Hasil Perhitungan TOPSIS</h5>
        <p class="section-subtitle">
            Ranking ditampilkan secara terpisah berdasarkan sesi perhitungan.
        </p>

        @forelse($rankingGroups as $group)
            <div class="group-card">

                <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <div class="fw-bold">
                            {{ $group['run']->session?->assessment_name ?? 'Sesi #' . $group['run']->session_id }}
                        </div>
                        <small class="muted">
                            {{ $group['run']->operator?->operator_name ?? '-' }}
                            | {{ $group['run']->route?->route_code ?? '-' }}
                            | {{ $group['run']->vehicle_type }}
                        </small>
                    </div>

                    <div class="text-end">
                        <span class="badge bg-primary-subtle text-primary">
                            {{ $group['results']->count() }} Armada
                        </span>
                    </div>
                </div>

                @if($group['results']->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Ranking</th>
                                    <th>Kode Bus</th>
                                    <th>Nilai Preferensi</th>
                                    <th>Kategori Perawatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($group['results']->take(5) as $result)
                                    <tr>
                                        <td>
                                            @if($result->ranking == 1)
                                                <span class="badge bg-danger">
                                                    {{ $result->ranking }}
                                                </span>
                                            @else
                                                {{ $result->ranking }}
                                            @endif
                                        </td>
                                        <td class="fw-semibold">
                                            {{ $result->bus_code_snapshot }}
                                        </td>
                                        <td>
                                            {{ number_format((float) $result->preference_value, 6) }}
                                        </td>
                                        <td>
                                            {{ $result->maintenance_category ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        Belum ada hasil perhitungan pada sesi ini.
                    </div>
                @endif

            </div>
        @empty
            <div class="empty-state">
                Belum terdapat hasil perhitungan TOPSIS.
            </div>
        @endforelse
    </div>

    {{-- PRIORITY BUSES --}}
    <div class="content-card mb-4">
        <h5 class="section-title">Prioritas Perawatan Armada</h5>
        <p class="section-subtitle">
            Armada dengan ranking pertama dari setiap kelompok perhitungan terbaru.
        </p>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode Bus</th>
                        <th>Operator</th>
                        <th>Rute</th>
                        <th>Tipe</th>
                        <th>Nilai Preferensi</th>
                        <th>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($priorityBuses as $bus)
                        <tr>
                            <td class="fw-bold">{{ $bus['bus_code'] }}</td>
                            <td>{{ $bus['operator'] }}</td>
                            <td>{{ $bus['route'] }}</td>
                            <td>{{ $bus['vehicle_type'] }}</td>
                            <td>
                                {{ number_format((float) $bus['preference_value'], 6) }}
                            </td>
                            <td>
                                <span class="badge bg-danger-subtle text-danger">
                                    {{ $bus['maintenance_category'] ?? 'Prioritas 1' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center muted py-4">
                                Belum ada hasil ranking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RECENT ACTIVITIES --}}
    <div class="row g-3">

        <div class="col-lg-6">
            <div class="content-card">
                <h5 class="section-title">Penilaian Terbaru</h5>
                <p class="section-subtitle">
                    Lima sesi penilaian terakhir.
                </p>

                @forelse($recentSessions as $session)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-semibold small">
                                {{ $session->assessment_name }}
                            </div>
                            <small class="muted">
                                {{ $session->operator?->operator_name ?? '-' }}
                                | {{ $session->route?->route_code ?? '-' }}
                                | {{ $session->vehicle_type }}
                            </small>
                            <div class="muted" style="font-size:11px">
                                {{ $session->assessed_at?->format('d/m/Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">Belum ada aktivitas.</div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-card">
                <h5 class="section-title">Perhitungan Terbaru</h5>
                <p class="section-subtitle">
                    Lima proses perhitungan TOPSIS terakhir.
                </p>

                @forelse($recentCalculations as $run)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-calculator"></i>
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-semibold small">
                                {{ $run->operator?->operator_name ?? '-' }}
                                - {{ $run->route?->route_code ?? '-' }}
                            </div>
                            <small class="muted">
                                {{ $run->vehicle_type }}
                                | CR: {{ $run->consistency_ratio }}
                            </small>
                            <div class="muted" style="font-size:11px">
                                {{ $run->calculated_at?->format('d/m/Y H:i') ?? '-' }}
                            </div>
                        </div>

                        <span class="badge bg-secondary-subtle text-secondary align-self-start">
                            {{ $run->calculation_status }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state">Belum ada perhitungan.</div>
                @endforelse
            </div>
        </div>

    </div>

    <footer class="text-center muted small mt-4">
        &copy; {{ date('Y') }} SPK Suroboyo Bus.
        Sistem Pendukung Keputusan Prioritas Perawatan Armada.
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const fleetData = @json($fleetDistribution);

    const labels = [...new Set(fleetData.map(item => item.route_code))];
    const types = [...new Set(fleetData.map(item => item.vehicle_type))];

    const datasets = types.map((type) => ({
        label: type,
        data: labels.map(route => {
            const found = fleetData.find(item =>
                item.route_code === route &&
                item.vehicle_type === type
            );

            return found ? Number(found.total) : 0;
        }),
        borderWidth: 1,
        borderRadius: 6
    }));

    const fleetCanvas = document.getElementById('fleetChart');

    if (fleetCanvas) {
        new Chart(fleetCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

});
</script>

@endsection
