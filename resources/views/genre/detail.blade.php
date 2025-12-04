@extends('layouts.master')

@section('title')
    {{ $genre->name ?? 'Detail Genre' }} - Ruang Buku
@endsection

@section('content')
<style>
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
    
    .container {
        background: transparent !important;
    }
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="text-white mb-4">Detail Genre: {{ $genre->name ?? 'Tidak Ditemukan' }}</h2>
            
            @if (isset($genre))
                <!-- Genre Info -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title">{{ $genre->name }}</h3>
                        <p class="text-muted">
                            <i class="bi bi-book-fill me-2"></i>
                            Total: {{ $genre->books->count() }} buku
                        </p>
                        <div class="mt-3">
                            <a href="/genre" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            @auth
                                @if(Auth::user()->role == 'admin')
                                    <a href="/genre/{{ $genre->id }}/edit" class="btn btn-warning ms-2">
                                        <i class="bi bi-pencil me-1"></i> Edit Genre
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Books List -->
                @if ($genre->books->count() > 0)
                    <div class="card">
                        <div class="card-header">
                            <h4 class="mb-0">Daftar Buku</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($genre->books as $book)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100">
                                            @if ($book->image && file_exists(public_path('storage/' . $book->image)))
                                                <img src="{{ url('storage/' . $book->image) }}" 
                                                     class="card-img-top" 
                                                     alt="{{ $book->title }}"
                                                     style="height: 200px; object-fit: cover;">
                                            @else
                                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                     style="height: 200px;">
                                                    <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                                                </div>
                                            @endif
                                            
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $book->title }}</h5>
                                                <p class="card-text">{{ Str::limit($book->summary, 80) }}</p>
                                                <p class="card-text">
                                                    <small class="text-muted">
                                                        <i class="bi bi-person me-1"></i>
                                                        {{ $book->user->name ?? 'Unknown' }}
                                                    </small>
                                                </p>
                                            </div>
                                            <div class="card-footer">
                                                <a href="/book/{{ $book->id }}" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-book text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4 class="text-muted">Belum Ada Buku</h4>
                            <p class="text-muted">Genre {{ $genre->name }} belum memiliki buku.</p>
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
                    </div>
                @endif
            @else
                <div class="alert alert-warning">
                    <h4><i class="bi bi-exclamation-triangle me-2"></i>Genre Tidak Ditemukan</h4>
                    <p>Genre yang Anda cari tidak ditemukan.</p>
                    <a href="/genre" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Genre
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection