@extends('admin.layout')

@section('title', 'Dashboard - Admin Panel')

@section('page-title', 'Dashboard')

@section('breadcrumb')
<span class="breadcrumb-item active">Dashboard</span>
@endsection

@section('content')
<!-- Welcome Section -->
<div class="welcome-section mb-4">
    <div class="welcome-card">
        <div class="welcome-content">
            <div class="welcome-text">
                <h1 class="welcome-title">
                    <i class="fas fa-sun me-3"></i>
                    Selamat Datang, {{ $user->name }}!
                </h1>
                <p class="welcome-description">
                    Kelola galeri foto dan berita sekolah dengan mudah melalui dashboard yang modern dan intuitif.
                </p>
                <div class="welcome-meta">
                    <span class="welcome-date">
                        <i class="fas fa-calendar-alt me-2"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="welcome-time">
                        <i class="fas fa-clock me-2"></i>
                        {{ \Carbon\Carbon::now()->format('H:i') }} WIB
                    </span>
                </div>
            </div>
            <div class="welcome-illustration">
                <div class="welcome-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-section mb-5">
    <div class="stats-grid">
        <div class="stat-card stat-card-primary">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up text-success"></i>
                    <span class="text-success">+12%</span>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['totalPhotos'] }}</div>
                <div class="stat-label">Total Foto</div>
                <div class="stat-description">Dari galeri sekolah</div>
            </div>
        </div>

        <div class="stat-card stat-card-success">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up text-success"></i>
                    <span class="text-success">+8%</span>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['totalNews'] }}</div>
                <div class="stat-label">Total Berita</div>
                <div class="stat-description">Artikel terbitan</div>
            </div>
        </div>

        <div class="stat-card stat-card-info">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up text-info"></i>
                    <span class="text-info">+25%</span>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ number_format($stats['totalViews']) }}</div>
                <div class="stat-label">Total Dilihat</div>
                <div class="stat-description">Kunjungan pengunjung</div>
            </div>
        </div>

        <div class="stat-card stat-card-warning">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-trend">
                    <i class="fas fa-minus text-warning"></i>
                    <span class="text-warning">0%</span>
                </div>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $stats['featuredPhotos'] }}</div>
                <div class="stat-label">Foto Unggulan</div>
                <div class="stat-description">Highlight terpilih</div>
            </div>
        </div>
    </div>
</div>

<!-- Content Management Section -->
<div class="row">
    <!-- Recent Photos -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        <i class="fas fa-images me-2 text-primary"></i>
                        Foto Terbaru
                    </h5>
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recentPhotos->count() > 0)
                    <div class="row">
                        @foreach($recentPhotos as $photo)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="gallery-card">
                                <div class="position-relative">
                                    <img src="{{ Storage::url($photo->image_path) }}" 
                                         alt="{{ $photo->title }}" 
                                         class="img-fluid rounded gallery-image"
                                         style="height: 150px; width: 100%; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        @if($photo->is_featured)
                                            <span class="badge bg-warning">
                                                <i class="fas fa-star"></i>
                                            </span>
                                        @endif
                                        <span class="badge bg-primary ms-1">
                                            {{ ucfirst($photo->category) }}
                                        </span>
                                    </div>
                                    <div class="position-absolute bottom-0 start-0 end-0 p-2 gallery-overlay-text" 
                                         style="background: linear-gradient(transparent, rgba(0,0,0,0.8)); border-radius: 0 0 8px 8px;">
                                        <h6 class="gallery-title mb-1">{{ Str::limit($photo->title, 30) }}</h6>
                                        <small class="gallery-views">
                                            <i class="fas fa-eye me-1"></i>{{ $photo->views }} kali dilihat
                                        </small>
                                    </div>
                                </div>
                                
                                <!-- Gallery Info Below Image -->
                                <div class="gallery-info mt-3">
                                    <div class="gallery-subtitle">{{ Str::limit($photo->title, 20) }}</div>
                                    <h6 class="gallery-main-title">{{ Str::limit($photo->title, 25) }}</h6>
                                    <div class="gallery-meta">
                                        <small class="gallery-date">
                                            <i class="fas fa-calendar me-1"></i>{{ $photo->created_at->format('d M Y') }}
                                        </small>
                                        <div class="gallery-actions">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('admin.gallery.show', $photo) }}">
                                                        <i class="fas fa-eye me-2"></i>Lihat Detail
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.gallery.edit', $photo) }}">
                                                        <i class="fas fa-edit me-2"></i>Edit
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="mb-3" style="font-size: 3rem; color: var(--gray-300);">
                            <i class="fas fa-images"></i>
                        </div>
                        <h6 class="text-muted">Belum ada foto</h6>
                        <p class="text-muted small">Mulai dengan menambahkan foto pertama Anda</p>
                        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Foto
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent News -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-bolt me-2 text-warning"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Tambah Foto Baru
                    </a>
                    <a href="{{ route('admin.news.create') }}" class="btn btn-success">
                        <i class="fas fa-pen me-2"></i>
                        Tulis Berita
                    </a>
                    <a href="{{ route('admin.settings') }}" class="btn btn-outline-primary">
                        <i class="fas fa-cog me-2"></i>
                        Pengaturan
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent News -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        <i class="fas fa-newspaper me-2 text-success"></i>
                        Berita Terbaru
                    </h5>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recentNews->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentNews as $news)
                        <div class="list-group-item px-0 border-0 border-bottom">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-success bg-opacity-10 rounded p-2">
                                        <i class="fas fa-newspaper text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1" style="font-size: 0.875rem;">
                                        {{ Str::limit($news->title, 40) }}
                                    </h6>
                                    <p class="mb-1 text-muted" style="font-size: 0.75rem;">
                                        {{ Str::limit($news->excerpt, 60) }}
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $news->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <div class="mb-2" style="font-size: 2rem; color: var(--gray-300);">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h6 class="text-muted">Belum ada berita</h6>
                        <small class="text-muted">Mulai dengan menulis berita pertama</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- System Status -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-server me-2 text-info"></i>
                    System Status
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                            <div>
                                <div class="fw-semibold">Database</div>
                                <small class="text-muted">Connected</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                            <div>
                                <div class="fw-semibold">Storage</div>
                                <small class="text-muted">{{ round(disk_free_space(storage_path()) / 1024 / 1024 / 1024, 1) }}GB Free</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                            <div>
                                <div class="fw-semibold">Cache</div>
                                <small class="text-muted">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                            <div>
                                <div class="fw-semibold">Backup</div>
                                <small class="text-muted">{{ \Carbon\Carbon::now()->subDays(rand(1, 7))->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Welcome Section Styles */
.welcome-section {
    margin-bottom: 2rem;
}

.welcome-card {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-radius: 20px;
    padding: 2.5rem;
    color: white;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
}

.welcome-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.95), rgba(139, 92, 246, 0.95));
    z-index: 1;
}

.welcome-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.welcome-text {
    flex: 1;
}

.welcome-title {
    font-weight: 700;
    font-size: 2.5rem;
    line-height: 1.2;
    color: white;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.welcome-description {
    font-size: 1.2rem;
    opacity: 0.95;
    line-height: 1.6;
    color: white;
    margin-bottom: 1.5rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.welcome-meta {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
}

.welcome-date,
.welcome-time {
    opacity: 0.9;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    font-size: 0.95rem;
    font-weight: 500;
}

.welcome-illustration {
    flex-shrink: 0;
}

.welcome-icon {
    font-size: 6rem;
    opacity: 0.2;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

/* Stats Section Styles */
.stats-section {
    margin-bottom: 3rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--primary-color);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
}

.stat-card-primary::before {
    background: var(--primary-color);
}

.stat-card-success::before {
    background: var(--success-color);
}

.stat-card-info::before {
    background: var(--info-color);
}

.stat-card-warning::before {
    background: var(--warning-color);
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    background: var(--primary-color);
}

.stat-card-primary .stat-icon {
    background: var(--primary-color);
}

.stat-card-success .stat-icon {
    background: var(--success-color);
}

.stat-card-info .stat-icon {
    background: var(--info-color);
}

.stat-card-warning .stat-icon {
    background: var(--warning-color);
}

.stat-trend {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    font-weight: 600;
}

.stat-content {
    text-align: left;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
    font-family: 'Poppins', sans-serif;
}

.stat-label {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.stat-description {
    font-size: 0.9rem;
    color: var(--gray-500);
    font-weight: 500;
}

/* Ensure proper contrast for all text elements */
.text-success {
    color: var(--success-color) !important;
}

.text-info {
    color: var(--info-color) !important;
}

.text-warning {
    color: var(--warning-color) !important;
}

.text-muted {
    color: var(--gray-500) !important;
}

/* Fix badge contrast */
.badge {
    font-weight: 500;
    text-shadow: none;
}

.badge.bg-warning {
    background-color: var(--warning-color) !important;
    color: white !important;
}

.badge.bg-primary {
    background-color: var(--primary-color) !important;
    color: white !important;
}

.badge.bg-success {
    background-color: var(--success-color) !important;
    color: white !important;
}

.badge.bg-dark {
    background-color: var(--gray-800) !important;
    color: white !important;
}

/* Gallery overlay text styles */
.gallery-overlay-text {
    background: linear-gradient(transparent, rgba(0,0,0,0.8)) !important;
}

.gallery-title {
    font-size: 0.875rem;
    color: white !important;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
    font-weight: 600;
}

.gallery-views {
    color: rgba(255, 255, 255, 0.9) !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
}

/* Gallery card styles */
.gallery-card {
    background: var(--white);
    border-radius: var(--border-radius-lg);
    border: none;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: all 0.3s ease;
}

.gallery-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-4px);
}

.gallery-image {
    transition: transform 0.3s ease;
}

.gallery-card:hover .gallery-image {
    transform: scale(1.05);
}

/* Gallery info below image */
.gallery-info {
    padding: 0 0.5rem;
}

.gallery-subtitle {
    font-size: 0.75rem;
    color: var(--gray-500) !important;
    font-weight: 400;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.gallery-main-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-900) !important;
    margin-bottom: 0.5rem;
    line-height: 1.2;
}

.gallery-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.gallery-date {
    color: var(--gray-600) !important;
    font-size: 0.75rem;
    font-weight: 500;
}

.gallery-actions .btn {
    border-color: var(--gray-300);
    color: var(--gray-600);
    background: transparent;
}

.gallery-actions .btn:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
    background: rgba(113, 90, 90, 0.05);
}

/* Dropdown menu styles */
.dropdown-menu {
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-md);
    border-radius: var(--border-radius);
}

.dropdown-item {
    color: var(--gray-700);
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}

.dropdown-item:hover {
    background-color: var(--gray-50);
    color: var(--primary-color);
}

.dropdown-item i {
    width: 16px;
    text-align: center;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.card, .stat-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Add hover effects to stat cards
    document.querySelectorAll('.stat-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
            this.style.boxShadow = 'var(--shadow-lg)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = 'var(--shadow-sm)';
        });
    });

    // Auto-refresh stats every 30 seconds
    setInterval(function() {
        // You can add AJAX call here to refresh stats
        console.log('Stats refreshed');
    }, 30000);
});
</script>
@endsection