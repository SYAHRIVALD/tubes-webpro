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

        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 50%, #7dd3fc 100%) !important;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        .card-premium {
            background: linear-gradient(145deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(59, 130, 246, 0.15);
            padding: 24px;
            backdrop-filter: blur(10px);
        }

        .stat-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 48px rgba(59, 130, 246, 0.2);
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
            transition: background-color 0.3s ease;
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
            box-shadow: 0 4px 16px rgba(29, 78, 216, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(29, 78, 216, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%) !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 16px rgba(100, 116, 139, 0.3);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #475569 0%, #334155 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(100, 116, 139, 0.4);
        }

        .btn-logout {
            color: #fff !important;
            font-weight: 500;
            transition: 0.3s ease;
        }

        .btn-logout:hover {
            opacity: 1;
            transform: translateY(-2px);
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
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
            color: #ffffff !important; /* White text */
            text-decoration: none;
            padding: 8px 8px; /* Reduced padding */
            border-radius: 6px;
            transition: all 0.2s ease;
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
            transition: background-color 0.2s ease;
            color: #374151;
        }

        .notification-menu .dropdown-item:hover {
            background: #f0f9ff;
        }

        /* Notification Button */
        .nav-notification-btn {
            color: #ffffff !important; /* White */
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s ease;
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
            transition: all 0.2s ease;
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
                color: #ffffff; /* White */
                font-size: 1.2rem;
                padding: 8px;
                border-radius: 6px;
                transition: all 0.2s ease;
                margin-right: 12px;
            }

            .mobile-menu-toggle:hover {
                background: rgba(255, 255, 255, 0.1);
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes scaleInCenter {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes slideInTop {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes swingInRightFwd {
            0% {
                transform: rotateY(100deg);
                transform-origin: 0% 50%;
                opacity: 0;
            }
            100% {
                transform: rotateY(0);
                transform-origin: 0% 50%;
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }
            50% {
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Animation Classes */
        .animate-slideInLeft {
            animation: slideInLeft 0.5s ease-out forwards;
        }

        .animate-slideInRight {
            animation: slideInRight 0.5s ease-out forwards;
        }

        .animate-scaleInCenter {
            animation: scaleInCenter 0.5s ease-out forwards;
        }

        .animate-slideInTop {
            animation: slideInTop 0.5s ease-out forwards;
        }

        .animate-swingInRightFwd {
            animation: swingInRightFwd 0.5s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .animate-bounceIn {
            animation: bounceIn 0.8s ease-out forwards;
        }

        .animate-zoomIn {
            animation: zoomIn 0.5s ease-out forwards;
        }

        /* Staggered animations */
        .animate-delay-100 { animation-delay: 0.1s; }
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-300 { animation-delay: 0.3s; }
        .animate-delay-400 { animation-delay: 0.4s; }
        .animate-delay-500 { animation-delay: 0.5s; }

        /* Page entrance animations */
        .page-enter {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .card-enter {
            animation: zoomIn 0.6s ease-out forwards;
        }

        .stagger-children > * {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stagger-children > *:nth-child(1) { animation-delay: 0.1s; }
        .stagger-children > *:nth-child(2) { animation-delay: 0.2s; }
        .stagger-children > *:nth-child(3) { animation-delay: 0.3s; }
        .stagger-children > *:nth-child(4) { animation-delay: 0.4s; }
        .stagger-children > *:nth-child(5) { animation-delay: 0.5s; }
        .stagger-children > *:nth-child(6) { animation-delay: 0.6s; }
        .stagger-children > *:nth-child(7) { animation-delay: 0.7s; }
        .stagger-children > *:nth-child(8) { animation-delay: 0.8s; }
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


    <main class="container page-enter" style="margin-top:70px;max-width:900px;">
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
        // Mobile menu toggle - only for very small screens
        function toggleMobileMenu() {
            if (window.innerWidth > 576) return;

            const navLinks = document.querySelector('.nav-links');
            const mobileToggle = document.querySelector('.mobile-menu-toggle i');

            if (navLinks.style.display === 'flex') {
                navLinks.style.display = 'none';
                mobileToggle.className = 'fas fa-bars';
            } else {
                navLinks.style.display = 'flex';
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '100%';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.background = '#1e40af';
                navLinks.style.padding = '16px';
                navLinks.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
                mobileToggle.className = 'fas fa-times';
            }
        }

        // Initialize navbar on page load
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            const navLinks = document.querySelector('.nav-links');

            if (mobileToggle && navLinks) {
                if (window.innerWidth <= 576) {
                    mobileToggle.classList.remove('d-none');
                    navLinks.style.display = 'none'; // Hide by default on mobile
                } else {
                    mobileToggle.classList.add('d-none');
                    navLinks.style.display = 'flex'; // Show by default on desktop
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            const navLinks = document.querySelector('.nav-links');

            if (mobileToggle && navLinks) {
                if (window.innerWidth > 576) {
                    // Desktop/tablet: ensure horizontal layout
                    navLinks.style.display = 'flex';
                    navLinks.style.flexDirection = '';
                    navLinks.style.position = '';
                    navLinks.style.top = '';
                    navLinks.style.left = '';
                    navLinks.style.right = '';
                    navLinks.style.background = '';
                    navLinks.style.padding = '';
                    navLinks.style.boxShadow = '';
                    mobileToggle.classList.add('d-none');
                } else {
                    // Mobile: hide nav, show toggle
                    navLinks.style.display = 'none';
                    mobileToggle.classList.remove('d-none');
                }
            }
        });
                navLinks.style.background = 'transparent';
                navLinks.style.padding = '0';
                navLinks.style.boxShadow = 'none';
                navLinks.style.borderTop = 'none';
            } else {
                navLinks.style.display = 'none';
            }
        });
    </script>
</body>
</html>
