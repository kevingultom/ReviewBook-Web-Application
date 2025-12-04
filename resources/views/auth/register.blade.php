@extends('layouts.master')

@section('title')
    Register - Ruang Buku
@endsection

@section('content')
<!-- Hero Section -->
<div class="auth-hero">
    <div class="auth-hero-overlay">
        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h1 class="hero-title">Bergabung Bersama Kami</h1>
                <p class="hero-subtitle">Daftar sekarang dan mulai petualangan literatur Anda</p>
            </div>
        </div>
    </div>
</div>

<div class="auth-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h2 class="auth-title">Buat Akun Baru</h2>
                        <p class="auth-description">Lengkapi form di bawah untuk bergabung dengan komunitas pembaca</p>
                    </div>

                    <form method="POST" action="/register" class="auth-form">
                        @csrf

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="error-alert">
                                <div class="error-icon">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <div class="error-content">
                                    <h5>Pendaftaran Gagal!</h5>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    <i class="bi bi-person"></i>
                                    Nama Pengguna <span class="required">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       placeholder="Masukkan nama pengguna"
                                       required>
                                <small class="form-hint">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Nama ini akan ditampilkan sebagai identitas Anda
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i>
                                Alamat Email <span class="required">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="contoh@email.com"
                                   required>
                            <small class="form-hint">
                                <i class="bi bi-shield-check me-1"></i>
                                Email akan digunakan untuk login dan notifikasi
                            </small>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i>
                                    Password <span class="required">*</span>
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Buat password yang kuat"
                                           required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
                                        <i class="bi bi-eye" id="toggleIcon1"></i>
                                    </button>
                                </div>
                                <div class="password-strength" id="passwordStrength"></div>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">
                                    <i class="bi bi-shield-lock"></i>
                                    Konfirmasi Password <span class="required">*</span>
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" 
                                           class="form-control" 
                                           id="password_confirmation" 
                                           name="password_confirmation" 
                                           placeholder="Ulangi password Anda"
                                           required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                        <i class="bi bi-eye" id="toggleIcon2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="terms-section">
                            <label class="checkbox-container">
                                <input type="checkbox" id="terms" required>
                                <span class="checkmark"></span>
                                <span class="checkbox-text">
                                    Saya setuju dengan <a href="#" class="terms-link">Syarat dan Ketentuan</a> 
                                    serta <a href="#" class="terms-link">Kebijakan Privasi</a>
                                </span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-register">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Buat Akun Sekarang</span>
                            </button>
                        </div>
                    </form>

                    <div class="auth-footer">
                        <p>Sudah punya akun? <a href="/login" class="auth-link">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId, iconId) {
        const passwordField = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.className = 'bi bi-eye-slash';
        } else {
            passwordField.type = 'password';
            toggleIcon.className = 'bi bi-eye';
        }
    }

    // Password Strength Checker
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthDiv = document.getElementById('passwordStrength');
        
        let strength = 0;
        let feedback = [];
        
        if (password.length >= 8) strength++;
        else feedback.push('Minimal 8 karakter');
        
        if (/[A-Z]/.test(password)) strength++;
        else feedback.push('Huruf besar');
        
        if (/[a-z]/.test(password)) strength++;
        else feedback.push('Huruf kecil');
        
        if (/[0-9]/.test(password)) strength++;
        else feedback.push('Angka');
        
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        else feedback.push('Karakter khusus');
        
        let strengthText = '';
        let strengthClass = '';
        
        if (strength < 2) {
            strengthText = 'Lemah';
            strengthClass = 'weak';
        } else if (strength < 4) {
            strengthText = 'Sedang';
            strengthClass = 'medium';
        } else {
            strengthText = 'Kuat';
            strengthClass = 'strong';
        }
        
        if (password.length > 0) {
            strengthDiv.innerHTML = `
                <div class="strength-meter ${strengthClass}">
                    <div class="strength-bar"></div>
                    <span class="strength-text">Kekuatan: ${strengthText}</span>
                </div>
                ${feedback.length > 0 ? '<small class="strength-feedback">Perlu: ' + feedback.join(', ') + '</small>' : ''}
            `;
        } else {
            strengthDiv.innerHTML = '';
        }
    });
</script>

<!-- Custom Styles -->
<style>
    /* Hero Section */
    .auth-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%);
        min-height: 350px;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .auth-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .auth-hero-overlay {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .hero-content {
        text-align: center;
        color: white;
    }

    .hero-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .hero-icon i {
        font-size: 2.5rem;
        color: white;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        margin-bottom: 0;
        opacity: 0.9;
    }

    /* Main Content */
    .auth-content {
        margin-top: -80px;
        position: relative;
        z-index: 10;
        padding-bottom: 4rem;
    }

    .auth-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem 2.5rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .auth-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .auth-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .auth-icon i {
        font-size: 2rem;
        color: white;
    }

    .auth-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .auth-description {
        color: #718096;
        margin-bottom: 0;
    }

    /* Form Styling */
    .auth-form {
        margin-bottom: 2rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-bottom: 0;
    }

    .form-row.two-columns {
        grid-template-columns: 1fr 1fr;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: #4a5568;
        font-size: 0.95rem;
    }

    .required {
        color: #e53e3e;
    }

    .form-control {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .form-hint {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #718096;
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
        color: #718096;
        cursor: pointer;
        padding: 5px;
        transition: color 0.3s ease;
    }

    .password-toggle:hover {
        color: #4a5568;
    }

    /* Password Strength */
    .password-strength {
        margin-top: 0.5rem;
    }

    .strength-meter {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }

    .strength-bar {
        height: 4px;
        flex: 1;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .strength-meter.weak .strength-bar {
        background: linear-gradient(to right, #fc8181 30%, #f7fafc 30%);
    }

    .strength-meter.medium .strength-bar {
        background: linear-gradient(to right, #f6ad55 60%, #f7fafc 60%);
    }

    .strength-meter.strong .strength-bar {
        background: linear-gradient(to right, #68d391 100%, #f7fafc 100%);
    }

    .strength-text {
        font-size: 0.8rem;
        font-weight: 600;
        min-width: 80px;
    }

    .strength-meter.weak .strength-text {
        color: #e53e3e;
    }

    .strength-meter.medium .strength-text {
        color: #d69e2e;
    }

    .strength-meter.strong .strength-text {
        color: #38a169;
    }

    .strength-feedback {
        font-size: 0.8rem;
        color: #718096;
    }

    /* Terms Section */
    .terms-section {
        margin: 2rem 0;
    }

    .checkbox-container {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        cursor: pointer;
        line-height: 1.5;
    }

    .checkbox-container input[type="checkbox"] {
        display: none;
    }

    .checkmark {
        width: 20px;
        height: 20px;
        border: 2px solid #e2e8f0;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .checkbox-container input[type="checkbox"]:checked + .checkmark {
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-color: #667eea;
    }

    .checkbox-container input[type="checkbox"]:checked + .checkmark::after {
        content: '✓';
        color: white;
        font-size: 0.8rem;
        font-weight: bold;
    }

    .checkbox-text {
        color: #4a5568;
        font-size: 0.9rem;
    }

    .terms-link {
        color: #667eea;
        text-decoration: none;
    }

    .terms-link:hover {
        color: #5a67d8;
        text-decoration: underline;
    }

    /* Button */
    .form-actions {
        margin-top: 2rem;
    }

    .btn-register {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-register:hover {
        background: linear-gradient(45deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    /* Error Alert */
    .error-alert {
        background: linear-gradient(45deg, #feb2b2, #fc8181);
        color: #742a2a;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        border: 1px solid rgba(248, 113, 113, 0.3);
    }

    .error-icon {
        font-size: 1.5rem;
        margin-top: 0.125rem;
    }

    .error-content h5 {
        margin: 0 0 0.75rem 0;
        font-weight: 600;
    }

    .error-content ul {
        margin: 0;
        padding-left: 1.5rem;
    }

    /* Footer */
    .auth-footer {
        text-align: center;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }

    .auth-footer p {
        color: #718096;
        margin: 0;
    }

    .auth-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .auth-link:hover {
        color: #5a67d8;
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .auth-content {
            margin-top: -60px;
        }

        .auth-card {
            padding: 2rem 1.5rem;
            margin: 0 1rem;
        }

        .auth-title {
            font-size: 1.5rem;
        }

        .form-row.two-columns {
            grid-template-columns: 1fr;
        }

        .form-control {
            padding: 0.875rem;
        }

        .btn-register {
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
        }
    }
</style>
@endsection