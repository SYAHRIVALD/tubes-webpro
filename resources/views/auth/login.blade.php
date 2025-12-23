@extends('layouts.app')

@section('title', 'Login')

@section('content')
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 50%, #7dd3fc 100%) !important;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

/* ===== DESKTOP LOGIN CONTAINER ===== */
.login-container {
    width: 100%;
    max-width: 900px;
    min-height: 500px;
    display: flex;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    margin: 0 auto;
}

/* Card kiri dan kanan */
.card {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 50px 40px;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

/* Card kiri - default: panel mahasiswa */
.card-left {
    background: linear-gradient(135deg, #1e3a5f 0%, #0d47a1 100%);
    color: white;
    transform: translateX(0);
}

.card-left.active {
    transform: translateX(100%);
}

/* Card kanan - default: form dosen */
.card-right {
    background: #fff;
    color: #333;
    transform: translateX(0);
}

.card-right.active {
    transform: translateX(-100%);
}

/* Panel content */
.panel-content {
    text-align: center;
    max-width: 300px;
}

.panel-content h2 {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.panel-content p {
    font-size: 0.95rem;
    margin-bottom: 30px;
    opacity: 0.9;
    line-height: 1.6;
}

.btn-panel {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 14px 32px;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    backdrop-filter: blur(10px);
}

.btn-panel:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* Form content */
.form-content {
    width: 100%;
    max-width: 320px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.form-header {
    text-align: center;
    margin-bottom: 28px;
}

.form-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 8px;
    color: #1e293b;
}

.form-header p {
    color: #64748b;
    font-size: 0.9rem;
}

.form-group {
    margin-bottom: 18px;
    width: 100%;
}

.form-control {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.2s ease;
    background: #f8fafc;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.btn-login {
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    border: none;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 12px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(29, 78, 216, 0.35);
}

.checkbox-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 16px 0;
    width: 100%;
}

.checkbox-group .form-check {
    margin: 0;
    display: flex;
    align-items: center;
}

.checkbox-group .form-check-input {
    margin-right: 8px;
    width: 18px;
    height: 18px;
}

.checkbox-group .form-check-label {
    font-size: 0.85rem;
    color: #64748b;
}

.forgot-link {
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: color 0.2s ease;
}

.forgot-link:hover {
    color: #1d4ed8;
    text-decoration: underline;
}

/* ===== MOBILE LOGIN (Tab Style) ===== */
.mobile-login-container {
    display: none;
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
}

.mobile-login-card {
    background: #ffffff;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
    overflow: hidden;
}

.mobile-login-header {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    padding: 32px 24px 24px;
    text-align: center;
    color: white;
}

.mobile-login-logo {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 8px;
    letter-spacing: 0.5px;
}

.mobile-login-subtitle {
    font-size: 0.85rem;
    opacity: 0.9;
}

/* Tab Navigation */
.login-tabs {
    display: flex;
    background: #f1f5f9;
    padding: 6px;
    margin: 16px;
    border-radius: 14px;
}

.login-tab {
    flex: 1;
    padding: 12px 16px;
    border: none;
    background: transparent;
    color: #64748b;
    font-weight: 600;
    font-size: 0.9rem;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.25s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.login-tab.active {
    background: #ffffff;
    color: #1d4ed8;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.login-tab i {
    font-size: 1rem;
}

/* Tab Content */
.tab-content {
    padding: 24px;
}

.tab-pane {
    display: none;
}

.tab-pane.active {
    display: block;
    animation: fadeInTab 0.3s ease;
}

@keyframes fadeInTab {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.mobile-form-header {
    text-align: center;
    margin-bottom: 24px;
}

.mobile-form-header h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 6px;
}

.mobile-form-header p {
    font-size: 0.85rem;
    color: #64748b;
}

.mobile-form-group {
    margin-bottom: 16px;
}

.mobile-form-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 8px;
}

.mobile-form-control {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 16px; /* Prevent zoom on iOS */
    transition: all 0.2s ease;
    background: #f8fafc;
}

.mobile-form-control:focus {
    outline: none;
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.mobile-checkbox-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 16px 0;
}

.mobile-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
}

.mobile-checkbox input {
    width: 18px;
    height: 18px;
    accent-color: #3b82f6;
}

.mobile-checkbox label {
    font-size: 0.85rem;
    color: #64748b;
}

.mobile-forgot-link {
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
}

.mobile-btn-login {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    border: none;
    border-radius: 14px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 8px;
}

.mobile-btn-login:hover, .mobile-btn-login:active {
    background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
    transform: scale(0.98);
}

/* Role Icon Badge */
.role-icon-badge {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
}

.role-icon-badge i {
    font-size: 1.75rem;
    color: #1d4ed8;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .login-container {
        display: none !important;
    }

    .mobile-login-container {
        display: block;
    }

    body {
        padding: 16px;
    }
}

@media (min-width: 769px) {
    .login-container {
        display: flex !important;
    }

    .mobile-login-container {
        display: none !important;
    }
}

/* Desktop responsive adjustments */
@media (max-width: 900px) and (min-width: 769px) {
    .login-container {
        max-width: 100%;
        margin: 0 16px;
    }

    .card {
        padding: 40px 30px;
    }

    .panel-content h2, .form-header h2 {
        font-size: 1.5rem;
    }
}

/* Small mobile */
@media (max-width: 380px) {
    .mobile-login-header {
        padding: 24px 20px 20px;
    }

    .mobile-login-logo {
        font-size: 1.25rem;
    }

    .tab-content {
        padding: 20px 16px;
    }

    .login-tab {
        padding: 10px 12px;
        font-size: 0.8rem;
    }
}
</style>

<!-- ===== DESKTOP LOGIN ===== -->
<div class="login-container">
    <!-- Card Kiri - Panel Mahasiswa -->
    <div class="card card-left" id="mahasiswa-card">
        <div class="panel-content">
            <h2>Login sebagai Mahasiswa</h2>
            <p>Akses dashboard mahasiswa untuk melihat jadwal dan presensi kuliah Anda</p>
            <button class="btn-panel" onclick="switchToMahasiswa()">Login Mahasiswa</button>
        </div>
    </div>

    <!-- Card Kanan - Form Dosen (default) -->
    <div class="card card-right" id="dosen-card">
        <div class="form-content">
            <div class="form-header">
                <h2>Login Dosen</h2>
                <p>Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('login') }}" style="width: 100%;">
                @csrf
                <input type="hidden" name="user_type" value="dosen">

                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="checkbox-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">Masuk sebagai Dosen</button>
            </form>
        </div>
    </div>

    <!-- Card Kanan - Form Mahasiswa (hidden by default) -->
    <div class="card card-right" id="mahasiswa-form-card" style="display: none;">
        <div class="form-content">
            <div class="form-header">
                <h2>Login Mahasiswa</h2>
                <p>Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('login') }}" style="width: 100%;">
                @csrf
                <input type="hidden" name="user_type" value="mahasiswa">

                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="checkbox-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember-mahasiswa">
                        <label class="form-check-label" for="remember-mahasiswa">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">Masuk sebagai Mahasiswa</button>
            </form>
        </div>
    </div>

    <!-- Card Kiri - Panel Dosen (hidden by default) -->
    <div class="card card-left" id="dosen-panel-card" style="display: none;">
        <div class="panel-content">
            <h2>Login sebagai Dosen</h2>
            <p>Kelola mata kuliah, validasi izin, dan pantau presensi mahasiswa</p>
            <button class="btn-panel" onclick="switchToDosen()">Login Dosen</button>
        </div>
    </div>
</div>

<!-- ===== MOBILE LOGIN (Tab Style) ===== -->
<div class="mobile-login-container">
    <div class="mobile-login-card">
        <div class="mobile-login-header">
            <div class="mobile-login-logo">KITPEYUT UNIVERSITY</div>
            <div class="mobile-login-subtitle">Sistem Presensi Digital</div>
        </div>

        <!-- Tab Navigation -->
        <div class="login-tabs">
            <button class="login-tab active" onclick="switchMobileTab('dosen')" id="tab-dosen">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Dosen</span>
            </button>
            <button class="login-tab" onclick="switchMobileTab('mahasiswa')" id="tab-mahasiswa">
                <i class="fas fa-user-graduate"></i>
                <span>Mahasiswa</span>
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Dosen Tab -->
            <div class="tab-pane active" id="pane-dosen">
                <div class="mobile-form-header">
                    <div class="role-icon-badge">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Login Dosen</h3>
                    <p>Kelola mata kuliah dan presensi</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <input type="hidden" name="user_type" value="dosen">

                    <div class="mobile-form-group">
                        <label for="mobile-email-dosen">Email</label>
                        <input type="email" class="mobile-form-control" id="mobile-email-dosen" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mobile-form-group">
                        <label for="mobile-password-dosen">Password</label>
                        <input type="password" class="mobile-form-control" id="mobile-password-dosen" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="mobile-checkbox-row">
                        <div class="mobile-checkbox">
                            <input type="checkbox" id="remember-mobile-dosen" name="remember">
                            <label for="remember-mobile-dosen">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="mobile-forgot-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="mobile-btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                    </button>
                </form>
            </div>

            <!-- Mahasiswa Tab -->
            <div class="tab-pane" id="pane-mahasiswa">
                <div class="mobile-form-header">
                    <div class="role-icon-badge">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Login Mahasiswa</h3>
                    <p>Lihat jadwal dan presensi kuliah</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <input type="hidden" name="user_type" value="mahasiswa">

                    <div class="mobile-form-group">
                        <label for="mobile-email-mhs">Email</label>
                        <input type="email" class="mobile-form-control" id="mobile-email-mhs" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mobile-form-group">
                        <label for="mobile-password-mhs">Password</label>
                        <input type="password" class="mobile-form-control" id="mobile-password-mhs" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="mobile-checkbox-row">
                        <div class="mobile-checkbox">
                            <input type="checkbox" id="remember-mobile-mhs" name="remember">
                            <label for="remember-mobile-mhs">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="mobile-forgot-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="mobile-btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ===== Desktop Login Animation =====
let currentState = 'dosen';

function switchToMahasiswa() {
    if (currentState !== 'mahasiswa') {
        currentState = 'mahasiswa';
        document.getElementById('mahasiswa-card').classList.add('active');
        document.getElementById('dosen-card').classList.add('active');

        setTimeout(() => {
            document.getElementById('mahasiswa-card').style.display = 'none';
            document.getElementById('dosen-card').style.display = 'none';
            document.getElementById('mahasiswa-form-card').style.display = 'flex';
            document.getElementById('dosen-panel-card').style.display = 'flex';
        }, 300);
    }
}

function switchToDosen() {
    if (currentState !== 'dosen') {
        currentState = 'dosen';
        document.getElementById('mahasiswa-form-card').classList.add('active');
        document.getElementById('dosen-panel-card').classList.add('active');

        setTimeout(() => {
            document.getElementById('mahasiswa-form-card').style.display = 'none';
            document.getElementById('dosen-panel-card').style.display = 'none';
            document.getElementById('mahasiswa-card').style.display = 'flex';
            document.getElementById('dosen-card').style.display = 'flex';
            document.getElementById('mahasiswa-card').classList.remove('active');
            document.getElementById('dosen-card').classList.remove('active');
            document.getElementById('mahasiswa-form-card').classList.remove('active');
            document.getElementById('dosen-panel-card').classList.remove('active');
        }, 300);
    }
}

// ===== Mobile Tab Switching =====
function switchMobileTab(role) {
    // Update tabs
    document.querySelectorAll('.login-tab').forEach(tab => tab.classList.remove('active'));
    document.getElementById('tab-' + role).classList.add('active');

    // Update panes
    document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
    document.getElementById('pane-' + role).classList.add('active');
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('mahasiswa-card').style.display = 'flex';
    document.getElementById('dosen-card').style.display = 'flex';
    document.getElementById('mahasiswa-form-card').style.display = 'none';
    document.getElementById('dosen-panel-card').style.display = 'none';
});
</script>
@endsection