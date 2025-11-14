@extends('public.layout')

@section('title', 'Galeri Foto - Galeri Sekolah')
@section('description', 'Jelajahi koleksi foto-foto kegiatan sekolah, prestasi siswa, dan momen bersejarah yang terdokumentasi dengan baik.')

@section('content')
<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in">
                <nav class="breadcrumb-nav mb-3">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span class="separator">/</span>
                    <span class="current">Galeri Foto</span>
                </nav>
                <h1 class="page-title mb-4">Galeri Foto Sekolah</h1>
                <p class="page-subtitle mb-4">
                    Dokumentasi visual perjalanan pendidikan, kegiatan siswa, dan prestasi yang membanggakan. 
                    Momen-momen bersejarah yang diabadikan dengan penuh makna untuk kenangan abadi.
                </p>
                <div class="page-stats">
                    <div class="stat-item">
                        <span class="stat-number">{{ $galleries->total() }}</span>
                        <span class="stat-label">Total Foto</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $categories->count() }}</span>
                        <span class="stat-label">Kategori</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($totalViews) }}</span>
                        <span class="stat-label">Total Views</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-in" style="animation-delay: 0.3s;">
                <div class="hero-illustration">
                    <div class="illustration-bg"></div>
                    <div class="illustration-content">
                        <i class="fas fa-camera-retro"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="filter-container fade-in">
            <form method="GET" class="filter-form" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-6">
                        <label class="filter-label">Cari Foto</label>
                        <div class="search-input-container">
                            <input type="text" name="search" class="form-control search-input" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan judul atau deskripsi...">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <label class="filter-label">Kategori</label>
                        <select name="category" class="form-control filter-select">
                            <option value="">Semua</option>
                            @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ ucfirst($category) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <label class="filter-label">Urutkan</label>
                        <select name="sort" class="form-control filter-select">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                            <option value="most_viewed" {{ request('sort') == 'most_viewed' ? 'selected' : '' }}>Paling Dilihat</option>
                            <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Judul A-Z</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="filter-label">Per Halaman</label>
                        <select name="per_page" class="form-control filter-select">
                            <option value="12" {{ request('per_page') == '12' ? 'selected' : '' }}>12</option>
                            <option value="24" {{ request('per_page') == '24' ? 'selected' : '' }}>24</option>
                            <option value="48" {{ request('per_page') == '48' ? 'selected' : '' }}>48</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i>
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Gallery Content -->
<section class="gallery-content">
    <div class="container">
        @if($galleries->count() > 0)
            <!-- Results Info -->
            <div class="results-info fade-in mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="results-text">
                        Menampilkan <strong>{{ $galleries->firstItem() }}-{{ $galleries->lastItem() }}</strong> 
                        dari <strong>{{ $galleries->total() }}</strong> foto
                        @if(request('search'))
                            untuk "<strong>{{ request('search') }}</strong>"
                        @endif
                        @if(request('category'))
                            dalam kategori "<strong>{{ ucfirst(request('category')) }}</strong>"
                        @endif
                    </div>
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid" id="galleryGrid">
                @foreach($galleries as $index => $gallery)
                <div class="gallery-item fade-in" style="animation-delay: {{ 0.1 * ($index % 12) }}s;">
                    <div class="gallery-card">
                        <div class="gallery-image-container">
                            <img src="{{ Storage::url($gallery->image_path) }}" 
                                 alt="{{ $gallery->title }}" 
                                 class="gallery-image"
                                 loading="lazy">
                            
                            <!-- Image Overlay -->
                            <div class="gallery-overlay">
                                <div class="overlay-top">
                                    <span class="category-badge">{{ ucfirst($gallery->category) }}</span>
                                    @if($gallery->is_featured)
                                        <span class="featured-badge">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    @endif
                                </div>
                                <div class="overlay-bottom">
                                    <div class="gallery-stats">
                                        <span class="views">
                                            <i class="fas fa-eye"></i>
                                            {{ $gallery->views }} kali dilihat
                                        </span>
                                        <span class="date">
                                            <i class="fas fa-calendar"></i>
                                            {{ $gallery->created_at->format('M Y') }}
                                        </span>
                                    </div>
                                    <div class="gallery-actions">
                                        <a href="{{ route('gallery.show', $gallery) }}" 
                                           class="action-btn view-btn-action" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="action-btn share-btn" 
                                                title="Bagikan"
                                                onclick="shareImage('{{ $gallery->title }}', '{{ route('gallery.show', $gallery) }}')">
                                            <i class="fas fa-share-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gallery Info -->
                        <div class="gallery-info">
                            <h3 class="gallery-title">
                                <a href="{{ route('gallery.show', $gallery) }}">{{ $gallery->title }}</a>
                            </h3>
                            @if($gallery->description)
                            <p class="gallery-description">{{ Str::limit($gallery->description, 100) }}</p>
                            @endif
                            <div class="gallery-meta">
                                <span class="meta-item">
                                    <i class="fas fa-eye me-1"></i>
                                    {{ $gallery->views }} kali dilihat
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $gallery->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($galleries->hasPages())
            <div class="pagination-container fade-in mt-5">
                <nav class="pagination-nav">
                    {{ $galleries->appends(request()->query())->onEachSide(2)->links('pagination::bootstrap-4') }}
                </nav>
            </div>
            @endif

        @else
            <!-- Empty State -->
            <div class="empty-state fade-in">
                <div class="empty-illustration">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="empty-title">Tidak Ada Foto Ditemukan</h3>
                <p class="empty-description">
                    @if(request()->has('search') || request()->has('category'))
                        Tidak ada foto yang sesuai dengan kriteria pencarian Anda. 
                        Coba ubah kata kunci atau filter yang digunakan.
                    @else
                        Belum ada foto yang tersedia saat ini. 
                        Silakan kembali lagi nanti untuk melihat update terbaru.
                    @endif
                </p>
                <div class="empty-actions">
                    @if(request()->has('search') || request()->has('category'))
                        <a href="{{ route('gallery') }}" class="btn btn-primary">
                            <i class="fas fa-refresh me-2"></i>
                            Lihat Semua Foto
                        </a>
                    @endif
                    <a href="{{ route('home') }}" class="btn btn-outline-primary">
                        <i class="fas fa-home me-2"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Featured Photos Section -->
@if($featuredPhotos->count() > 0 && !request()->has('search') && !request()->has('category'))
<section class="featured-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5 fade-in">
                <h2 class="section-title">Foto Unggulan</h2>
                <p class="section-subtitle">Koleksi foto pilihan yang menampilkan momen-momen terbaik sekolah</p>
            </div>
        </div>
        <div class="featured-carousel">
            <div class="row g-4">
                @foreach($featuredPhotos->take(4) as $index => $photo)
                <div class="col-lg-3 col-md-6 fade-in" style="animation-delay: {{ 0.1 * $index }}s;">
                    <div class="featured-card">
                        <div class="featured-image">
                            <img src="{{ Storage::url($photo->image_path) }}" 
                                 alt="{{ $photo->title }}" 
                                 class="img-fluid">
                            <div class="featured-overlay">
                                <a href="{{ route('gallery.show', $photo) }}" class="featured-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        <div class="featured-content">
                            <h6 class="featured-title">{{ Str::limit($photo->title, 40) }}</h6>
                            <div class="featured-stats">
                                <span><i class="fas fa-eye me-1"></i>{{ $photo->views }}</span>
                                <span><i class="fas fa-star me-1"></i>Unggulan</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endsection

@section('styles')
<style>
/* Page Hero */
.page-hero {
    padding: 120px 0 80px;
    background: linear-gradient(135deg, rgba(113, 90, 90, 0.03) 0%, rgba(139, 112, 112, 0.05) 100%);
    position: relative;
}

.breadcrumb-nav {
    font-size: 0.875rem;
    color: var(--neutral-500);
}

.breadcrumb-nav a {
    color: var(--primary-color);
    text-decoration: none;
}

.breadcrumb-nav .separator {
    margin: 0 0.5rem;
    color: var(--neutral-400);
}

.breadcrumb-nav .current {
    color: var(--neutral-600);
    font-weight: 500;
}

.page-title {
    font-size: 3rem;
    font-weight: 700;
    color: var(--neutral-900);
    font-family: 'Poppins', sans-serif;
    line-height: 1.2;
}

.page-subtitle {
    font-size: 1.25rem;
    color: var(--neutral-600);
    line-height: 1.6;
}

.page-stats {
    display: flex;
    gap: 2rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    font-family: 'Poppins', sans-serif;
}

.stat-label {
    font-size: 0.875rem;
    color: var(--neutral-500);
    font-weight: 500;
}

.hero-illustration {
    position: relative;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.illustration-bg {
    position: absolute;
    width: 200px;
    height: 200px;
    background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
    border-radius: 50%;
    opacity: 0.1;
    animation: pulse 4s ease-in-out infinite;
}

.illustration-content {
    font-size: 6rem;
    color: var(--primary-color);
    opacity: 0.3;
    z-index: 1;
}

/* Filter Section */
.filter-section {
    padding: 2rem 0;
    background: white;
    border-bottom: 1px solid var(--neutral-200);
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(10px);
}

.filter-container {
    background: var(--neutral-50);
    padding: 2rem;
    border-radius: 16px;
    border: 1px solid var(--neutral-200);
}

.filter-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--neutral-700);
    margin-bottom: 0.5rem;
    display: block;
}

.search-input-container {
    position: relative;
}

.search-input {
    padding-right: 3rem;
    border-radius: 12px;
    border: 1px solid var(--neutral-300);
    transition: all 0.3s ease;
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(113, 90, 90, 0.1);
}

.search-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--neutral-400);
}

.filter-select {
    border-radius: 12px;
    border: 1px solid var(--neutral-300);
    transition: all 0.3s ease;
}

.filter-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(113, 90, 90, 0.1);
}

/* Gallery Content */
.gallery-content {
    padding: 3rem 0;
}

.results-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--neutral-200);
}

.results-text {
    color: var(--neutral-600);
    font-size: 0.875rem;
}

.view-toggle {
    display: flex;
    gap: 0.5rem;
}

.view-btn {
    width: 40px;
    height: 40px;
    border: 1px solid var(--neutral-300);
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--neutral-500);
}

.view-btn.active,
.view-btn:hover {
    border-color: var(--primary-color);
    background: var(--primary-color);
    color: white;
}

/* Gallery Grid */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.gallery-item {
    animation: fadeInUp 0.6s ease-out both;
}

.gallery-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.gallery-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}

.gallery-image-container {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-card:hover .gallery-image {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, transparent 50%, rgba(0,0,0,0.7) 100%);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.overlay-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.category-badge {
    background: var(--primary-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
}

.featured-badge {
    background: var(--warning-color);
    color: white;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
}

.overlay-bottom {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
}

.gallery-stats {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.gallery-stats span {
    color: white;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.gallery-actions {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.9);
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--neutral-700);
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.action-btn:hover {
    background: white;
    color: var(--primary-color);
    transform: scale(1.1);
}

.gallery-info {
    padding: 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.gallery-title {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.gallery-title a {
    color: var(--neutral-900);
    text-decoration: none;
    transition: color 0.3s ease;
}

.gallery-title a:hover {
    color: var(--primary-color);
}

.gallery-description {
    color: var(--neutral-600);
    font-size: 0.875rem;
    line-height: 1.6;
    margin-bottom: 1rem;
    flex-grow: 1;
}

.gallery-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: var(--neutral-500);
    margin-top: auto;
}

.meta-item {
    display: flex;
    align-items: center;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 5rem 2rem;
}

.empty-illustration {
    font-size: 6rem;
    color: var(--neutral-300);
    margin-bottom: 2rem;
}

.empty-title {
    font-size: 2rem;
    font-weight: 600;
    color: var(--neutral-700);
    margin-bottom: 1rem;
}

.empty-description {
    font-size: 1.1rem;
    color: var(--neutral-500);
    line-height: 1.6;
    margin-bottom: 2rem;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.empty-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

/* Featured Section */
.featured-section {
    padding: 5rem 0;
}

.featured-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.featured-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.featured-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.featured-card:hover .featured-image img {
    transform: scale(1.05);
}

.featured-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.featured-card:hover .featured-overlay {
    opacity: 1;
}

.featured-link {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    text-decoration: none;
    font-size: 1.25rem;
    transition: all 0.3s ease;
}

.featured-link:hover {
    transform: scale(1.1);
    color: var(--primary-color);
}

.featured-content {
    padding: 1.5rem;
}

.featured-title {
    font-weight: 600;
    color: var(--neutral-900);
    margin-bottom: 0.5rem;
}

.featured-stats {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: var(--neutral-500);
}

/* Pagination */
.pagination-container {
    text-align: center;
}

.pagination-nav .pagination {
    justify-content: center;
}

.pagination .page-link {
    color: var(--primary-color);
    border-color: var(--neutral-300);
    border-radius: 8px;
    margin: 0 2px;
    padding: 0.75rem 1rem;
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.pagination .page-link:hover {
    color: var(--secondary-color);
    background-color: rgba(113, 90, 90, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .page-title {
        font-size: 2.5rem;
    }
    
    .page-stats {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .filter-container {
        padding: 1.5rem;
    }
    
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }
    
    .results-info {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .empty-actions {
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 576px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form when filters change
    const filterForm = document.getElementById('filterForm');
    const filterSelects = filterForm.querySelectorAll('select');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            filterForm.submit();
        });
    });

    // View toggle functionality
    const viewButtons = document.querySelectorAll('.view-btn');
    const galleryGrid = document.getElementById('galleryGrid');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const view = this.dataset.view;
            
            // Update active state
            viewButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Update grid layout
            if (view === 'list') {
                galleryGrid.classList.add('gallery-list');
            } else {
                galleryGrid.classList.remove('gallery-list');
            }
        });
    });

    // Lazy loading for images
    const images = document.querySelectorAll('img[loading="lazy"]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.src;
                img.classList.add('fade-in');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Smooth scroll for pagination
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function() {
            setTimeout(() => {
                document.querySelector('.gallery-content').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);
        });
    });
});

// Share function
function shareImage(title, url) {
    if (navigator.share) {
        navigator.share({
            title: title,
            url: url
        }).catch(console.error);
    } else {
        // Fallback to clipboard
        navigator.clipboard.writeText(url).then(() => {
            // Show toast or notification
            const toast = document.createElement('div');
            toast.textContent = 'Link berhasil disalin!';
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: var(--success-color);
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                z-index: 9999;
                animation: slideInRight 0.3s ease-out;
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        });
    }
}
</script>
@endsection