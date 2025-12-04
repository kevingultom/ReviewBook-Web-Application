@extends('layouts.master')

@section('title')
    {{ $genre->name ?? 'Detail Genre' }} - Ruang Buku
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

    /* Hero Section */
    .genre-detail-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        margin: -20px -15px 40px -15px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .genre-detail-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        animation: float 20s linear infinite;
    }

    @keyframes float {
        0% { transform: translateX(0) translateY(0) rotate(0deg); }
        100% { transform: translateX(-50px) translateY(-50px) rotate(360deg); }
    }

    .genre-hero-content {
        position: relative;
        z-index: 2;
        animation: slideUp 1.2s ease-out;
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

    .genre-detail-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .genre-detail-hero p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        opacity: 0.9;
    }
</style>

<!-- Hero Section -->
<div class="genre-detail-hero">
    <div class="genre-hero-content">
        <div class="breadcrumb-nav">
            <a href="/home" class="breadcrumb-item">
                <i class="bi bi-house-fill"></i>
                Home
            </a>
            <i class="bi bi-chevron-right mx-2"></i>
            <a href="/genre" class="breadcrumb-item">Daftar Genre</a>
            <i class="bi bi-chevron-right mx-2"></i>
            <span class="breadcrumb-current">{{ $genre->name ?? 'Detail Genre' }}</span>
        </div>
        <h1>📚 {{ $genre->name ?? 'Detail Genre' }}</h1>
        <p>Temukan koleksi buku dalam kategori ini dan mulai petualangan literaturmu!</p>
    </div>
</div>

<div class="container">
    <!-- Genre Info Card -->
    @if (isset($genre))
        <div class="genre-info-section">
            <div class="genre-header-card">
                <div class="genre-icon">
                    <i class="bi bi-tag-fill"></i>
                </div>
                <div class="genre-meta">
                    <h2 class="genre-title">{{ $genre->name }}</h2>
                    <div class="genre-description">
                        {{ $genre->description ?? 'Tidak ada deskripsi untuk genre ini.' }}
                    </div>
                    <div class="genre-stats">
                        <div class="stat">
                            <i class="bi bi-book-fill"></i>
                            <span>{{ $genre->books->count() }} Buku</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-calendar"></i>
                            <span>{{ $genre->updated_at->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="genre-actions">
                        <a href="/genre" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        @auth
                            @if(Auth::user()->role == 'admin')
                                <a href="/genre/{{ $genre->id }}/edit" class="btn btn-warning">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle fs-2 me-2"></i>
            <h4>Genre tidak ditemukan</h4>
            <p>Silakan periksa kembali atau kembali ke halaman genre.</p>
            <a href="/genre" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Genre
            </a>
        </div>
    @endif

    /* Hero Section */
    .genre-detail-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%);
        min-height: 350px;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .genre-detail-hero::before {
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
        margin-top: -80px;
        position: relative;
        z-index: 10;
        padding-bottom: 4rem;
    }

    /* Genre Info Card */
    .genre-info-card {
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

    .genre-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .genre-icon-large {
        width: 100px;
        height: 100px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .genre-icon-large i {
        font-size: 3rem;
        color: white;
    }

    .genre-details {
        flex: 1;
    }

    .genre-name {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    .genre-stats {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #f7fafc;
        padding: 0.75rem 1.25rem;
        border-radius: 25px;
        color: #4a5568;
        font-weight: 500;
    }

    .stat-item i {
        color: #667eea;
    }

    .genre-description {
        margin-bottom: 2rem;
    }

    .description-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    .description-title i {
        color: #667eea;
    }

    .description-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #4a5568;
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid #667eea;
    }

    .genre-actions {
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

    /* Error State */
    .error-state {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 4rem 2rem;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .error-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(45deg, #fed7d7, #feb2b2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
    }

    .error-icon i {
        font-size: 3rem;
        color: #c53030;
    }

    .error-state h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    .error-state p {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    /* Books Section */
    .books-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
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

    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.8rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
    }

    .section-title i {
        color: #667eea;
    }

    .book-count {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }

    .book-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .book-image-wrapper {
        position: relative;
        overflow: hidden;
    }

    .book-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .book-card:hover .book-image {
        transform: scale(1.05);
    }

    .book-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-card:hover .book-overlay {
        opacity: 1;
    }

    .book-actions-overlay {
        display: flex;
        gap: 0.5rem;
    }

    .btn-view, .btn-edit-overlay {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .btn-view:hover, .btn-edit-overlay:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
        color: white;
    }

    .book-info {
        padding: 1.5rem;
    }

    .book-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.75rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .book-summary {
        color: #718096;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-meta {
        margin-bottom: 1rem;
    }

    .book-stock {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #f0fff4;
        color: #22543d;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .book-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-detail:hover {
        background: linear-gradient(45deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
        color: white;
    }

    .admin-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-edit-small, .btn-delete-small {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-edit-small {
        background: #fed7aa;
        color: #c2410c;
    }

    .btn-edit-small:hover {
        background: #fdba74;
        transform: scale(1.1);
    }

    .btn-delete-small {
        background: #fecaca;
        color: #dc2626;
    }

    .btn-delete-small:hover {
        background: #fca5a5;
        transform: scale(1.1);
    }

    /* Empty State */
    .empty-books {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(45deg, #e2e8f0, #cbd5e0);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
    }

    .empty-icon i {
        font-size: 3rem;
        color: #718096;
    }

    .empty-books h3 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #4a5568;
        margin-bottom: 1rem;
    }

    .empty-books p {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    .btn-add-book {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-add-book:hover {
        background: linear-gradient(45deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .main-content {
            margin-top: -60px;
        }

        .genre-info-card, .books-section {
            padding: 2rem 1.5rem;
        }

        .genre-header {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
        }

        .genre-name {
            font-size: 2rem;
        }

        .genre-stats {
            justify-content: center;
        }

        .books-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .section-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .book-actions {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .admin-actions {
            justify-content: center;
        }

        .genre-actions {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 2rem;
        }

        .breadcrumb-nav {
            font-size: 0.85rem;
        }

        .genre-info-card, .books-section {
            padding: 1.5rem 1rem;
        }

        .book-image {
            height: 200px;
        }

        .btn-detail {
            width: 100%;
            justify-content: center;
        }
    }
</style>

        <!-- Books Collection -->
        <div class="books-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-collection-fill"></i>
                    Koleksi Buku {{ $genre->name ?? 'Genre' }}
                </h2>
                <div class="book-count">
                    {{ isset($genre) ? $genre->books->count() : 0 }} {{ $genre->books->count() == 1 ? 'Buku' : 'Buku' }}
                </div>
            </div>

            <div class="books-grid" id="book-list">
                @if(isset($genre))
                    @forelse ($genre->books as $item)
                        <div class="book-card">
                            <div class="book-image-wrapper">
                                <img src="{{ url('images/' . $item->image) }}" 
                                     class="book-image" 
                                     alt="{{ $item->title }}" 
                                     loading="lazy">
                                <div class="book-overlay">
                                    <div class="book-actions-overlay">
                                        <a href="/book/{{ $item->id }}" class="btn-view" title="Lihat Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        @auth
                                            @if (Auth()->user()->role === 'admin')
                                                <a href="/book/{{ $item->id }}/edit" class="btn-edit-overlay" title="Edit Buku">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            </div>
                            
                            <div class="book-info">
                                <h3 class="book-title" title="{{ $item->title }}">{{ $item->title }}</h3>
                                <p class="book-summary">{{ Str::limit($item->summary, 120) }}</p>
                                
                                <div class="book-meta">
                                    <div class="book-stock">
                                        <i class="bi bi-box-seam"></i>
                                        <span>{{ $item->stok }} tersedia</span>
                                    </div>
                                </div>
                                
                                <div class="book-actions">
                                    <a href="/book/{{ $item->id }}" class="btn-detail">
                                        <i class="bi bi-eye"></i>
                                        <span>Lihat Detail</span>
                                    </a>
                                    
                                    @auth
                                        @if (Auth()->user()->role === 'admin')
                                            <div class="admin-actions">
                                                <a href="/book/{{ $item->id }}/edit" class="btn-edit-small" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="/book/{{ $item->id }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-delete-small" title="Hapus" 
                                                            onclick="return confirm('Yakin ingin menghapus buku {{ $item->title }}?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-books">
                            <div class="empty-icon">
                                <i class="bi bi-book"></i>
                            </div>
                            <h3>Belum Ada Buku</h3>
                            <p>Genre {{ $genre->name }} belum memiliki koleksi buku. Silakan tambahkan buku untuk memulai!</p>
                            @auth
                                @if(Auth::user()->role == 'admin')
                                    <a href="/book/create" class="btn-add-book">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Buku Pertama</span>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endforelse
                @endif
            </div>
        </div>
    </div>
</div>
</section>


@endsection