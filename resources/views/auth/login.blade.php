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
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #e3f2fd; /* Biru muda polos */
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-container {
    width: 100%;
    max-width: 900px;
    min-height: 500px;
    display: flex;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
    transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    position: relative;
}

/* Card kiri - default: panel mahasiswa */
.card-left {
    background: linear-gradient(135deg, #1e3a5f 0%, #0d47a1 100%); /* Biru tua */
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
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.panel-content p {
    font-size: 1rem;
    margin-bottom: 30px;
    opacity: 0.9;
    line-height: 1.5;
}

.btn-panel {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 14px 30px;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
    backdrop-filter: blur(10px);
}

.btn-panel:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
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
    margin-bottom: 30px;
}

.form-header h2 {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-header p {
    color: #666;
    font-size: 0.95rem;
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #2196f3;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
    transform: translateY(-1px);
}

.btn-login {
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 15px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 150, 243, 0.4);
}

.checkbox-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 20px 0;
}

.checkbox-group .form-check {
    margin: 0;
}

.checkbox-group .form-check-input {
    margin-right: 8px;
}

.checkbox-group .form-check-label {
    font-size: 0.9rem;
    color: #666;
}

.forgot-link {
    color: #2196f3;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: color 0.3s ease;
}

.forgot-link:hover {
    color: #1976d2;
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .login-container {
        flex-direction: column;
        min-height: auto;
        max-width: 100%;
        margin: 10px;
    }

    .card {
        flex: none;
        min-height: 300px;
    }

    .card-left.active {
        transform: translateY(-100%);
    }

    .card-right.active {
        transform: translateY(100%);
    }

    .card-left, .card-right {
        padding: 30px 20px;
    }

    .panel-content h2 {
        font-size: 1.6rem;
    }

    .form-header h2 {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    body {
        padding: 10px;
    }

    .login-container {
        margin: 5px;
    }

    .card {
        padding: 25px 15px;
    }

    .panel-content h2 {
        font-size: 1.4rem;
    }

    .form-control {
        padding: 12px 16px;
        font-size: 0.95rem;
    }

    .btn-login, .btn-panel {
        padding: 12px 20px;
        font-size: 0.95rem;
    }
}
</style>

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

            <form method="POST" action="{{ route('login') }}">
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

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="user_type" value="mahasiswa">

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

<script>
let currentState = 'dosen'; // Default state

function switchToMahasiswa() {
    if (currentState !== 'mahasiswa') {
        currentState = 'mahasiswa';

        // Slide animation
        document.getElementById('mahasiswa-card').classList.add('active');
        document.getElementById('dosen-card').classList.add('active');

        // Hide current cards and show new ones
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

        // Slide animation
        document.getElementById('mahasiswa-form-card').classList.add('active');
        document.getElementById('dosen-panel-card').classList.add('active');

        // Hide current cards and show original ones
        setTimeout(() => {
            document.getElementById('mahasiswa-form-card').style.display = 'none';
            document.getElementById('dosen-panel-card').style.display = 'none';
            document.getElementById('mahasiswa-card').style.display = 'flex';
            document.getElementById('dosen-card').style.display = 'flex';

            // Reset classes
            document.getElementById('mahasiswa-card').classList.remove('active');
            document.getElementById('dosen-card').classList.remove('active');
            document.getElementById('mahasiswa-form-card').classList.remove('active');
            document.getElementById('dosen-panel-card').classList.remove('active');
        }, 300);
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Ensure correct initial state
    document.getElementById('mahasiswa-card').style.display = 'flex';
    document.getElementById('dosen-card').style.display = 'flex';
    document.getElementById('mahasiswa-form-card').style.display = 'none';
    document.getElementById('dosen-panel-card').style.display = 'none';
});
</script>
@endsection