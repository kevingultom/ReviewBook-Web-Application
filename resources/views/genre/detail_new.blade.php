@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f8f9fc;
    }

    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%);
        padding: 60px 0;
        color: white;
        text-align: center;
    }

    .hero-section h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .hero-section p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .breadcrumb-nav {
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .breadcrumb-item {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
    }

    .breadcrumb-current {
        color: white;
        font-weight: 600;
    }

    .genre-info-section {
        padding: 40px 0;
    }

    .genre-header-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .genre-icon {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .genre-meta h2 {
        margin: 0 0 10px 0;
        color: #333;
        font-size: 2rem;
        font-weight: 700;
    }

    .genre-description {
        color: #666;
        margin-bottom: 15px;
        font-size: 1rem;
    }

    .genre-stats {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .stat {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #777;
        font-size: 0.9rem;
    }

    .genre-actions {
        display: flex;
        gap: 10px;
    }

    .book-image {
        height: 200px;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
    }

    .book-placeholder {
        height: 200px;
        background: #f8f9fa;
        border-radius: 8px 8px 0 0;
    }

    .empty-state {
        padding: 60px 20px;
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="breadcrumb-nav">
            <a href="/" class="breadcrumb-item">Beranda</a>
            <i class="bi bi-chevron-right mx-2"></i>
            <a href="/genre" class="breadcrumb-item">Genre</a>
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

    <!-- Books Section -->
    @if (isset($genre) && $genre->books->count() > 0)
        <div class="books-section mt-5">
            <div class="section-header mb-4">
                <h3>Buku dalam Genre {{ $genre->name }}</h3>
                <p class="text-muted">Menampilkan {{ $genre->books->count() }} buku</p>
            </div>

            <div class="row">
                @foreach ($genre->books as $book)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="book-image-wrapper">
                                @if ($book->image && file_exists(public_path('storage/' . $book->image)))
                                    <img src="{{ url('storage/' . $book->image) }}" alt="{{ $book->title }}" class="card-img-top book-image">
                                @else
                                    <div class="book-placeholder d-flex align-items-center justify-content-center">
                                        <i class="bi bi-book fs-1 text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $book->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($book->summary, 100) }}</p>
                                <div class="book-meta">
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $book->user->name ?? 'Unknown' }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $book->created_at->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="/book/{{ $book->id }}" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="empty-state text-center mt-5">
            <div class="mb-3">
                <i class="bi bi-book fs-1 text-muted"></i>
            </div>
            <h4>Belum Ada Buku</h4>
            <p class="text-muted">Genre ini belum memiliki buku.</p>
            @auth
                <a href="/book/tambah" class="btn btn-primary">
                    <i class="bi bi-plus me-1"></i> Tambah Buku
                </a>
            @else
                <a href="/login" class="btn btn-outline-primary">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            @endauth
        </div>
    @endif
</div>
@endsection