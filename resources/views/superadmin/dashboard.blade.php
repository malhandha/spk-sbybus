
@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .dashboard-page {
        width: 100%;
        max-width: none;
        color: #1e293b;
    }

    .dashboard-page .welcome {
        background: linear-gradient(110deg, #1d4ed8, #2563eb);
        color: white;
        border-radius: 16px;
        padding: 28px 30px;
        margin-bottom: 28px;
    }

    .dashboard-page .welcome h3 {
        font-weight: 700;
    }

    .dashboard-page .stat-card {
        display: block;
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
        transition: .2s;
        text-decoration: none;
        color: inherit;
    }

    .dashboard-page .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(15, 23, 42, .07);
        color: inherit;
    }

    .dashboard-page .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 18px;
    }

    .dashboard-page .stat-card h3 {
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 20px;
    }

    .dashboard-page .stat-card p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .dashboard-page .content-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 15px;
        padding: 24px;
        height: 100%;
    }

    .dashboard-page .module-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px 0;
        border-bottom: 1px solid #edf0f5;
        text-decoration: none;
        color: inherit;
        transition: .2s;
    }

    .dashboard-page .module-item:last-child {
        border-bottom: none;
    }

    .dashboard-page .module-item:hover {
        color: #2563eb;
    }

    .dashboard-page .module-icon {
        width: 43px;
        height: 43px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .dashboard-page .module-item h6 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .dashboard-page .module-item small {
        color: #64748b;
    }

    .dashboard-page .avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1d4ed8;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        font-size: 25px;
        margin: auto;
    }
</style>

<div class="dashboard-page">

    {{-- WELCOME --}}
    <section class="welcome">
        <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
        <p class="mb-0 opacity-75">
            Kelola data dan pantau sistem pendukung keputusan
            pemeliharaan armada Suroboyo Bus melalui dashboard ini.
        </p>
    </section>

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <a href="{{ route('superadmin.users.index') }}" class="stat-card">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3>Manajemen Akun</h3>
                <p>Pengelolaan akun pengguna sistem</p>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('superadmin.operators.index') }}" class="stat-card">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-building"></i>
                </div>
                <h3>Manajemen Operator</h3>
                <p>Pengelolaan data operator bus</p>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('superadmin.criterias.index') }}" class="stat-card">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-list-check"></i>
                </div>
                <h3>Manajemen Kriteria</h3>
                <p>Pengaturan kriteria penilaian SPK</p>
            </a>
        </div>

    </div>

    {{-- CONTENT --}}
    <div class="row g-3">

        <div class="col-lg-7">
            <div class="content-card">

                <h5 class="fw-bold mb-1">Informasi Sistem</h5>
                <p class="text-muted small mb-3">
                    Gambaran umum sistem yang sedang dikelola.
                </p>

                <a href="{{ route('superadmin.users.index') }}" class="module-item">
                    <div class="module-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h6>Manajemen Akun</h6>
                        <small>Kelola pengguna dan hak akses sistem.</small>
                    </div>
                </a>

                <a href="{{ route('superadmin.operators.index') }}" class="module-item">
                    <div class="module-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h6>Manajemen Operator</h6>
                        <small>Kelola data operator yang terdaftar.</small>
                    </div>
                </a>

                <a href="{{ route('superadmin.criterias.index') }}" class="module-item">
                    <div class="module-icon">
                        <i class="bi bi-list-check"></i>
                    </div>
                    <div>
                        <h6>Manajemen Kriteria</h6>
                        <small>Kelola kriteria dalam perhitungan SPK.</small>
                    </div>
                </a>

            </div>
        </div>

        <div class="col-lg-5">
            <div class="content-card">

                <h5 class="fw-bold mb-3">Informasi Administrator</h5>

                <div class="text-center py-3">

                    <div class="avatar mb-3">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <h6 class="fw-bold mb-1">
                        {{ auth()->user()->name }}
                    </h6>

                    <p class="text-muted small mb-3">Superadmin</p>

                    <hr>

                    <div class="text-start small">

                        <div class="mb-3">
                            <span class="text-muted">Email</span>
                            <div class="fw-semibold">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted">Status Akun</span>
                            <div>
                                <span class="badge bg-success">
                                    {{ ucfirst(auth()->user()->status) }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <span class="text-muted">Role</span>
                            <div class="fw-semibold">
                                {{ auth()->user()->role?->name ?? 'Superadmin' }}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    <footer class="text-center text-muted small mt-4">
        &copy; {{ date('Y') }} SPK Suroboyo Bus. All rights reserved.
    </footer>

</div>

@endsection
