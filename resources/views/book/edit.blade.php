@extends('layouts.master')

@section('title')
    Edit Buku - {{ $book->title }}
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
                    <span class="breadcrumb-current">Edit Buku</span>
                </div>
                <div class="icon-circle">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h1 class="hero-title">Edit Buku</h1>
                <p class="hero-subtitle">Perbarui informasi buku dalam koleksi perpustakaan</p>
            </div>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <form method="POST" action="/book/{{ $book->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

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

            <div class="form-container">
                <div class="form-grid">
                    <!-- Left: Cover & Genre -->
                    <div class="form-section">
                        <div class="form-title">
                            <i class="bi bi-image-fill"></i>
                            Cover & Kategori
                        </div>
                        
                        <div class="current-cover-section">
                            <label class="form-label">Cover Saat Ini</label>
                            <div class="current-cover-wrapper">
                                <img src="{{ url('images/' . $book->image) }}" 
                                     alt="Cover {{ $book->title }}" 
                                     class="current-cover-image"
                                     id="currentCover">
                                <div class="cover-overlay">
                                    <i class="bi bi-eye-fill"></i>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-cloud-upload"></i>
                                Ganti Cover Buku
                            </label>
                            <input type="file" 
                                   class="form-control" 
                                   name="image" 
                                   accept="image/png,image/jpeg,image/jpg"
                                   onchange="previewNewImage(this)">
                            <small class="text-muted mt-1 d-block">
                                <i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengubah cover
                            </small>
                            
                            <!-- Preview New Image -->
                            <div class="new-preview-section" id="newPreview" style="display: none;">
                                <label class="form-label mt-3">Preview Cover Baru</label>
                                <div class="new-cover-wrapper">
                                    <img src="" alt="Preview Cover Baru" class="new-cover-image" id="newCoverImage">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-tags"></i>
                                Genre Buku <span class="required">*</span>
                            </label>
                            <select name="genre_id" class="form-control" required>
                                <option value="">-- Pilih Genre Buku --</option>
                                @foreach ($genres as $item)
                                    <option value="{{ $item->id }}" {{ $book->genre_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Right: Book Details -->
                    <div class="form-section">
                        <div class="form-title">
                            <i class="bi bi-journal-text"></i>
                            Edit Informasi Buku
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-bookmark"></i>
                                Judul Buku <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   name="title" 
                                   value="{{ old('title', $book->title) }}"
                                   placeholder="Masukkan judul buku..."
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
                                   value="{{ old('stok', $book->stok) }}"
                                   min="0"
                                   placeholder="0"
                                   required>
                            <small class="text-muted mt-1 d-block">
                                <i class="bi bi-info-circle me-1"></i>Jumlah eksemplar buku yang tersedia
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
                                      required>{{ old('summary', $book->summary) }}</textarea>
                            <small class="text-muted mt-1 d-block">
                                <i class="bi bi-chat-quote me-1"></i>Sinopsis yang menarik akan membuat pembaca tertarik
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="/book" class="btn-cancel">
                                <i class="bi bi-arrow-left"></i>
                                <span>Kembali</span>
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewNewImage(input) {
        const newPreview = document.getElementById('newPreview');
        const newCoverImage = document.getElementById('newCoverImage');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                newCoverImage.src = e.target.result;
                newPreview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            newPreview.style.display = 'none';
        }
    }
</script>

<!-- Custom Styles -->
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%);
        min-height: 350px;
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

    .icon-circle {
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

    .icon-circle i {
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

    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 3rem;
        margin-bottom: 2rem;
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

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 3rem;
        align-items: start;
    }

    .form-section {
        background: rgba(247, 250, 252, 0.8);
        backdrop-filter: blur(5px);
        border-radius: 15px;
        padding: 2rem;
        border: 1px solid rgba(226, 232, 240, 0.5);
        animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .form-title i {
        color: #667eea;
    }

    /* Cover Sections */
    .current-cover-section {
        margin-bottom: 2rem;
    }

    .current-cover-wrapper, .new-cover-wrapper {
        position: relative;
        display: inline-block;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease;
        margin-bottom: 1rem;
    }

    .current-cover-wrapper:hover, .new-cover-wrapper:hover {
        transform: translateY(-5px);
    }

    .current-cover-image, .new-cover-image {
        width: 100%;
        max-width: 200px;
        height: 280px;
        object-fit: cover;
        display: block;
    }

    .cover-overlay {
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

    .cover-overlay i {
        font-size: 2rem;
        color: white;
    }

    .current-cover-wrapper:hover .cover-overlay {
        opacity: 1;
    }

    .new-preview-section {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
    }

    /* Form Elements */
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

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .text-muted {
        font-size: 0.85rem;
        color: #718096;
    }

    /* Buttons */
    .btn-cancel, .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.875rem 2rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-cancel {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-cancel:hover {
        background: #cbd5e0;
        color: #2d3748;
        transform: translateX(-5px);
    }

    .btn-save {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }

    .btn-save:hover {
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

        .form-container {
            padding: 2rem 1.5rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .form-section {
            padding: 1.5rem;
        }

        .current-cover-image, .new-cover-image {
            max-width: 150px;
            height: 220px;
        }

        .d-flex {
            flex-direction: column;
            gap: 1rem;
        }

        .btn-cancel, .btn-save {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection
