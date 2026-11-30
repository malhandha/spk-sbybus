<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SPK Suroboyo Bus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-mini-width: 78px;
            --sidebar-bg: #172033;
            --sidebar-hover: #26344d;
            --primary: #2563eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #263247;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: white;
            z-index: 1050;
            transition: width .25s ease, transform .25s ease;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .sidebar-brand {
            height: 72px;
            display: flex;
            align-items: center;
            padding: 0 23px;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            white-space: nowrap;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            border-radius: 9px;
        }

        .brand-text {
            font-size: 15px;
            font-weight: 700;
        }

        .sidebar-section {
            padding: 24px 20px 9px;
            color: #8290a8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            white-space: nowrap;
        }

        .sidebar-menu {
            padding: 0 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #b8c3d5;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
            transition: .2s;
        }

        .sidebar-menu a i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-menu a:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        .sidebar-menu a.active {
            background: var(--primary);
            color: white;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 17px 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, .08);
            white-space: nowrap;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            min-width: 35px;
            border-radius: 50%;
            background: #334a70;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-info {
            min-width: 0;
            overflow: hidden;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-info small {
            color: #9aa9bf;
            font-size: 10px;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left .25s ease;
        }

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e9edf3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .toggle-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 19px;
            padding: 8px 12px 8px 0;
            cursor: pointer;
        }

        .toggle-btn:hover {
            color: var(--primary);
        }

        .topbar-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .content-wrapper {
            padding: 28px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h4 {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-heading p {
            font-size: 13px;
            color: #8490a3;
            margin: 0;
        }

        /* MINIMIZED SIDEBAR */
        body.sidebar-minimized .sidebar {
            width: var(--sidebar-mini-width);
        }

        body.sidebar-minimized .main-content {
            margin-left: var(--sidebar-mini-width);
        }

        body.sidebar-minimized .brand-text,
        body.sidebar-minimized .menu-text,
        body.sidebar-minimized .sidebar-section,
        body.sidebar-minimized .user-info {
            display: none;
        }

        body.sidebar-minimized .sidebar-brand {
            justify-content: center;
            padding: 0;
        }

        body.sidebar-minimized .sidebar-menu {
            padding: 0 10px;
        }

        body.sidebar-minimized .sidebar-menu a {
            justify-content: center;
            padding: 13px 0;
            gap: 0;
        }

        body.sidebar-minimized .sidebar-menu a i {
            margin: 0;
        }

        body.sidebar-minimized .sidebar-user {
            justify-content: center;
            padding: 17px 0;
        }

        /* Tooltip for minimized menu */
        body.sidebar-minimized .sidebar-menu a {
            position: relative;
        }

        body.sidebar-minimized .sidebar-menu a .menu-text {
            display: none;
        }

        /* MOBILE */
        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-width);
                transform: translateX(-100%);
            }

            .main-content,
            body.sidebar-minimized .main-content {
                margin-left: 0;
            }

            body.sidebar-mobile-open .sidebar {
                transform: translateX(0);
            }

            body.sidebar-mobile-open .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .45);
                z-index: 1040;
            }

            body.sidebar-minimized .sidebar {
                width: var(--sidebar-width);
            }

            body.sidebar-minimized .brand-text,
            body.sidebar-minimized .menu-text,
            body.sidebar-minimized .sidebar-section,
            body.sidebar-minimized .user-info {
                display: initial;
            }

            body.sidebar-minimized .sidebar-brand {
                justify-content: flex-start;
                padding: 0 23px;
            }

            body.sidebar-minimized .sidebar-menu {
                padding: 0 12px;
            }

            body.sidebar-minimized .sidebar-menu a {
                justify-content: flex-start;
                padding: 12px 14px;
            }

            body.sidebar-minimized .sidebar-user {
                justify-content: flex-start;
                padding: 17px 20px;
            }

            .topbar {
                padding: 0 16px;
            }

            .content-wrapper {
                padding: 20px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @if(auth()->check())

    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-bus"></i>
            </div>
            <span class="brand-text">SPK Suroboyo Bus</span>
        </div>

        <div class="sidebar-section">MENU UTAMA</div>

        <nav class="sidebar-menu">

            @if(Route::has('superadmin.dashboard'))
            <a href="{{ route('superadmin.dashboard') }}"
                class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}"
                title="Dashboard">
                <i class="fas fa-house"></i>
                <span class="menu-text">Dashboard</span>
            </a>
            @endif

            @if(Route::has('superadmin.users.index'))
            <a href="{{ route('superadmin.users.index') }}"
                class="{{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}"
                title="Kelola User">
                <i class="fas fa-users"></i>
                <span class="menu-text">Kelola User</span>
            </a>
            @endif

            @if(Route::has('superadmin.operators.index'))
            <a href="{{ route('superadmin.operators.index') }}"
                class="{{ request()->routeIs('superadmin.operators.*') ? 'active' : '' }}"
                title="Kelola Operator">
                <i class="fas fa-building"></i>
                <span class="menu-text">Kelola Operator</span>
            </a>
            @endif

            @if(Route::has('superadmin.buses.index'))
            <a href="{{ route('superadmin.buses.index') }}"
                class="menu-link {{ request()->routeIs('superadmin.buses.*') ? 'active' : '' }}">
                <i class="bi bi-bus-front-fill"></i>
                <span class="menu-text">Manajemen Bus</span>
            </a>
            @endif


            @if(Route::has('superadmin.routes.index'))
            <a href="{{ route('superadmin.routes.index') }}"
                class="nav-link {{ request()->routeIs('superadmin.routes.*') ? 'active' : '' }}">
                <i class="fas fa-route"></i>
                <span class="menu-text ">Kelola Rute</span>
            </a>
            @endif

            @if(Route::has('superadmin.criterias.index'))
            <a href="{{ route('superadmin.criterias.index') }}"
                class="{{ request()->routeIs('superadmin.criterias.*') ? 'active' : '' }}"
                title="Kelola Kriteria">
                <i class="fas fa-list-check"></i>
                <span class="menu-text">Kelola Kriteria</span>
            </a>
            @endif

            <div class="sidebar-section">PERHITUNGAN SPK</div>

            @if(Route::has('superadmin.ahp.index'))
            <a href="{{ route('superadmin.ahp.index') }}"
                class="{{ request()->routeIs('superadmin.ahp.*') ? 'active' : '' }}"
                title="Profil AHP">
                <i class="fas fa-scale-balanced"></i>
                <span class="menu-text">Profil AHP</span>
            </a>
            @endif

            @if(Route::has('superadmin.assessments.index'))
            <a href="{{ route('superadmin.assessments.index') }}"
                class="{{ request()->routeIs('superadmin.assessments.*') ? 'active' : '' }}"
                title="Penilaian Bus">
                <i class="fas fa-clipboard-list"></i>
                <span class="menu-text">Penilaian Bus</span>
            </a>
            @endif

            @if(Route::has('superadmin.calculations.index'))
            <a href="{{ route('superadmin.calculations.index') }}"
                class="{{ request()->routeIs('superadmin.calculations.*') ? 'active' : '' }}"
                title="Perhitungan SPK">
                <i class="fas fa-calculator"></i>
                <span class="menu-text">Perhitungan SPK</span>
            </a>
            @endif

            @if(Route::has('superadmin.results.index'))
            <a href="{{ route('superadmin.results.index') }}"
                class="{{ request()->routeIs('superadmin.results.*') ? 'active' : '' }}"
                title="Hasil Ranking">
                <i class="fas fa-ranking-star"></i>
                <span class="menu-text">Hasil Ranking</span>
            </a>
            @endif

            @if(Route::has('superadmin.history.index'))
            <a href="{{ route('superadmin.history.index') }}"
                class="{{ request()->routeIs('superadmin.history.*') ? 'active' : '' }}"
                title="Riwayat Perhitungan">
                <i class="fas fa-clock-rotate-left"></i>
                <span class="menu-text">Riwayat Perhitungan</span>
            </a>
            @endif

        </nav>

        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->role->name ?? 'User' }}</small>
            </div>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main-content">

        <header class="topbar">

            <div class="topbar-left">
                <button type="button" class="toggle-btn" id="sidebarToggle"
                    aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>

                <h5 class="topbar-title">
                    @yield('page-title', 'Dashboard')
                </h5>
            </div>

            <div class="dropdown">
                <button class="btn btn-light btn-sm dropdown-toggle"
                    type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i>
                    {{ auth()->user()->name }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </header>

        <div class="content-wrapper">

            @hasSection('page-heading')
            <div class="page-heading">
                @yield('page-heading')
            </div>
            @endif

            @yield('content')

        </div>

    </main>

    @else

    @yield('content')

    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const toggleButton = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        if (toggleButton) {
            toggleButton.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    document.body.classList.toggle('sidebar-mobile-open');
                } else {
                    document.body.classList.toggle('sidebar-minimized');
                }
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function() {
                document.body.classList.remove('sidebar-mobile-open');
            });
        }
    </script>

    @stack('scripts')

</body>

</html>