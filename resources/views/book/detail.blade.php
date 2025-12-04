@extends('layouts.master')

@section('title')
    Detail Buku - {{ $book->title }}
@endsection

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-overlay">
        <div class="container">
            <div class="hero-content">
                <div class="breadcrumb-nav">
                    <a href="/home" class="breadcrumb-item">
                        <i class="bi bi-house-fill"></i>
                        Home
                    </a>
                    <i class="bi bi-chevron-right mx-2"></i>
                    <a href="/book" class="breadcrumb-item">Koleksi Buku</a>
                    <i class="bi bi-chevron-right mx-2"></i>
                    <span class="breadcrumb-current">{{ $book->title }}</span>
                </div>
                <h1 class="hero-title">Detail Buku</h1>
                <p class="hero-subtitle">Informasi lengkap dan ulasan pembaca</p>
            </div>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <!-- Book Details Section -->
        <div class="book-detail-container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="book-cover-section">
                        <div class="book-cover-wrapper">
                            <img src="{{ url('images/' . $book->image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="book-cover-image">
                            <div class="book-cover-overlay">
                                <i class="bi bi-eye-fill"></i>
                            </div>
                        </div>
                        <div class="book-stats">
                            <div class="stat-item">
                                <i class="bi bi-box-seam-fill"></i>
                                <div>
                                    <span class="stat-value">{{ $book->stok }}</span>
                                    <span class="stat-label">Stok Tersedia</span>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-chat-dots-fill"></i>
                                <div>
                                    <span class="stat-value">{{ $book->comments->count() }}</span>
                                    <span class="stat-label">Komentar</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="book-info-section">
                        <div class="book-header">
                            <div class="genre-badge">
                                <i class="bi bi-tag-fill"></i>
                                {{ $book->genre->name ?? 'Belum dikategorikan' }}
                            </div>
                            <h1 class="book-title">{{ $book->title }}</h1>
                        </div>
                        
                        <div class="book-summary">
                            <h3 class="section-title">
                                <i class="bi bi-file-text-fill"></i>
                                Sinopsis
                            </h3>
                            <div class="summary-content">
                                {{ $book->summary }}
                            </div>
                        </div>

                        <div class="book-actions">
                            <a href="{{ url('/book') }}" class="btn-back">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali ke Koleksi</span>
                            </a>
                            @auth
                                @if(Auth::user()->role == 'admin')
                                    <a href="/book/{{ $book->id }}/edit" class="btn-edit">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit Buku</span>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="comments-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-chat-dots-fill"></i>
                    Komentar Pembaca
                </h2>
                <div class="comment-count">
                    {{ $book->comments->count() }} {{ $book->comments->count() == 1 ? 'Komentar' : 'Komentar' }}
                </div>
            </div>

            <div class="comments-list">
                @forelse ($book->comments as $item)
                    <div class="comment-card">
                        <div class="comment-header">
                            <div class="user-info">
                                <div class="user-avatar">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <div class="user-details">
                                    <h5 class="user-name">{{ $item->user->name }}</h5>
                                    <span class="comment-time">{{ $item->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="comment-content">
                            {{ $item->content }}
                        </div>
                    </div>
                @empty
                    <div class="empty-comments">
                        <div class="empty-icon">
                            <i class="bi bi-chat-square-dots"></i>
                        </div>
                        <h4>Belum ada komentar</h4>
                        <p>Jadilah yang pertama memberikan komentar untuk buku ini!</p>
                    </div>
                @endforelse
            </div>

            <!-- Comment Form -->
            @auth
                <div class="comment-form-section">
                    <div class="form-header">
                        <h3 class="form-title">
                            <i class="bi bi-pencil-square"></i>
                            Tulis Komentar Anda
                        </h3>
                        <p class="form-subtitle">Bagikan pendapat Anda tentang buku ini</p>
                    </div>
                    
                    <div class="comment-form-card">
                        <form method="POST" action="/comments/{{ $book->id }}" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Validation Errors -->
                            @if ($errors->any())
                                <div class="error-alert">
                                    <div class="error-icon">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                    </div>
                                    <div class="error-content">
                                        <h5>Terjadi Kesalahan!</h5>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="content" class="form-label">
                                    <i class="bi bi-chat-text"></i>
                                    Komentar Anda <span class="required">*</span>
                                </label>
                                <textarea class="form-control" 
                                          id="content" 
                                          name="content" 
                                          rows="5" 
                                          placeholder="Tulis komentar Anda tentang buku ini..." 
                                          required>{{ old('content') }}</textarea>
                                <small class="form-hint">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Bagikan pengalaman dan pendapat Anda tentang buku ini
                                </small>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn-submit">
                                    <i class="bi bi-send-fill"></i>
                                    <span>Kirim Komentar</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="login-prompt">
                    <div class="login-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h4>Ingin Berkomentar?</h4>
                    <p>Silakan <a href="{{ route('login') }}" class="login-link">login</a> terlebih dahulu untuk dapat memberikan komentar</p>
                </div>
            @endauth
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%);
        min-height: 300px;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .hero-overlay {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .hero-content {
        text-align: center;
        color: white;
    }

    .breadcrumb-nav {
        margin-bottom: 2rem;
        font-size: 0.95rem;
    }

    .breadcrumb-item {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-item:hover {
        color: white;
    }

    .breadcrumb-current {
        color: white;
        font-weight: 600;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 0;
        opacity: 0.9;
    }

    /* Main Content */
    .main-content {
        margin-top: -50px;
        position: relative;
        z-index: 10;
        padding-bottom: 4rem;
    }

    .book-detail-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
        margin-bottom: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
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

    /* Book Cover Section */
    .book-cover-section {
        text-align: center;
    }

    .book-cover-wrapper {
        position: relative;
        display: inline-block;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 2rem;
    }

    .book-cover-wrapper:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    }

    .book-cover-image {
        width: 100%;
        max-width: 300px;
        height: 450px;
        object-fit: cover;
        display: block;
    }

    .book-cover-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .book-cover-overlay i {
        font-size: 3rem;
        color: white;
    }

    .book-cover-wrapper:hover .book-cover-overlay {
        opacity: 1;
    }

    .book-stats {
        display: flex;
        justify-content: space-around;
        gap: 1rem;
    }

    .stat-item {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 1.5rem 1rem;
        border-radius: 15px;
        text-align: center;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .stat-item i {
        font-size: 1.5rem;
    }

    .stat-value {
        display: block;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .stat-label {
        display: block;
        font-size: 0.85rem;
        opacity: 0.9;
    }

    /* Book Info Section */
    .book-info-section {
        padding-left: 2rem;
    }

    .book-header {
        margin-bottom: 2rem;
    }

    .genre-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .book-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0;
        line-height: 1.2;
    }

    .book-summary {
        margin-bottom: 2rem;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.25rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 1rem;
    }

    .section-title i {
        color: #667eea;
    }

    .summary-content {
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid #667eea;
        line-height: 1.8;
        color: #4a5568;
        font-size: 1.05rem;
    }

    .book-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-back, .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-back {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-back:hover {
        background: #cbd5e0;
        color: #2d3748;
        transform: translateX(-5px);
    }

    .btn-edit {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }

    .btn-edit:hover {
        background: linear-gradient(45deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    /* Comments Section */
    .comments-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
        margin-bottom: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .comment-count {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .comments-list {
        margin-bottom: 3rem;
    }

    .comment-card {
        background: #f7fafc;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border-left: 4px solid #667eea;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .comment-card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .comment-header {
        margin-bottom: 1rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .user-name {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
    }

    .comment-time {
        font-size: 0.85rem;
        color: #718096;
    }

    .comment-content {
        color: #4a5568;
        line-height: 1.6;
        font-size: 1rem;
    }

    .empty-comments {
        text-align: center;
        padding: 3rem 2rem;
        color: #718096;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-comments h4 {
        margin-bottom: 0.5rem;
        color: #4a5568;
    }

    /* Comment Form */
    .comment-form-section {
        border-top: 2px solid #e2e8f0;
        padding-top: 2rem;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .form-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .form-title i {
        color: #667eea;
    }

    .form-subtitle {
        color: #718096;
        margin: 0;
    }

    .comment-form-card {
        background: #f7fafc;
        border-radius: 15px;
        padding: 2rem;
        border: 1px solid #e2e8f0;
    }

    .error-alert {
        background: linear-gradient(45deg, #feb2b2, #fc8181);
        color: #742a2a;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .error-icon {
        font-size: 1.25rem;
        margin-top: 0.125rem;
    }

    .error-content h5 {
        margin: 0 0 0.5rem 0;
        font-weight: 600;
    }

    .error-content ul {
        margin: 0;
        padding-left: 1rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #4a5568;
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
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        resize: vertical;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-hint {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #718096;
    }

    .form-actions {
        text-align: right;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background: linear-gradient(45deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .login-prompt {
        text-align: center;
        padding: 2rem;
        background: #f7fafc;
        border-radius: 15px;
        border: 2px dashed #cbd5e0;
    }

    .login-icon {
        font-size: 3rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .login-prompt h4 {
        color: #4a5568;
        margin-bottom: 0.5rem;
    }

    .login-prompt p {
        color: #718096;
        margin: 0;
    }

    .login-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link:hover {
        color: #5a67d8;
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .book-detail-container {
            padding: 2rem 1.5rem;
            margin-top: -30px;
        }

        .book-info-section {
            padding-left: 0;
            margin-top: 2rem;
        }

        .book-title {
            font-size: 2rem;
        }

        .book-actions {
            justify-content: center;
        }

        .comments-section {
            padding: 2rem 1.5rem;
        }

        .comment-form-card {
            padding: 1.5rem;
        }

        .section-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .stat-item {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
@endsection 