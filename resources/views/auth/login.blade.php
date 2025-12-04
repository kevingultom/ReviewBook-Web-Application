@extends('layouts.master')

@section('title')
    Login - Ruang Buku
@endsection

@section('content')
<!-- Hero Section -->
<div class="auth-hero">
    <div class="auth-hero-overlay">
        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <h1 class="hero-title">Selamat Datang Kembali</h1>
                <p class="hero-subtitle">Masuk ke akun Anda dan lanjutkan petualangan literatur</p>
            </div>
        </div>
    </div>
</div>

<div class="auth-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h2 class="auth-title">Login ke Akun</h2>
                        <p class="auth-description">Masukkan email dan password untuk mengakses koleksi buku</p>
                    </div>

                    <form method="POST" action="/login" class="auth-form">
                        @csrf

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="error-alert">
                                <div class="error-icon">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <div class="error-content">
                                    <h5>Login Gagal!</h5>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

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
                        </div>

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
                                       placeholder="Masukkan password Anda"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-login">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Masuk ke Akun</span>
                            </button>
                        </div>
                    </form>

                    <div class="auth-footer">
                        <p>Belum punya akun? <a href="/register" class="auth-link">Daftar sekarang</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.className = 'bi bi-eye-slash';
        } else {
            passwordField.type = 'password';
            toggleIcon.className = 'bi bi-eye';
        }
    }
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

    .form-actions {
        margin-top: 2rem;
    }

    .btn-login {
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

    .btn-login:hover {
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

        .form-control {
            padding: 0.875rem;
        }

        .btn-login {
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
        }
    }
</style>
@endsection 