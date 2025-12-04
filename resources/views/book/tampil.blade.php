@extends('layouts.master')

@section('title')
    Daftar Buku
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

    :root {
        --primary: #2563eb;
        --primary-hover: #1d4ed8;
        --background: #ffffff;
        --card-bg: #f8fafc;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --shadow: rgba(0, 0, 0, 0.1);
        --shadow-hover: rgba(0, 0, 0, 0.2);
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --background: #1e293b;
            --card-bg: #2d3748;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --shadow: rgba(0, 0, 0, 0.3);
            --shadow-hover: rgba(0, 0, 0, 0.5);
        }
    }

    body {
        background-color: var(--background);
        color: var(--text-primary);
        transition: background-color 0.3s, color 0.3s;
    }

    .book-image {
        height: 280px;
        width: 100%;
        object-fit: cover;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        transition: transform 0.3s ease;
    }

    .card {
        border: none;
        background-color: var(--card-bg);
        box-shadow: 0 6px 12px var(--shadow);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 0.75rem;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px var(--shadow-hover);
    }

    .card:hover .book-image {
        transform: scale(1.05);
    }

    .card-body {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        color: var(--text-primary);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .badge-genre {
        background-color: var(--primary);
        color: white;
        font-size: 0.85rem;
        font-weight: 500;
        padding: 0.4rem 0.8rem;
        border-radius: 1rem;
        align-self: flex-start;
        transition: background-color 0.2s;
    }

    .badge-genre:hover {
        background-color: var(--primary-hover);
    }

    .card-text {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.5;
        flex-grow: 1;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }

    .card-footer {
        background-color: transparent;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .btn-info {
        background-color: var(--primary);
        border: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s, transform 0.2s;
    }

    .btn-info:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
    }

    .btn-success {
        background-color: #16a34a;
        border: none;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        transition: background-color 0.2s, transform 0.2s;
    }

    .btn-success:hover {
        background-color: #15803d;
        transform: translateY(-2px);
    }

    .btn-edit {
        background-color: #f43f5e;
        border: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s, transform 0.2s;
    }

    .btn-edit:hover {
        background-color: #e11d48;
        transform: translateY(-2px);
    }

    .btn-delete {
        background-color: #ef4444;
        border: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s, transform 0.2s;
    }

    .btn-delete:hover {
        background-color: #dc2626;
        transform: translateY(-2px);
    }

    .skeleton {
        background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite;
        border-radius: 0.5rem;
    }

    .skeleton-image {
        height: 280px;
        width: 100%;
    }

    .skeleton-text {
        height: 1.25rem;
        width: 80%;
        margin-bottom: 0.5rem;
    }

    .skeleton-badge {
        height: 1.5rem;
        width: 30%;
        border-radius: 1rem;
    }

    @keyframes skeleton-loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .book-image, .skeleton-image {
            height: 220px;
        }
        .card-title {
            font-size: 1.1rem;
        }
        .card-text {
            font-size: 0.9rem;
            -webkit-line-clamp: 2;
        }
        .card-footer {
            flex-direction: column;
            gap: 0.75rem;
        }
        .btn-info, .btn-edit, .btn-delete {
            width: 100%;
        }
    }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold display-6" style="color: var(--text-light);">
            <i class="bi bi-book-fill me-2"></i> Koleksi Buku
        </h2>
        @auth
            @if (Auth()->user()->role === 'admin')
                <a href="/book/create" class="btn btn-success shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Buku
                </a>
            @endif
        @endauth
    </div>

    <!-- Filter dan Search -->
    <form method="GET" action="" class="row mb-4 g-3">
        <div class="col-md-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari disini ...">
        </div>
        <div class="col-md-2">
            <select name="genre" class="form-select">
                <option value="">Semua Genre</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </form>

    <div class="row" id="book-list">
        @forelse($book as $item)
        <div class="col-md-4 col-sm-6 mb-4 d-flex align-items-stretch">
            <div class="card">
                <img src="{{ url('images/' . $item->image) }}" class="card-img-top book-image" alt="{{ $item->title }}" loading="lazy">
                <div class="card-body">
                    <h5 class="card-title" title="{{ $item->title }}">{{ $item->title }}</h5>
                    <span class="badge badge-genre">{{ $item->genre->name }}</span>
                    <p class="card-text">{{ Str::limit($item->summary, 120) }}</p>
                </div>
                <div class="card-footer">
                    <a href="/book/{{ $item->id }}" class="btn btn-info btn-sm" title="Lihat Detail">
                        <i class="bi bi-eye fs-6"></i> Lihat Detail
                    </a>
                    @auth
                        @if (Auth()->user()->role === 'admin')
                            <a href="/book/{{ $item->id }}/edit" class="btn btn-edit btn-sm" title="Edit Buku">
                                <i class="bi bi-pencil fs-6"></i> Edit
                            </a>
                            <form action="/book/{{ $item->id }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete btn-sm" title="Hapus Buku" onclick="return confirm('Yakin ingin menghapus buku ini?');">
                                    <i class="bi bi-trash fs-6"></i> Hapus
                                </button>
                            </form>
                        @endif
                    @endauth
                    <span class="text-muted small">{{ $item->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-book-half display-3 text-muted mb-3 d-block"></i>
            <h4 class="text-muted">Tidak ada buku tersedia saat ini.</h4>
            <p class="text-muted">Coba lagi nanti atau tambahkan buku baru!</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Skeleton Loading Template -->
<template id="skeleton-template">
    <div class="col-md-4 col-sm-6 mb-4 d-flex align-items-stretch">
        <div class="card">
            <div class="skeleton skeleton-image"></div>
            <div class="card-body">
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-badge"></div>
                <div class="skeleton skeleton-text" style="width: 60%;"></div>
            </div>
            <div class="card-footer">
                <div class="skeleton skeleton-text" style="width: 40%;"></div>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const bookList = document.getElementById('book-list');
    const skeletonTemplate = document.getElementById('skeleton-template').content;

    for (let i = 0; i < 6; i++) {
        bookList.appendChild(document.importNode(skeletonTemplate, true));
    }

    setTimeout(() => {
        document.querySelectorAll('.skeleton').forEach(el => el.parentElement.remove());
    }, 1500);
});
</script>

@endsection