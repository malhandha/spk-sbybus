
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Superadmin - SPK Suroboyo Bus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f4f7fb;
            font-family: 'Segoe UI', sans-serif;
            color: #1e293b;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #14213d;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #2563eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .brand h5 {
            font-size: 15px;
            margin: 0;
            font-weight: 700;
        }

        .brand small {
            color: #a8b5cc;
            font-size: 11px;
        }

        .menu-label {
            color: #8190aa;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 30px 12px 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #2563eb;
            color: white;
        }

        .menu-link i { font-size: 17px; }

        .main-content {
            margin-left: 260px;
            padding: 28px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h4 {
            font-weight: 700;
            margin: 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .welcome {
            background: linear-gradient(110deg, #1d4ed8, #2563eb);
            color: white;
            border-radius: 16px;
            padding: 28px 30px;
            margin-bottom: 28px;
        }

        .welcome h3 { font-weight: 700; }

        .stat-card {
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

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(15, 23, 42, .07);
            color: inherit;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .stat-card h3 {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 20px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        .content-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 24px;
            height: 100%;
        }

        .module-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #edf0f5;
            text-decoration: none;
            color: inherit;
            transition: .2s;
        }

        .module-item:last-child { border-bottom: none; }

        .module-item:hover { color: #2563eb; }

        .module-icon {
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

        .module-item h6 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .module-item small { color: #64748b; }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 25px;
            }

            .brand-text,
            .menu-label,
            .menu-link span {
                display: none;
            }

            .menu-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main-content {
                margin-left: 75px;
                padding: 22px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-bus-front-fill"></i>
            </div>

            <div class="brand-text">
                <h5>SPK Suroboyo Bus</h5>
                <small>Superadmin Panel</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('superadmin.dashboard') }}" class="menu-link active">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="menu-label">MANAJEMEN DATA</div>

        <a href="{{ route('superadmin.users.index') }}" class="menu-link">
            <i class="bi bi-people-fill"></i>
            <span>Manajemen Akun</span>
        </a>

        <a href="{{ route('superadmin.operators.index') }}" class="menu-link">
            <i class="bi bi-building"></i>
            <span>Manajemen Operator</span>
        </a>

        <a href="{{ route('superadmin.criterias.index') }}" class="menu-link">
            <i class="bi bi-list-check"></i>
            <span>Manajemen Kriteria</span>
        </a>

        <div class="menu-label">AKUN</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">
            <div>
                <h4>Dashboard</h4>
                <small class="text-muted">Ringkasan sistem SPK Suroboyo Bus</small>
            </div>

            <div class="user-profile">
                <div class="text-end">
                    <div class="fw-bold small">{{ auth()->user()->name }}</div>
                    <small class="text-muted">Superadmin</small>
                </div>

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome">
            <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
            <p class="mb-0 opacity-75">
                Kelola data dan pantau sistem pendukung keputusan
                pemeliharaan armada Suroboyo Bus melalui dashboard ini.
            </p>
        </section>

        <!-- STATISTICS -->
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

        <!-- CONTENT -->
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
                        <div class="avatar mx-auto mb-3" style="width:70px;height:70px;font-size:25px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <h6 class="fw-bold mb-1">{{ auth()->user()->name }}</h6>
                        <p class="text-muted small mb-3">Superadmin</p>

                        <hr>

                        <div class="text-start small">
                            <div class="mb-3">
                                <span class="text-muted">Email</span>
                                <div class="fw-semibold">{{ auth()->user()->email }}</div>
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

    </main>

</body>
</html>
