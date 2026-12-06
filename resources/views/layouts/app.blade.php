
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SPK Suroboyo Bus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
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
            border-bottom: 1px solid rgba(255,255,255,.08);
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
            border-top: 1px solid rgba(255,255,255,.08);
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
                background: rgba(0,0,0,.45);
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

    @auth

        
@php
    $roleName = auth()->user()->role?->name ?? '';

    /*
    |--------------------------------------------------------------------------
    | MENU BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    | Semua role menggunakan route dashboard yang sama.
    | Menu fitur menggunakan route yang sudah tersedia.
    */

    $menus = [

        // =========================================================
        // ADMIN
        // =========================================================
        'Admin' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => 'dashboard',
                        'icon' => 'fas fa-house',
                    ],
                    [
                        'label' => 'Kelola User',
                        'route' => 'superadmin.users.index',
                        'active' => 'superadmin.users.*',
                        'icon' => 'fas fa-users',
                    ],
                    [
                        'label' => 'Kelola Operator',
                        'route' => 'superadmin.operators.index',
                        'active' => 'superadmin.operators.*',
                        'icon' => 'fas fa-building',
                    ],
                    [
                        'label' => 'Manajemen Bus',
                        'route' => 'superadmin.buses.index',
                        'active' => 'superadmin.buses.*',
                        'icon' => 'bi bi-bus-front-fill',
                    ],
                    [
                        'label' => 'Kelola Rute',
                        'route' => 'superadmin.routes.index',
                        'active' => 'superadmin.routes.*',
                        'icon' => 'fas fa-route',
                    ],
                    [
                        'label' => 'Kelola Kriteria',
                        'route' => 'superadmin.criterias.index',
                        'active' => 'superadmin.criterias.*',
                        'icon' => 'fas fa-list-check',
                    ],
                ],
            ],
            [
                'section' => 'PERHITUNGAN SPK',
                'items' => [
                    [
                        'label' => 'Profil AHP',
                        'route' => 'superadmin.ahp.index',
                        'active' => 'superadmin.ahp.*',
                        'icon' => 'fas fa-scale-balanced',
                    ],
                    [
                        'label' => 'Penilaian Bus',
                        'route' => 'superadmin.assessments.index',
                        'active' => 'superadmin.assessments.*',
                        'icon' => 'fas fa-clipboard-list',
                    ],
                    [
                        'label' => 'Perhitungan SPK',
                        'route' => 'superadmin.calculations.index',
                        'active' => 'superadmin.calculations.*',
                        'icon' => 'fas fa-calculator',
                    ],
                    [
                        'label' => 'Hasil Ranking',
                        'route' => 'superadmin.results.index',
                        'active' => 'superadmin.results.*',
                        'icon' => 'fas fa-ranking-star',
                    ],
                    [
                        'label' => 'Riwayat Perhitungan',
                        'route' => 'superadmin.history.index',
                        'active' => 'superadmin.history.*',
                        'icon' => 'fas fa-clock-rotate-left',
                    ],
                    [
                        'label' => 'Reporting',
                        'route' => 'superadmin.reporting.index',
                        'active' => 'superadmin.reporting.*',
                        'icon' => 'fas fa-file-alt',
                    ],
                ],
            ],
        ],

        // =========================================================
        // USER
        // =========================================================
        'User' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => 'dashboard',
                        'icon' => 'fas fa-house',
                    ],
                    [
                        'label' => 'Penilaian Bus',
                        'route' => 'superadmin.assessments.index',
                        'active' => 'superadmin.assessments.*',
                        'icon' => 'fas fa-clipboard-list',
                    ],
                ],
            ],
        ],

        // =========================================================
        // MANAGER
        // =========================================================
        'Manager' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => 'dashboard',
                        'icon' => 'fas fa-house',
                    ],
                    [
                        'label' => 'Hasil Ranking',
                        'route' => 'superadmin.results.index',
                        'active' => 'superadmin.results.*',
                        'icon' => 'fas fa-ranking-star',
                    ],
                    [
                        'label' => 'Riwayat Perhitungan',
                        'route' => 'superadmin.history.index',
                        'active' => 'superadmin.history.*',
                        'icon' => 'fas fa-clock-rotate-left',
                    ],
                    [
                        'label' => 'Reporting',
                        'route' => 'superadmin.reporting.index',
                        'active' => 'superadmin.reporting.*',
                        'icon' => 'fas fa-file-alt',
                    ],
                ],
            ],
        ],

        // =========================================================
        // KEPALA CABANG
        // =========================================================
        'Kepala Cabang' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => 'dashboard',
                        'icon' => 'fas fa-house',
                    ],
                    [
                        'label' => 'Hasil Ranking',
                        'route' => 'superadmin.results.index',
                        'active' => 'superadmin.results.*',
                        'icon' => 'fas fa-ranking-star',
                    ],
                    [
                        'label' => 'Riwayat Perhitungan',
                        'route' => 'superadmin.history.index',
                        'active' => 'superadmin.history.*',
                        'icon' => 'fas fa-clock-rotate-left',
                    ],
                    [
                        'label' => 'Reporting',
                        'route' => 'superadmin.reporting.index',
                        'active' => 'superadmin.reporting.*',
                        'icon' => 'fas fa-file-alt',
                    ],
                ],
            ],
        ],

    ];

    // Ambil menu sesuai role pengguna yang sedang login.
    $visibleGroups = $menus[$roleName] ?? [];
@endphp


        <aside class="sidebar">

            <div class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fas fa-bus"></i>
                </div>

                <span class="brand-text">SPK Suroboyo Bus</span>
            </div>

            <nav class="sidebar-menu">

                @foreach ($visibleGroups as $group)

                    <div class="sidebar-section">
                        {{ $group['section'] }}
                    </div>

                    @foreach ($group['items'] as $menu)

                        @if (Route::has($menu['route']))

                            <a href="{{ route($menu['route']) }}"
                                class="{{ request()->routeIs($menu['active']) ? 'active' : '' }}"
                                title="{{ $menu['label'] }}">

                                <i class="{{ $menu['icon'] }}"></i>

                                <span class="menu-text">
                                    {{ $menu['label'] }}
                                </span>

                            </a>

                        @endif

                    @endforeach

                @endforeach

            </nav>

            <div class="sidebar-user">

                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ $roleName ?: 'User' }}</small>
                </div>

            </div>

        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <main class="main-content">

            <header class="topbar">

                <div class="topbar-left">

                    <button type="button"
                        class="toggle-btn"
                        id="sidebarToggle"
                        aria-label="Toggle sidebar">

                        <i class="fas fa-bars"></i>

                    </button>

                    <h5 class="topbar-title">
                        @yield('page-title', 'Dashboard')
                    </h5>

                </div>

                <div class="dropdown">

                    <button class="btn btn-light btn-sm dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">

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

    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const toggleButton = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        if (toggleButton) {
            toggleButton.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    document.body.classList.toggle('sidebar-mobile-open');
                } else {
                    document.body.classList.toggle('sidebar-minimized');
                }
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function () {
                document.body.classList.remove('sidebar-mobile-open');
            });
        }
    </script>

    @stack('scripts')

</body>
</html>
