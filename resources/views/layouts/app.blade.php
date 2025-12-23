<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Aplikasi Presensi')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/university.css'])

    <style>
        :root {
            --primary: #1d4ed8;
            --primary-light: #3b82f6;
            --primary-dark: #1e40af;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
            --light: #f8fafc;
            --dark: #1e293b;
        }

        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 50%, #7dd3fc 100%) !important;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            min-height: 100vh;
            text-rendering: optimizeLegibility;
            overflow-x: hidden;
        }

        /* GPU acceleration for animated elements */
        .card-premium, .stat-card, .btn, .nav-link, .alert {
            backface-visibility: hidden;
            perspective: 1000px;
        }

        .card-premium {
            background: linear-gradient(145deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.12);
            padding: 24px;
        }

        .stat-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.08);
            transition: transform 0.15s ease-out;
            will-change: transform;
        }

        .stat-card:hover {
            transform: translate3d(0, -3px, 0);
        }

        .table-modern {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.1);
        }

        .table-modern thead th {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table-modern tbody tr {
            transition: background-color 0.1s ease-out;
        }

        .table-modern tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }

        .alert {
            border-radius: 12px !important;
            border: none !important;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%) !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(29, 78, 216, 0.25);
            transition: transform 0.12s ease-out, box-shadow 0.12s ease-out;
        }

        .btn-primary:hover {
            transform: translate3d(0, -1px, 0);
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%) !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(100, 116, 139, 0.25);
            transition: transform 0.12s ease-out, box-shadow 0.12s ease-out;
        }

        .btn-secondary:hover {
            transform: translate3d(0, -1px, 0);
            box-shadow: 0 4px 12px rgba(100, 116, 139, 0.3);
        }

        .btn-logout {
            color: #fff !important;
            font-weight: 500;
            transition: opacity 0.1s ease-out;
        }

        .btn-logout:hover {
            opacity: 0.9;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            transition: border-color 0.1s ease-out, box-shadow 0.1s ease-out;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-label {
            color: #374151;
            font-weight: 600;
            margin-bottom: 8px;
        }

        /* ===== HEADER - DESKTOP ===== */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            padding: 12px 0;
            border-bottom: 1px solid #1e40af;
            position: fixed;
            top: 0;
            z-index: 1050;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .header .container-fluid {
            max-width: none;
            padding: 0 20px;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .logo {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Desktop Navigation */
        .nav-desktop {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link {
            color: #ffffff !important;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.15s ease-out;
            font-weight: 500;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff !important;
        }

        /* Notification Button */
        .nav-notification-btn {
            color: #ffffff !important;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.1s ease-out;
            position: relative;
            border: none;
            background: transparent;
        }

        .nav-notification-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
        }

        .notification-badge {
            position: absolute;
            top: 2px;
            right: 4px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #1e40af;
        }

        .notification-menu {
            min-width: 300px;
            border: 1px solid #1e40af;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            background: #ffffff;
        }

        .notification-menu .dropdown-header {
            background: #1e40af;
            color: #ffffff;
            border-bottom: 1px solid #3b82f6;
            font-weight: 600;
            border-radius: 12px 12px 0 0;
        }

        .notification-menu .dropdown-item {
            padding: 12px 16px;
            transition: background-color 0.08s ease-out;
            color: #374151;
        }

        .notification-menu .dropdown-item:hover {
            background: #f0f9ff;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #ffffff;
            font-size: 1.25rem;
            padding: 10px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .mobile-menu-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* ===== MOBILE DRAWER ===== */
        .mobile-drawer-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1060;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-drawer-overlay.active {
            display: block;
            opacity: 1;
        }

        .mobile-drawer {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            max-width: 85vw;
            height: 100vh;
            background: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%);
            z-index: 1070;
            transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -4px 0 20px rgba(0, 0, 0, 0.3);
            overflow-y: auto;
        }

        .mobile-drawer.active {
            right: 0;
        }

        .mobile-drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .mobile-drawer-close {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            font-size: 1.25rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .mobile-drawer-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .mobile-drawer-nav {
            padding: 16px;
        }

        .mobile-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #ffffff;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: background 0.15s ease;
        }

        .mobile-nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .mobile-nav-item.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .mobile-nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .mobile-nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 16px 0;
        }

        .mobile-logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: calc(100% - 32px);
            margin: 16px;
            padding: 14px;
            background: rgba(239, 68, 68, 0.9);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .mobile-logout-btn:hover {
            background: #ef4444;
        }

        /* ===== BOTTOM NAVIGATION (Mobile Only) ===== */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 8px 0;
            padding-bottom: calc(8px + env(safe-area-inset-bottom));
            z-index: 1040;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
        }

        .bottom-nav-inner {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px 16px;
            color: #64748b;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.15s ease;
            min-width: 60px;
        }

        .bottom-nav-item i {
            font-size: 1.2rem;
        }

        .bottom-nav-item.active {
            color: #1d4ed8;
            background: rgba(29, 78, 216, 0.1);
        }

        .bottom-nav-item:hover {
            color: #1d4ed8;
        }

        /* ===== RESPONSIVE BREAKPOINTS ===== */
        @media (max-width: 992px) {
            .nav-desktop {
                gap: 2px;
            }

            .nav-link {
                padding: 6px 10px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-desktop {
                display: none;
            }

            .mobile-menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .bottom-nav {
                display: block;
            }

            .header {
                padding: 10px 0;
            }

            .logo {
                font-size: 16px;
            }

            .card-premium {
                padding: 16px;
                border-radius: 12px;
            }

            main.container-fluid {
                padding-left: 12px !important;
                padding-right: 12px !important;
                margin-bottom: 80px;
            }
        }

        @media (max-width: 576px) {
            .header .container-fluid {
                padding: 0 12px;
            }

            .logo {
                font-size: 14px;
            }

            .card-premium {
                padding: 12px;
            }

            main.container-fluid {
                padding-left: 8px !important;
                padding-right: 8px !important;
            }

            .notification-menu {
                min-width: 260px;
                right: -50px !important;
            }
        }

        /* ===== OPTIMIZED ANIMATIONS ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translate3d(0, 10px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translate3d(-20px, 0, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        /* Animation Classes - Simplified & Faster */
        .animate-slideInLeft,
        .animate-slideInRight,
        .animate-slideInTop {
            animation: slideIn 0.25s ease-out forwards;
        }

        .animate-scaleInCenter,
        .animate-zoomIn,
        .animate-bounceIn {
            animation: fadeIn 0.2s ease-out forwards;
        }

        .animate-swingInRightFwd {
            animation: fadeIn 0.25s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeIn 0.2s ease-out forwards;
        }

        /* Staggered animations - Reduced delays */
        .animate-delay-100 { animation-delay: 0.03s; }
        .animate-delay-200 { animation-delay: 0.06s; }
        .animate-delay-300 { animation-delay: 0.09s; }
        .animate-delay-400 { animation-delay: 0.12s; }
        .animate-delay-500 { animation-delay: 0.15s; }

        /* Page entrance - Faster */
        .page-enter {
            animation: fadeIn 0.25s ease-out forwards;
        }

        .card-enter {
            animation: fadeIn 0.2s ease-out forwards;
        }

        .stagger-children > * {
            opacity: 0;
            animation: fadeIn 0.2s ease-out forwards;
        }

        .stagger-children > *:nth-child(1) { animation-delay: 0.02s; }
        .stagger-children > *:nth-child(2) { animation-delay: 0.04s; }
        .stagger-children > *:nth-child(3) { animation-delay: 0.06s; }
        .stagger-children > *:nth-child(4) { animation-delay: 0.08s; }
        .stagger-children > *:nth-child(5) { animation-delay: 0.1s; }
        .stagger-children > *:nth-child(6) { animation-delay: 0.12s; }
        .stagger-children > *:nth-child(7) { animation-delay: 0.14s; }
        .stagger-children > *:nth-child(8) { animation-delay: 0.16s; }

        /* Responsive utility classes */
        .hide-mobile { display: block; }
        .show-mobile { display: none; }

        @media (max-width: 768px) {
            .hide-mobile { display: none !important; }
            .show-mobile { display: block !important; }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container-fluid">
            @auth
            <div class="header-inner">
                <div class="logo">KITPEYUT UNIVERSITY</div>

                <!-- Desktop Navigation -->
                <nav class="nav-desktop">
                    <!-- Notifications -->
                    <div class="dropdown">
                        <button class="btn btn-link nav-notification-btn" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu notification-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
                            <li><h6 class="dropdown-header">🔔 Notifikasi</h6></li>
                            @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                            <li>
                                <a class="dropdown-item {{ !$notification->read_at ? 'fw-bold' : '' }}" href="{{ route('notifications.index') }}">
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small><br>
                                    {{ \Illuminate\Support\Str::limit($notification->data['message'] ?? 'Notifikasi baru', 50) }}
                                </a>
                            </li>
                            @empty
                            <li><span class="dropdown-item-text">Tidak ada notifikasi baru</span></li>
                            @endforelse
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('notifications.index') }}">Lihat Semua</a></li>
                        </ul>
                    </div>

                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ auth()->user()->isDosen() ? route('dosen.enrollments.index') : route('mahasiswa.enrollments.index') }}" class="nav-link {{ request()->routeIs('dosen.enrollments.*', 'mahasiswa.enrollments.*') ? 'active' : '' }}">
                        Enrollment
                    </a>

                    <a href="{{ auth()->user()->isDosen() ? route('dosen.reports.index') : route('mahasiswa.reports.student') }}" class="nav-link {{ request()->routeIs('dosen.reports.*', 'mahasiswa.reports.*') ? 'active' : '' }}">
                        Laporan
                    </a>

                    <a href="{{ route('analytics.index') }}" class="nav-link {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                        Analytics
                    </a>

                    <a href="{{ auth()->user()->isDosen() ? route('dosen.profile') : route('mahasiswa.profile') }}" class="nav-link {{ request()->routeIs('dosen.profile', 'mahasiswa.profile') ? 'active' : '' }}">
                        Profil
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm ms-2">
                            Logout
                        </button>
                    </form>
                </nav>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" onclick="toggleMobileDrawer()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            @endauth
        </div>
    </header>

    <!-- Mobile Drawer Overlay -->
    @auth
    <div class="mobile-drawer-overlay" id="drawerOverlay" onclick="closeMobileDrawer()"></div>

    <!-- Mobile Drawer -->
    <div class="mobile-drawer" id="mobileDrawer">
        <div class="mobile-drawer-header">
            <span class="logo" style="font-size: 14px;">KITPEYUT</span>
            <button class="mobile-drawer-close" onclick="closeMobileDrawer()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="mobile-drawer-nav">
            <!-- Notifications Link for Mobile -->
            <a href="{{ route('notifications.index') }}" class="mobile-nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="fas fa-bell"></i>
                <span>Notifikasi</span>
                @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="badge bg-danger ms-auto">{{ auth()->user()->unreadNotifications->count() }}</span>
                @endif
            </a>

            <a href="{{ route('dashboard') }}" class="mobile-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ auth()->user()->isDosen() ? route('dosen.enrollments.index') : route('mahasiswa.enrollments.index') }}" class="mobile-nav-item {{ request()->routeIs('dosen.enrollments.*', 'mahasiswa.enrollments.*') ? 'active' : '' }}">
                <i class="fas fa-user-plus"></i>
                <span>Enrollment</span>
            </a>

            <a href="{{ auth()->user()->isDosen() ? route('dosen.reports.index') : route('mahasiswa.reports.student') }}" class="mobile-nav-item {{ request()->routeIs('dosen.reports.*', 'mahasiswa.reports.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Laporan</span>
            </a>

            <a href="{{ route('analytics.index') }}" class="mobile-nav-item {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Analytics</span>
            </a>

            <div class="mobile-nav-divider"></div>

            <a href="{{ auth()->user()->isDosen() ? route('dosen.profile') : route('mahasiswa.profile') }}" class="mobile-nav-item {{ request()->routeIs('dosen.profile', 'mahasiswa.profile') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </a>

            @if(auth()->user()->isDosen())
            <a href="{{ route('dosen.izin.index') }}" class="mobile-nav-item {{ request()->routeIs('dosen.izin.*') ? 'active' : '' }}">
                <i class="fas fa-check-circle"></i>
                <span>Validasi Izin</span>
            </a>
            @else
            <a href="{{ route('mahasiswa.scan.index') }}" class="mobile-nav-item {{ request()->routeIs('mahasiswa.scan.*') ? 'active' : '' }}">
                <i class="fas fa-qrcode"></i>
                <span>Scan QR</span>
            </a>
            @endif
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mobile-logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

    <!-- Bottom Navigation (Mobile) -->
    <nav class="bottom-nav">
        <div class="bottom-nav-inner">
            <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>

            @if(auth()->user()->isDosen())
            <a href="{{ route('dosen.enrollments.index') }}" class="bottom-nav-item {{ request()->routeIs('dosen.enrollments.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Enroll</span>
            </a>
            <a href="{{ route('dosen.izin.index') }}" class="bottom-nav-item {{ request()->routeIs('dosen.izin.*') ? 'active' : '' }}">
                <i class="fas fa-check-circle"></i>
                <span>Validasi</span>
            </a>
            @else
            <a href="{{ route('mahasiswa.scan.index') }}" class="bottom-nav-item {{ request()->routeIs('mahasiswa.scan.*') ? 'active' : '' }}">
                <i class="fas fa-qrcode"></i>
                <span>Scan</span>
            </a>
            <a href="{{ route('mahasiswa.izin.create') }}" class="bottom-nav-item {{ request()->routeIs('mahasiswa.izin.*') ? 'active' : '' }}">
                <i class="fas fa-paper-plane"></i>
                <span>Izin</span>
            </a>
            @endif

            <a href="{{ auth()->user()->isDosen() ? route('dosen.profile') : route('mahasiswa.profile') }}" class="bottom-nav-item {{ request()->routeIs('dosen.profile', 'mahasiswa.profile') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </a>
        </div>
    </nav>
    @endauth


    <main class="container-fluid page-enter px-4" style="margin-top:60px;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm animate-fadeInUp">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm animate-fadeInUp animate-delay-100">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm animate-fadeInUp animate-delay-200">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card-premium card-enter">
            @yield('content')
        </div>
    </main>

    <script>
        // Mobile Drawer Functions
        function toggleMobileDrawer() {
            const drawer = document.getElementById('mobileDrawer');
            const overlay = document.getElementById('drawerOverlay');
            drawer.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = drawer.classList.contains('active') ? 'hidden' : '';
        }

        function closeMobileDrawer() {
            const drawer = document.getElementById('mobileDrawer');
            const overlay = document.getElementById('drawerOverlay');
            drawer.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close drawer on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobileDrawer();
            }
        });

        // Close drawer when clicking on nav item
        document.querySelectorAll('.mobile-nav-item').forEach(item => {
            item.addEventListener('click', function() {
                setTimeout(closeMobileDrawer, 150);
            });
        });
    </script>
</body>
</html>
