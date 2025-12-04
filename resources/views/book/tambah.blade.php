@extends('layouts.master')

@section('title')
    Tambah Buku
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

    .form-container {
        max-width: 1000px;
        margin: 2rem auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        overflow: hidden;
        animation: slideUp 0.8s ease-out;
    }

    .form-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 40px 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .form-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        animation: float 20s linear infinite;
    }

    .form-header-content {
        position: relative;
        z-index: 2;
    }

    .form-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0 0 10px 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .form-header p {
        font-size: 1.2rem;
        opacity: 0.9;
        margin: 0;
    }

    .icon-circle {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2.5rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 40px;
        padding: 40px;
    }

    .form-section {
        background: rgba(255, 255, 255, 0.5);
        border-radius: 15px;
        padding: 30px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .form-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-title i {
        color: #667eea;
        font-size: 1.8rem;
    }

    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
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
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label i {
        color: #667eea;
    }

    .preview-container {
        text-align: center;
        margin-bottom: 20px;
    }

    .preview-image {
        width: 180px;
        height: 260px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #e2e8f0;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .preview-image:hover {
        border-color: #667eea;
        transform: scale(1.02);
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 20px 0 0 auto;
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
        padding: 15px 30px;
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
        padding: 20px;
        margin-bottom: 30px;
    }

    .required {
        color: #ef4444;
        font-weight: 600;
    }

    @keyframes slideUp {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @keyframes float {
        0% { transform: translateX(0) translateY(0) rotate(0deg); }
        100% { transform: translateX(-50px) translateY(-50px) rotate(360deg); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 20px;
        }
        
        .form-header {
            padding: 30px 20px;
        }
        
        .form-header h1 {
            font-size: 2rem;
        }
        
        .form-section {
            padding: 20px;
        }
    }
</style>

<div class="container">
    <form method="POST" action="/book" enctype="multipart/form-data">
        @csrf

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <!-- Header -->
            <div class="form-header">
                <div class="form-header-content">
                    <div class="icon-circle">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <h1>Tambah Buku Baru</h1>
                    <p>Tambahkan buku baru ke dalam koleksi perpustakaan digital</p>
                </div>
            </div>

            <div class="form-grid">
                <!-- Left: Cover & Genre -->
                <div class="form-section">
                    <div class="form-title">
                        <i class="bi bi-image-fill"></i>
                        Cover & Kategori
                    </div>
                    
                    <div class="preview-container">
                        <img src="https://via.placeholder.com/180x260/667eea/ffffff?text=Preview+Cover" 
                             alt="Preview Cover" 
                             class="preview-image"
                             id="imagePreview">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-cloud-upload"></i>
                                Upload Cover Buku <span class="required">*</span>
                            </label>
                            <input type="file" 
                                   class="form-control" 
                                   name="image" 
                                   accept="image/png,image/jpeg,image/jpg"
                                   onchange="previewImage(this)"
                                   required>
                            <small class="text-muted mt-1 d-block">
                                <i class="bi bi-info-circle me-1"></i>Format: PNG, JPG, JPEG (Max: 2MB)
                            </small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-tags"></i>
                            Genre Buku <span class="required">*</span>
                        </label>
                        <select name="genre_id" class="form-control" required>
                            <option value="">-- Pilih Genre Buku --</option>
                            @forelse ($genres as $item)
                                <option value="{{ $item->id }}" {{ old('genre_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @empty
                                <option value="" disabled>Belum ada genre tersedia</option>
                            @endforelse
                        </select>
                    </div>
                </div>

                <!-- Right: Book Details -->
                <div class="form-section">
                    <div class="form-title">
                        <i class="bi bi-journal-text"></i>
                        Detail Informasi
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-bookmark"></i>
                            Judul Buku <span class="required">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="title" 
                               placeholder="Masukkan judul buku..."
                               value="{{ old('title') }}"
                               required>
                        <small class="text-muted mt-1 d-block">
                            <i class="bi bi-lightbulb me-1"></i>Gunakan judul yang menarik dan mudah diingat
                        </small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-box-seam"></i>
                            Jumlah Stok <span class="required">*</span>
                        </label>
                        <input type="number" 
                               class="form-control" 
                               name="stok" 
                               placeholder="0"
                               value="{{ old('stok') }}"
                               min="0"
                               required>
                        <small class="text-muted mt-1 d-block">
                            <i class="bi bi-info-circle me-1"></i>Masukkan jumlah eksemplar buku yang tersedia
                        </small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-file-text"></i>
                            Sinopsis Buku <span class="required">*</span>
                        </label>
                        <textarea class="form-control" 
                                  name="summary" 
                                  rows="6" 
                                  placeholder="Tuliskan sinopsis atau ringkasan cerita buku ini..."
                                  required>{{ old('summary') }}</textarea>
                        <small class="text-muted mt-1 d-block">
                            <i class="bi bi-chat-quote me-1"></i>Sinopsis yang menarik akan membuat pembaca tertarik membaca
                        </small>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="/book" class="btn-cancel">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Simpan Buku</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function previewImage(input) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('imagePreview').src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    </form>
</div>
@endsection