@extends('layouts.master')

@section('title')
    Ruang Buku
@endsection

@section('content')

<style>
    /* Full page blue background */
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%) !important;
        min-height: 100vh;
    }

    .main {
        background: transparent !important;
    }

    .starter-section {
        background: transparent !important;
    }
</style>

@auth
    <div class="welcome-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="welcome-text">
                        <i class="bi bi-person-hearts text-primary"></i>
                        Halo, <strong class="text-primary">{{ Auth::user()->name }}</strong>!
                        @if(Auth::user()->profile && Auth::user()->profile->age !== '-')
                            <span class="age-badge">({{ Auth::user()->profile->age }} tahun)</span>
                        @endif
                    </h2>
                    <p class="welcome-subtitle">Selamat datang kembali di Ruang Buku. Mari lanjutkan petualangan literaturmu!</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="reading-stats">
                        <div class="stat-item">
                            <i class="bi bi-book-half text-success"></i>
                            <span>Siap Membaca</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endauth

<style>
    /* General Reset */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px 0;
        margin: -20px -15px 30px -15px;
        color: white;
        border-radius: 0 0 20px 20px;
    }

    .welcome-text {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
        animation: fadeInLeft 1s ease;
    }

    .welcome-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        animation: fadeInLeft 1.2s ease;
    }

    .age-badge {
        background: rgba(255,255,255,0.2);
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.9rem;
        margin-left: 10px;
    }

    .reading-stats {
        text-align: center;
        animation: fadeInRight 1s ease;
    }

    .stat-item {
        background: rgba(255,255,255,0.1);
        padding: 15px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
    }

    .stat-item i {
        font-size: 2rem;
        display: block;
        margin-bottom: 8px;
    }

    /* Hero Section */
    .hero {
        position: relative;
        padding: 60px 20px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        margin-bottom: 60px;
        overflow: hidden;
        animation: slideShow 15s infinite ease-in-out;
    }

    /* Slideshow Background Images */
    @keyframes slideShow {
        0%, 25% {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://wallpaperaccess.com/full/4521373.jpg');
        }
        26%, 51% {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://wallpaperaccess.com/full/5097458.jpg');
        }
        52%, 77% {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://wallpaperaccess.com/full/4907599.jpg');
        }
        78%, 98% {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://wallpaperaccess.com/full/5487881.jpg');
        }
        100% {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://wallpaperaccess.com/full/4521373.jpg');
        }
    }

    .hero-overlay {
        background-color: rgba(30, 30, 30, 0.85);
        padding: 40px;
        border-radius: 16px;
        color: #fff;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        transform: translateY(0);
        transition: transform 0.3s ease;
    }

    .hero-overlay:hover {
        transform: translateY(-5px);
    }

    .hero-overlay h1 {
        font-size: 3rem;
        font-weight: 800;
        color: #00aaff;
        margin-bottom: 15px;
        letter-spacing: 0.5px;
    }

    .hero-overlay p {
        font-size: 1.2rem;
        color: #e0e0e0;
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .hero-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .btn-explore, .btn-genre {
        text-decoration: none;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-explore {
        background-color: #00aaff;
        color: #fff;
        box-shadow: 0 4px 12px rgba(0, 170, 255, 0.3);
    }

    .btn-explore:hover {
        background-color: #0088cc;
        transform: scale(1.05);
        box-shadow: 0 6px 16px rgba(0, 170, 255, 0.5);
        color: #fff;
    }

    .btn-genre {
        background-color: transparent;
        color: #00aaff;
        border: 2px solid #00aaff;
    }

    .btn-genre:hover {
        background-color: #00aaff;
        color: #fff;
        transform: scale(1.05);
    }

    /* Features Section */
    .features-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .features-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 60px;
    }

    .feature-card {
        text-align: center;
        padding: 40px 30px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .feature-icon i {
        font-size: 2rem;
        color: white;
    }

    .feature-card h4 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
    }

    .feature-card p {
        color: #666;
        font-size: 1rem;
        line-height: 1.6;
    }

    /* Genres Showcase */
    .genres-showcase {
        padding: 80px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .genres-showcase h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 60px;
    }

    .genre-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .genre-item {
        text-align: center;
        padding: 30px 20px;
        border-radius: 20px;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .genre-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0.1;
        transition: opacity 0.3s ease;
    }

    .genre-item:hover::before {
        opacity: 0.2;
    }

    .genre-item.fantasi { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
    .genre-item.mystery { background: linear-gradient(135deg, #f093fb, #f5576c); color: white; }
    .genre-item.romance { background: linear-gradient(135deg, #ffecd2, #fcb69f); color: #333; }
    .genre-item.scifi { background: linear-gradient(135deg, #a8edea, #fed6e3); color: #333; }
    .genre-item.business { background: linear-gradient(135deg, #ffd89b, #19547b); color: white; }
    .genre-item.motivation { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }

    .genre-item i {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
    }

    .genre-item h5 {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .genre-item p {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .genre-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    /* Auth Required Styles */
    .auth-required {
        border: 2px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }

    .auth-required .feature-icon {
        background: rgba(255, 255, 255, 0.2);
    }

    .auth-required h4 {
        color: white;
    }

    .auth-required p {
        color: rgba(255, 255, 255, 0.9);
    }

    /* Locked Content */
    .locked-content {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 3rem 2rem;
        text-align: center;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .lock-icon {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        border: 3px solid rgba(255, 255, 255, 0.4);
    }

    .lock-icon i {
        font-size: 2.5rem;
        color: white;
    }

    .locked-content h3 {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .locked-content p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        line-height: 1.6;
    }

    /* Section Info */
    .section-info {
        text-align: center;
        padding: 80px 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        margin: 40px 20px;
        animation: slideUp 1s ease-in-out;
        color: white;
    }

    .section-info h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: white;
        margin-bottom: 20px;
    }

    .section-info p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
        line-height: 1.7;
        max-width: 800px;
        margin: 0 auto 40px;
    }

    .stats-row {
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
        margin-top: 40px;
    }

    .stat-box {
        text-align: center;
        background: rgba(255,255,255,0.1);
        padding: 30px 25px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
        min-width: 150px;
        transition: transform 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-5px);
    }

    .stat-box i {
        font-size: 3rem;
        margin-bottom: 15px;
        color: #ffd700;
    }

    .stat-box h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .stat-box p {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes fadeInLeft {
        from { 
            opacity: 0; 
            transform: translateX(-30px);
        }
        to { 
            opacity: 1; 
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        from { 
            opacity: 0; 
            transform: translateX(30px);
        }
        to { 
            opacity: 1; 
            transform: translateX(0);
        }
    }

    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .hero-overlay {
        animation: slideUp 1.2s ease-out;
    }

    .feature-card {
        animation: slideUp 0.8s ease-out;
    }

    .genre-item {
        animation: slideUp 0.6s ease-out;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .welcome-text {
            font-size: 1.5rem;
        }

        .hero-overlay h1 {
            font-size: 2.5rem;
        }

        .hero-overlay p {
            font-size: 1.1rem;
        }

        .features-section h2,
        .genres-showcase h2,
        .section-info h2 {
            font-size: 2rem;
        }

        .stats-row {
            gap: 20px;
        }
    }

    @media (max-width: 768px) {
        .welcome-banner {
            margin: -20px -15px 20px -15px;
            text-align: center;
        }

        .welcome-text {
            font-size: 1.3rem;
        }

        .hero {
            padding: 40px 15px;
        }

        .hero-overlay {
            padding: 30px 20px;
        }

        .hero-overlay h1 {
            font-size: 2rem;
        }

        .hero-overlay p {
            font-size: 1rem;
        }

        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .btn-explore, .btn-genre {
            padding: 12px 24px;
            font-size: 1rem;
            width: 200px;
        }

        .features-section,
        .genres-showcase {
            padding: 60px 0;
        }

        .feature-card {
            padding: 30px 20px;
        }

        .genre-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .genre-item {
            padding: 20px 15px;
        }

        .genre-item i {
            font-size: 2.5rem;
        }

        .section-info {
            padding: 60px 20px;
            margin: 20px 10px;
        }

        .section-info h2 {
            font-size: 1.8rem;
        }

        .section-info p {
            font-size: 1rem;
        }

        .stats-row {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .stat-box {
            min-width: 120px;
            padding: 20px 15px;
        }
    }

    @media (max-width: 576px) {
        .welcome-text {
            font-size: 1.1rem;
        }

        .age-badge {
            display: block;
            margin: 10px auto 0;
            text-align: center;
            width: fit-content;
        }

        .hero-overlay h1 {
            font-size: 1.8rem;
        }

        .hero-overlay p {
            font-size: 0.95rem;
        }

        .features-section h2,
        .genres-showcase h2 {
            font-size: 1.8rem;
        }

        .section-info h2 {
            font-size: 1.6rem;
        }

        .genre-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .genre-item {
            padding: 15px 10px;
        }

        .genre-item i {
            font-size: 2rem;
        }

        .genre-item h5 {
            font-size: 1.1rem;
        }
    }
</style>

<div class="hero" aria-hidden="true">
    <div class="hero-overlay">
        <h1>🌟 Selamat Datang di <span class="text-primary">Ruang Buku</span></h1>
        <p>
            Temukan dunia pengetahuan melalui koleksi buku fiksi, petualangan, bisnis, hingga filsafat. 
            Mulai petualangan literaturmu sekarang dan rasakan pengalaman membaca yang tak terlupakan!
        </p>
        <div class="hero-buttons">
            @auth
                <a href="{{ route('book.index') }}" class="btn-explore">
                    <i class="bi bi-compass me-2"></i>Jelajahi Buku
                </a>
                <a href="/genre" class="btn-genre">
                    <i class="bi bi-bookmark-star me-2"></i>Lihat Genre
                </a>
            @else
                <a href="/login" class="btn-explore">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Mulai
                </a>
                <a href="/register" class="btn-genre">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </a>
            @endauth
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        @auth
            <h2 class="text-center mb-5">✨ Fitur Unggulan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4>Pencarian Mudah</h4>
                        <p>Temukan buku favoritmu dengan mudah menggunakan fitur pencarian berdasarkan judul atau genre.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bookmark-heart"></i>
                        </div>
                        <h4>Koleksi Lengkap</h4>
                        <p>22+ genre buku tersedia mulai dari fiksi, non-fiksi, bisnis, hingga pengembangan diri.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <h4>Diskusi & Komentar</h4>
                        <p>Berbagi pendapat dan berdiskusi dengan pembaca lain tentang buku yang kamu baca.</p>
                    </div>
                </div>
            </div>
        @else
            <h2 class="text-center mb-5">🔐 Akses Eksklusif Menanti</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card auth-required">
                        <div class="feature-icon">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                        <h4>Bergabunglah Sekarang</h4>
                        <p>Daftar untuk mengakses ribuan koleksi buku, genre lengkap, dan fitur diskusi eksklusif dengan pembaca lain.</p>
                        <a href="/register" class="btn btn-primary mt-3">
                            <i class="bi bi-person-plus me-2"></i>Daftar Gratis
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-card auth-required">
                        <div class="feature-icon">
                            <i class="bi bi-key-fill"></i>
                        </div>
                        <h4>Sudah Punya Akun?</h4>
                        <p>Login untuk melanjutkan petualangan literaturmu dan akses semua fitur premium yang sudah tersedia.</p>
                        <a href="/login" class="btn btn-outline-primary mt-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</div>

<!-- Popular Genres -->
<div class="genres-showcase">
    <div class="container">
        @auth
            <h2 class="text-center mb-5">📚 Genre Populer</h2>
            <div class="genre-grid">
                <div class="genre-item fantasi">
                    <i class="bi bi-magic"></i>
                    <h5>Fantasi</h5>
                    <p>Dunia magis menanti</p>
                </div>
                <div class="genre-item mystery">
                    <i class="bi bi-search"></i>
                    <h5>Misteri</h5>
                    <p>Pecahkan teka-teki</p>
                </div>
                <div class="genre-item romance">
                    <i class="bi bi-heart-fill"></i>
                    <h5>Romantis</h5>
                    <p>Kisah cinta indah</p>
                </div>
                <div class="genre-item scifi">
                    <i class="bi bi-rocket"></i>
                    <h5>Sci-Fi</h5>
                    <p>Masa depan teknologi</p>
                </div>
                <div class="genre-item business">
                    <i class="bi bi-briefcase"></i>
                    <h5>Bisnis</h5>
                    <p>Strategi sukses</p>
                </div>
                <div class="genre-item motivation">
                    <i class="bi bi-lightning"></i>
                    <h5>Motivasi</h5>
                    <p>Inspirasi hidup</p>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="/genre" class="btn btn-outline-primary btn-lg rounded-pill">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Semua Genre
                </a>
            </div>
        @else
            <h2 class="text-center mb-5">🚀 Eksplorasi Tak Terbatas</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="locked-content">
                        <div class="lock-icon">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h3>Genre Premium Menunggu</h3>
                        <p class="mb-4">Akses 22+ genre buku eksklusif mulai dari Fantasi, Misteri, Romantis, Sci-Fi, Bisnis, hingga Motivasi. Temukan buku favoritmu di setiap kategori!</p>
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="/register" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus me-2"></i>Daftar untuk Akses
                            </a>
                            <a href="/login" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sudah Punya Akun?
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</div>

<div class="section-info">
    <h2>🏛️ Apa Itu <span class="text-primary">Ruang Buku</span>?</h2>
    <p>
        Ruang Buku adalah platform digital terdepan untuk menyimpan, mengelola, dan menemukan buku favoritmu. 
        Dirancang khusus untuk pelajar, mahasiswa, dan pecinta buku dengan antarmuka yang ramah, modern, dan inspiratif.
        Bergabunglah dengan komunitas pembaca yang terus berkembang!
    </p>
    <div class="stats-row">
        <div class="stat-box">
            <i class="bi bi-book"></i>
            <h3>Ribuan</h3>
            <p>Koleksi Buku</p>
        </div>
        <div class="stat-box">
            <i class="bi bi-people"></i>
            <h3>Komunitas</h3>
            <p>Pembaca Aktif</p>
        </div>
        <div class="stat-box">
            <i class="bi bi-star-fill"></i>
            <h3>Premium</h3>
            <p>Pengalaman</p>
        </div>
    </div>
</div>

@endsection