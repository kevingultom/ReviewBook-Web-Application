@extends('layouts.master')

@section('title')
    Daftar Genre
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
    .genre-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        margin: -20px -15px 40px -15px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .genre-hero::before {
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

    .genre-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .genre-hero p {
        font-size: 1.3rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto 30px;
    }

    .genre-stats {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .stat-item {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 20px 30px;
        border-radius: 15px;
        border: 1px solid rgba(255,255,255,0.2);
        text-align: center;
        min-width: 120px;
    }

    .stat-item i {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 10px;
        color: #ffd700;
    }

    .stat-item h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-item p {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
    }

    .genre-controls {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .genre-title {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 0;
    }

    .genre-title h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .genre-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .admin-btn {
        background: linear-gradient(135deg, #00d4aa, #00a085);
        border: none;
        color: white;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 212, 170, 0.3);
    }

    .admin-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 212, 170, 0.4);
        color: white;
    }

    .genres-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .genre-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
        position: relative;
        overflow: hidden;
    }

    .genre-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .genre-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .genre-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .genre-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .genre-name {
        font-size: 1.4rem;
        font-weight: 700;
        color: #333;
        margin: 0;
        flex: 1;
    }

    .genre-description {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .genre-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-detail {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-detail:hover {
        transform: scale(1.05);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffc107, #ff8f00);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-edit:hover {
        transform: scale(1.05);
        color: white;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545, #c82333);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-delete:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 80px 40px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .empty-state i {
        font-size: 4rem;
        color: #667eea;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        color: #333;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        font-size: 1rem;
    }

    @keyframes slideUp {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .genre-card {
        animation: slideUp 0.6s ease-out;
    }

    .genre-card:nth-child(2) { animation-delay: 0.1s; }
    .genre-card:nth-child(3) { animation-delay: 0.2s; }
    .genre-card:nth-child(4) { animation-delay: 0.3s; }

    /* Responsive */
    @media (max-width: 768px) {
        .genre-hero {
            padding: 40px 20px;
        }
        
        .genre-hero h1 {
            font-size: 2rem;
        }
        
        .genre-hero p {
            font-size: 1.1rem;
        }
        
        .genre-stats {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .genre-controls {
            padding: 20px;
            flex-direction: column;
            text-align: center;
        }
        
        .genres-grid {
            grid-template-columns: 1fr;
        }
        
        .genre-actions {
            justify-content: center;
        }
    }
</style>

<!-- Hero Section -->
<div class="genre-hero">
    <div class="genre-hero-content">
        <h1>📚 Genre Buku</h1>
        <p>Jelajahi berbagai kategori buku dari fantasi hingga pengembangan diri. Temukan genre favoritmu dan mulai petualangan membaca yang tak terlupakan!</p>
        <div class="genre-stats">
            <div class="stat-item">
                <i class="bi bi-bookmarks"></i>
                <h3>{{ $genres->count() }}</h3>
                <p>Total Genre</p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Controls -->
    <div class="genre-controls">
        <div class="genre-title">
            <div class="genre-icon">
                <i class="bi bi-grid-3x3-gap"></i>
            </div>
            <h2>Semua Genre</h2>
        </div>

        @auth
            @if (Auth::user()->role === 'admin')
                <a href="/genre/create" class="admin-btn">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Genre</span>
                </a>
            @endif
        @endauth
    </div>

    @if($genres->isEmpty())
        <div class="empty-state">
            <i class="bi bi-bookmark-x"></i>
            <h3>Belum Ada Genre</h3>
            <p>Saat ini belum ada genre yang tersedia. Silakan tambah genre baru untuk memulai!</p>
        </div>
    @else
        <!-- Genres Grid -->
        <div class="genres-grid">
            @foreach ($genres as $item)
            <div class="genre-card">
                <div class="genre-header">
                    <div class="genre-number">{{ $loop->iteration }}</div>
                    <h3 class="genre-name">{{ $item->name }}</h3>
                </div>
                
                <p class="genre-description">
                    {{ Str::limit($item->description, 120) }}
                </p>
                
                <div class="genre-actions">
                    <a href="/genre/{{ $item->id }}" class="btn-detail">
                        <i class="bi bi-eye me-1"></i> Detail
                    </a>

                    @auth
                        @if (Auth::user()->role === 'admin')
                            <a href="/genre/{{ $item->id }}/edit" class="btn-edit">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>

                            <form action="/genre/{{ $item->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus genre ini? Semua buku dengan genre ini akan terpengaruh.')">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <!-- Back to Top Button -->
        <div class="text-center mt-5">
            <a href="#" class="admin-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">
                <i class="bi bi-arrow-up"></i>
                <span>Kembali ke Atas</span>
            </a>
        </div>
    @endif
</div>
@endsection
