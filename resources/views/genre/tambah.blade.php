@extends('layouts.master')

@section('title')
    Tambah Genre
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

    .form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .form-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 30px;
        border-radius: 20px 20px 0 0;
        text-align: center;
        margin: -30px -30px 30px -30px;
    }

    .form-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .form-header p {
        margin: 10px 0 0 0;
        opacity: 0.9;
        font-size: 1.1rem;
    }

    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background: rgba(255, 255, 255, 1);
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        color: white;
    }

    .btn-cancel {
        background: transparent;
        border: 2px solid #e2e8f0;
        color: #64748b;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel:hover {
        border-color: #cbd5e1;
        color: #475569;
        transform: translateY(-1px);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: #dc2626;
        border-radius: 12px;
        padding: 16px;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.8rem;
    }

    @keyframes slideUp {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .form-card {
        animation: slideUp 0.8s ease-out;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-header {
            padding: 20px;
            margin: -20px -20px 20px -20px;
        }
        
        .form-header h2 {
            font-size: 1.6rem;
        }
        
        .container {
            padding: 0 15px;
        }
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card form-card shadow-lg rounded-4 border-0">
                <div class="card-body p-5">
                    <div class="form-header">
                        <div class="icon-circle">
                            <i class="bi bi-bookmark-plus-fill"></i>
                        </div>
                        <h2>Tambah Genre Baru</h2>
                        <p>Tambahkan kategori buku baru untuk memperkaya koleksi perpustakaan</p>
                    </div>

                    {{-- Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-circle-fill me-1"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/genre">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label">
                                <i class="bi bi-tag-fill me-2 text-primary"></i>Nama Genre
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   name="name" 
                                   id="name" 
                                   placeholder="Contoh: Fantasi, Misteri, Romansa..." 
                                   value="{{ old('name') }}"
                                   required>
                            <small class="text-muted mt-1 d-block">
                                <i class="bi bi-info-circle me-1"></i>Nama genre harus minimal 4 karakter dan maksimal 100 karakter
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-text-paragraph me-2 text-primary"></i>Deskripsi Genre
                            </label>
                            <textarea class="form-control" 
                                      name="description" 
                                      id="description" 
                                      rows="5" 
                                      placeholder="Jelaskan karakteristik dan ciri khas genre ini. Misalnya: 'Genre fantasi menghadirkan dunia magis dengan elemen supernatural, makhluk mistis, dan petualangan yang melampaui batas realitas...'"
                                      required>{{ old('description') }}</textarea>
                            <small class="text-muted mt-1 d-block">
                                <i class="bi bi-lightbulb me-1"></i>Deskripsi yang menarik akan membantu pembaca memilih buku yang tepat
                            </small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="/genre" class="btn-cancel">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali</span>
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="bi bi-check-circle me-2"></i>Simpan Genre
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
