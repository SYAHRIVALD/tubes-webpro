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
    background: #f8f9fa;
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
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    position: relative;
    display: flex;
}

.left-panel, .right-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.4s ease;
    position: relative;
}

.left-panel {
    background: #fff;
    border-right: 1px solid #e9ecef;
}

.right-panel {
    background: #fff;
}

.left-panel.active {
    transform: translateX(-100%);
}

.right-panel.active {
    transform: translateX(100%);
}

.panel-content {
    width: 100%;
    max-width: 300px;
}

.panel-content h2 {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 12px;
    color: #333;
}

.panel-content p {
    font-size: 0.95rem;
    margin-bottom: 25px;
    color: #666;
    line-height: 1.5;
}

.toggle-btn {
    background: #007bff;
    border: none;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    width: 100%;
    max-width: 200px;
}

.toggle-btn:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

.login-form {
    position: absolute;
    top: 0;
    width: 50%;
    height: 100%;
    background: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px 30px;
    transition: all 0.4s ease;
    z-index: 2;
    opacity: 0;
    visibility: hidden;
}

.login-form.active {
    opacity: 1;
    visibility: visible;
}

.login-form.left {
    left: 0;
    transform: translateX(0);
}

.login-form.right {
    right: 0;
    transform: translateX(0);
}

.form-header {
    text-align: center;
    margin-bottom: 30px;
    width: 100%;
    position: relative;
}

.back-btn {
    position: absolute;
    left: 0;
    top: 0;
    background: transparent;
    border: none;
    color: #666;
    font-size: 0.9rem;
    cursor: pointer;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.back-btn:hover {
    background: #f8f9fa;
    color: #333;
}

.form-header h3 {
    font-size: 1.6rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-header p {
    color: #666;
    font-size: 0.9rem;
}

.form-group {
    width: 100%;
    margin-bottom: 18px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
}

.btn-login {
    width: 100%;
    padding: 12px 24px;
    background: #007bff;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-login:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

.checkbox-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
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
    color: #007bff;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: color 0.3s ease;
}

.forgot-link:hover {
    color: #0056b3;
    text-decoration: underline;
}

.emoji {
    font-size: 2.5rem;
    margin-bottom: 15px;
    display: block;
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 10px;
    }

    .login-container {
        flex-direction: column;
        min-height: auto;
        max-width: 100%;
        border-radius: 8px;
    }

    .left-panel, .right-panel {
        flex: none;
        width: 100%;
        min-height: 200px;
        border-right: none;
        border-bottom: 1px solid #e9ecef;
    }

    .right-panel {
        border-bottom: none;
    }

    .left-panel.active {
        transform: translateY(-100%);
    }

    .right-panel.active {
        transform: translateY(100%);
    }

    .login-form {
        width: 100%;
        position: relative;
        min-height: 400px;
        opacity: 1;
        visibility: visible;
    }

    .login-form.left,
    .login-form.right {
        transform: none;
    }

    .panel-content {
        max-width: 100%;
    }

    .panel-content h2 {
        font-size: 1.5rem;
    }

    .panel-content p {
        font-size: 0.9rem;
    }

    .toggle-btn {
        padding: 10px 20px;
        font-size: 0.9rem;
    }

    .form-header h3 {
        font-size: 1.4rem;
    }
}

@media (max-width: 480px) {
    .login-container {
        margin: 10px;
    }

    .left-panel, .right-panel,
    .login-form {
        padding: 20px;
    }

    .panel-content h2 {
        font-size: 1.3rem;
    }

    .form-control {
        padding: 10px 14px;
        font-size: 0.95rem;
    }

    .btn-login,
    .toggle-btn {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
}
</style>

<div class="login-container">
    <!-- Panel Kiri - Switch to Mahasiswa -->
    <div class="left-panel" id="switch-panel">
        <div class="panel-content">
            <span class="emoji">🎓</span>
            <h2>Mahasiswa</h2>
            <p>Akses dashboard mahasiswa untuk melihat jadwal dan presensi kuliah Anda</p>
            <button class="toggle-btn" onclick="switchToMahasiswa()">Login sebagai Mahasiswa</button>
        </div>
    </div>

    <!-- Panel Kanan - Dosen (initially visible) -->
    <div class="right-panel active" id="dosen-panel">
        <div class="panel-content">
            <span class="emoji">👨</span>
            <h2>Dosen</h2>
            <p>Kelola mata kuliah, validasi izin, dan pantau presensi mahasiswa</p>
        </div>
    </div>

    <!-- Form Login Mahasiswa -->
    <div class="login-form left" id="mahasiswa-form">
        <div class="form-header">
            <button type="button" class="back-btn" onclick="switchToDosen()">← Dosen</button>
            <h3>Login sebagai Mahasiswa</h3>
            <p>Masukkan kredensial Anda untuk melanjutkan</p>
        </div>

        <form method="POST" action="{{ route('login') }}" id="mahasiswaForm">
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
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login">Masuk sebagai Mahasiswa</button>
        </form>
    </div>

    <!-- Form Login Dosen -->
    <div class="login-form right active" id="dosen-form">
        <div class="form-header">
            <h3>Login sebagai Dosen</h3>
            <p>Masukkan kredensial Anda untuk melanjutkan</p>
        </div>

        <form method="POST" action="{{ route('login') }}" id="dosenForm">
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
                    <input type="checkbox" class="form-check-input" name="remember" id="remember-dosen">
                    <label class="form-check-label" for="remember-dosen">Ingat saya</label>
                </div>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login">Masuk sebagai Dosen</button>
        </form>
    </div>
</div>

<script>
let currentUserType = 'dosen'; // Default to dosen

function switchToMahasiswa() {
    if (currentUserType !== 'mahasiswa') {
        currentUserType = 'mahasiswa';

        // Hide dosen panel, show switch panel
        document.getElementById('dosen-panel').classList.add('active');
        document.getElementById('switch-panel').classList.add('active');

        // Switch forms: hide dosen form, show mahasiswa form
        document.getElementById('dosen-form').classList.remove('active');
        document.getElementById('mahasiswa-form').classList.add('active');
    }
}

function switchToDosen() {
    if (currentUserType !== 'dosen') {
        currentUserType = 'dosen';

        // Show dosen panel, hide switch panel
        document.getElementById('switch-panel').classList.remove('active');
        document.getElementById('dosen-panel').classList.remove('active');

        // Switch forms: hide mahasiswa form, show dosen form
        document.getElementById('mahasiswa-form').classList.remove('active');
        document.getElementById('dosen-form').classList.add('active');
    }
}

// Initialize default state - dosen form active
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('dosen-form').classList.add('active');
});
</script>
@endsection
