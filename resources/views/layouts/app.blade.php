<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Presensi')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        }

        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 50%, #7dd3fc 100%) !important;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            text-rendering: optimizeLegibility;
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

        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); /* Dark blue gradient */
            padding: 16px 0; /* Premium height */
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

        .header .d-flex {
            width: 100%;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        .logo-section {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .logo {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff; /* White text */
            margin: 0;
            white-space: nowrap;
            text-transform: uppercase; /* Capital letters */
        }

        /* Navigation Menu */
        .nav {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            flex-shrink: 0;
        }

        /* Navigation Links */
        .nav-links {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            margin: 0 6px;
            gap: 1px; /* Very close spacing */
        }

        .nav-link {
            color: #ffffff !important;
            text-decoration: none;
            padding: 8px 8px;
            border-radius: 6px;
            transition: background-color 0.1s ease-out;
            font-weight: 500;
            font-size: 0.9rem;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1); /* Lighter background on hover */
            color: #ffffff !important;
            text-decoration: underline; /* Thin underline */
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff !important;
        }

        /* Navigation Actions */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 2px; /* Very close spacing */
            flex-shrink: 0;
        }

        /* Notification Menu */
        .notification-menu {
            min-width: 300px;
            border: 1px solid #1e40af;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            background: #ffffff;
        }

        .notification-menu .dropdown-header {
            background: #1e40af;
            color: #ffffff;
            border-bottom: 1px solid #3b82f6;
            font-weight: 600;
        }

        .notification-menu .dropdown-item {
            padding: 12px 16px;
            transition: background-color 0.08s ease-out;
            color: #374151;
        }

        .notification-menu .dropdown-item:hover {
            background: #f0f9ff;
        }

        /* Notification Button */
        .nav-notification-btn {
            color: #ffffff !important;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background-color 0.1s ease-out;
            position: relative;
            border: none;
            background: transparent;
        }

        .nav-notification-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff !important;
        }

        .notification-badge {
            position: absolute;
            top: 4px;
            right: 6px;
            background: #f44336;
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 0.7rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e3f2fd;
        }

        /* Logout Button */
        .btn-outline-light {
            color: #424242;
            border: 1px solid #e1e5e9;
            background: transparent;
            border-radius: 6px;
            padding: 6px 16px;
            font-weight: 500;
            transition: background-color 0.1s ease-out, border-color 0.1s ease-out, color 0.1s ease-out;
        }

        .btn-outline-light:hover {
            background: #1976d2;
            border-color: #1976d2;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .nav-links {
                margin: 0 16px;
                gap: 4px;
            }

            .nav-link {
                padding: 6px 12px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 12px 0;
            }

            .logo {
                font-size: 18px;
            }

            .nav-links {
                margin: 0 12px;
                gap: 2px;
            }

            .nav-link {
                padding: 6px 8px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .header .container-fluid {
                padding: 0 15px;
            }

            .logo {
                font-size: 16px;
            }

            .nav-links {
                display: none !important; /* Hide on mobile */
            }

            .nav-actions {
                margin-left: auto;
            }

            /* Mobile menu button */
            .mobile-menu-toggle {
                display: block !important;
                background: none;
                border: none;
                color: #ffffff;
                font-size: 1.2rem;
                padding: 8px;
                border-radius: 6px;
                margin-right: 12px;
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
    </style>
</head>

<body>
    <header class="header">
        <div class="container-fluid">
            @auth
            <nav class="nav d-flex align-items-center justify-content-end">
                <div class="nav-links d-flex align-items-center">
                    <div class="logo">KITPEYUT UNIVERSITY</div>

                   

                    <!-- Notifications -->
                    <div class="dropdown">
                        <button class="btn btn-link nav-notification-btn" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu notification-menu" aria-labelledby="notificationsDropdown">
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

                    <a href="{{ auth()->user()->isDosen() ? route('dashboard') : route('mahasiswa.profile') }}" class="nav-link {{ (!auth()->user()->isDosen() && request()->routeIs('mahasiswa.profile')) ? 'active' : '' }}">
                        Profil
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
            @endauth
        </div>
    </header>


    <main class="container-fluid page-enter px-4" style="margin-top:70px;">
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
        (function() {
            const navLinks = document.querySelector('.nav-links');
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            let resizeTimer;

            function updateNav(isMobile) {
                if (!navLinks) return;
                if (isMobile) {
                    navLinks.style.cssText = 'display:none';
                    mobileToggle?.classList.remove('d-none');
                } else {
                    navLinks.style.cssText = 'display:flex';
                    mobileToggle?.classList.add('d-none');
                }
            }

            window.toggleMobileMenu = function() {
                if (!navLinks || window.innerWidth > 576) return;
                const isOpen = navLinks.style.display === 'flex';
                navLinks.style.cssText = isOpen ? 'display:none' : 
                    'display:flex;flex-direction:column;position:absolute;top:100%;left:0;right:0;background:#1e40af;padding:16px';
            };

            updateNav(window.innerWidth <= 576);

            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => updateNav(window.innerWidth <= 576), 100);
            });
        })();
    </script>
</body>
</html>
