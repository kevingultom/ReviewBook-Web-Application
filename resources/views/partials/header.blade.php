<header id="header" class="header d-flex align-items-center sticky-top bg-white shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Logo (Kiri) -->
        <a href="/" class="logo d-flex align-items-center text-decoration-none">
            <img src="https://png.pngtree.com/png-vector/20240515/ourmid/pngtree-open-book-logo-png-image_12467719.png" alt="RuangBuku Logo" style="height: 40px; margin-right: 0.5rem;">
            <h1 class="sitename mb-0 fw-bold" style="font-size: 1.75rem;">
                <span style="color: #000;">Ruang</span><span style="color: #007bff;">Buku</span><span class="text-primary fs-3">.</span>
            </h1>
        </a>

        <!-- Menu (Tengah) -->
        <nav id="navmenu" class="navmenu d-flex align-items-center">
            <ul class="d-flex gap-4 list-unstyled mb-0 m-auto">
                <li><a href="/" class="nav-link text-dark fw-medium">Home</a></li>
                @auth
                    <li><a href="/genre" class="nav-link text-dark fw-medium">Genre</a></li>
                    <li><a href="/book" class="nav-link text-dark fw-medium">Books</a></li>
                    <li><a href="/profile" class="nav-link text-dark fw-medium">Profile</a></li>
                @else
                    <li><span class="nav-link text-muted fw-medium" title="Login untuk akses">
                        <i class="bi bi-lock-fill me-1"></i>Genre
                    </span></li>
                    <li><span class="nav-link text-muted fw-medium" title="Login untuk akses">
                        <i class="bi bi-lock-fill me-1"></i>Books  
                    </span></li>
                @endauth
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list text-dark fs-4"></i>
        </nav>

        <!-- Logout/Authentication (Kanan) -->
        <div class="auth-section d-flex align-items-center">
            @guest
                <a href="/login" class="btn btn-outline-primary btn-sm me-2 rounded-pill clickable-btn">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    <span>Login</span>
                </a>
                <a href="/register" class="btn btn-outline-info btn-sm rounded-pill clickable-btn">
                    <i class="bi bi-person-plus me-1"></i>
                    <span>Register</span>
                </a>
            @endguest

            @auth
                <form action="/logout" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>

<style>
    .header {
        transition: all 0.3s ease;
        border-bottom: 1px solid #eee;
    }
    .header.shadow-sm {
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }
    .nav-link {
        position: relative;
        transition: color 0.2s ease;
        padding: 0.5rem 1rem;
    }
    .nav-link:hover {
        color: #007bff !important;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -4px;
        left: 0;
        background-color: #007bff;
        transition: width 0.2s ease;
    }
    .nav-link:hover::after {
        width: 100%;
    }
    .btn-sm {
        padding: 0.25rem 1rem;
        font-size: 0.875rem;
    }
    .btn-outline-primary, .btn-outline-info {
        border-width: 2px;
        color: #007bff;
        background-color: transparent;
        transition: all 0.2s ease;
    }
    .clickable-btn:hover {
        background-color: #f8f9fa;
        color: #0056b3;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .btn-outline-primary:hover, .btn-outline-info:hover {
        background-color: #f8f9fa;
        color: #0056b3;
    }
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }
    .mobile-nav-toggle {
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .mobile-nav-toggle:hover {
        color: #007bff;
    }
    @media (max-width: 991px) {
        .navmenu ul {
            display: none;
        }
    }
</style>