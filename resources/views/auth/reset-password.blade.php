@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #e3f2fd;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.reset-container {
    width: 100%;
    max-width: 480px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 50px 40px;
    margin: 0 auto;
}

.reset-header {
    text-align: center;
    margin-bottom: 35px;
}

.reset-header .icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #4caf50 0%, #43a047 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
}

.reset-header .icon i {
    font-size: 2rem;
    color: white;
}

.reset-header h2 {
    font-size: 1.8rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}

.reset-header p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 0.95rem;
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
    border-color: #4caf50;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
}

.form-control:disabled {
    background: #e9ecef;
    cursor: not-allowed;
}

.password-wrapper {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    font-size: 1rem;
    padding: 5px;
    transition: color 0.3s ease;
}

.password-toggle:hover {
    color: #333;
}

.password-strength {
    margin-top: 8px;
    height: 4px;
    border-radius: 2px;
    background: #e1e5e9;
    overflow: hidden;
}

.password-strength-bar {
    height: 100%;
    width: 0;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.password-strength-text {
    font-size: 0.8rem;
    margin-top: 5px;
    color: #666;
}

.btn-submit {
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, #4caf50 0%, #43a047 100%);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 15px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
}

.btn-submit:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    font-size: 0.95rem;
}

.alert-danger {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
    color: #c62828;
    border: 1px solid #ef9a9a;
}

.text-danger {
    color: #dc3545;
    font-size: 0.85rem;
    margin-top: 5px;
}

.requirements {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    margin-top: 20px;
}

.requirements h6 {
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}

.requirements ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.requirements li {
    font-size: 0.85rem;
    color: #666;
    padding: 3px 0;
    display: flex;
    align-items: center;
}

.requirements li i {
    margin-right: 8px;
    font-size: 0.8rem;
}

.requirements li.valid {
    color: #4caf50;
}

.requirements li.valid i {
    color: #4caf50;
}

@media (max-width: 480px) {
    .reset-container {
        padding: 30px 20px;
        margin: 10px;
    }

    .reset-header h2 {
        font-size: 1.5rem;
    }

    .reset-header .icon {
        width: 60px;
        height: 60px;
    }

    .reset-header .icon i {
        font-size: 1.5rem;
    }
}
</style>

<div class="reset-container">
    <div class="reset-header">
        <div class="icon">
            <i class="fas fa-key"></i>
        </div>
        <h2>Reset Password</h2>
        <p>Buat password baru untuk akun Anda</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" id="resetForm">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        
        <div class="form-group">
            <label for="email">
                <i class="fas fa-envelope me-2"></i>Email
            </label>
            <input type="email" 
                   class="form-control" 
                   id="email" 
                   name="email" 
                   value="{{ $email }}" 
                   readonly
                   disabled>
            <input type="hidden" name="email" value="{{ $email }}">
        </div>

        <div class="form-group">
            <label for="password">
                <i class="fas fa-lock me-2"></i>Password Baru
            </label>
            <div class="password-wrapper">
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password baru"
                       required 
                       autofocus>
                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="password-strength">
                <div class="password-strength-bar" id="strengthBar"></div>
            </div>
            <div class="password-strength-text" id="strengthText"></div>
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                <i class="fas fa-lock me-2"></i>Konfirmasi Password
            </label>
            <div class="password-wrapper">
                <input type="password" 
                       class="form-control" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       placeholder="Ulangi password baru"
                       required>
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="text-danger" id="confirmError" style="display: none;"></div>
        </div>

        <div class="requirements">
            <h6><i class="fas fa-info-circle me-2"></i>Syarat Password:</h6>
            <ul>
                <li id="req-length"><i class="fas fa-circle"></i> Minimal 8 karakter</li>
                <li id="req-upper"><i class="fas fa-circle"></i> Mengandung huruf besar</li>
                <li id="req-lower"><i class="fas fa-circle"></i> Mengandung huruf kecil</li>
                <li id="req-number"><i class="fas fa-circle"></i> Mengandung angka</li>
            </ul>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
            <i class="fas fa-save me-2"></i>
            Reset Password
        </button>
    </form>
</div>

<script>
function togglePassword(inputId, btn) {
    var input = document.getElementById(inputId);
    var icon = btn.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Password strength checker
document.getElementById('password').addEventListener('input', function() {
    var password = this.value;
    var strength = 0;
    var strengthBar = document.getElementById('strengthBar');
    var strengthText = document.getElementById('strengthText');
    
    // Check requirements
    var hasLength = password.length >= 8;
    var hasUpper = /[A-Z]/.test(password);
    var hasLower = /[a-z]/.test(password);
    var hasNumber = /[0-9]/.test(password);
    
    // Update requirement indicators
    updateRequirement('req-length', hasLength);
    updateRequirement('req-upper', hasUpper);
    updateRequirement('req-lower', hasLower);
    updateRequirement('req-number', hasNumber);
    
    // Calculate strength
    if (hasLength) strength++;
    if (hasUpper) strength++;
    if (hasLower) strength++;
    if (hasNumber) strength++;
    
    // Update strength bar
    var colors = ['#dc3545', '#ffc107', '#17a2b8', '#28a745'];
    var texts = ['Lemah', 'Cukup', 'Baik', 'Kuat'];
    var widths = ['25%', '50%', '75%', '100%'];
    
    if (password.length === 0) {
        strengthBar.style.width = '0';
        strengthText.textContent = '';
    } else {
        var index = Math.max(0, strength - 1);
        strengthBar.style.width = widths[index];
        strengthBar.style.background = colors[index];
        strengthText.textContent = 'Kekuatan: ' + texts[index];
        strengthText.style.color = colors[index];
    }
});

function updateRequirement(id, valid) {
    var el = document.getElementById(id);
    var icon = el.querySelector('i');
    
    if (valid) {
        el.classList.add('valid');
        icon.classList.remove('fa-circle');
        icon.classList.add('fa-check-circle');
    } else {
        el.classList.remove('valid');
        icon.classList.remove('fa-check-circle');
        icon.classList.add('fa-circle');
    }
}

// Password confirmation check
document.getElementById('password_confirmation').addEventListener('input', function() {
    var password = document.getElementById('password').value;
    var confirm = this.value;
    var error = document.getElementById('confirmError');
    
    if (confirm.length > 0 && password !== confirm) {
        error.textContent = 'Password tidak cocok';
        error.style.display = 'block';
    } else {
        error.style.display = 'none';
    }
});

// Form submission
document.getElementById('resetForm').addEventListener('submit', function(e) {
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('password_confirmation').value;
    
    if (password !== confirm) {
        e.preventDefault();
        document.getElementById('confirmError').textContent = 'Password tidak cocok';
        document.getElementById('confirmError').style.display = 'block';
        return false;
    }
    
    var btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
});
</script>
@endsection

