@extends('admin.layout')

@section('title', 'Galeri Foto - Admin Panel')

@section('page-title', 'Galeri Foto')

@section('breadcrumb')
<span class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></span>
<span class="breadcrumb-item active">Galeri Foto</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--gray-900); font-weight: 600;">Manajemen Galeri</h2>
        <p class="text-muted mb-0">Kelola koleksi foto galeri sekolah</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Foto
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-filter me-1"></i>
                Filter
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="?category=all">Semua Kategori</a></li>
                <li><a class="dropdown-item" href="?category=kegiatan">Kegiatan</a></li>
                <li><a class="dropdown-item" href="?category=prestasi">Prestasi</a></li>
                <li><a class="dropdown-item" href="?category=fasilitas">Fasilitas</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="?featured=1">Foto Unggulan</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-number">{{ $galleries->total() }}</div>
            <div class="stat-label">Total Foto</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--warning-color);">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-number">{{ $galleries->where('is_featured', true)->count() }}</div>
            <div class="stat-label">Foto Unggulan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(6, 182, 212, 0.1); color: var(--info-color);">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-number">{{ number_format($galleries->sum('views')) }}</div>
            <div class="stat-label">Total Dilihat</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success-color);">
                <i class="fas fa-calendar"></i>
            </div>
            <div class="stat-number">{{ $galleries->where('created_at', '>=', now()->startOfMonth())->count() }}</div>
            <div class="stat-label">Bulan Ini</div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle me-2"></i>
        {{ session('error') }}
    </div>
@endif

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Cari Foto</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan judul...">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select class="form-control" name="category">
                        <option value="">Semua Kategori</option>
                        <option value="kegiatan" {{ request('category') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="prestasi" {{ request('category') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="fasilitas" {{ request('category') == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                        <option value="ekstrakurikuler" {{ request('category') == 'ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Urutkan</label>
                    <select class="form-control" name="sort">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="most_viewed" {{ request('sort') == 'most_viewed' ? 'selected' : '' }}>Paling Dilihat</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Judul A-Z</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i>
                            Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Gallery Grid -->
@if($galleries->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                @foreach($galleries as $gallery)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="gallery-item position-relative">
                        <div class="gallery-image-container position-relative overflow-hidden rounded">
                            <img src="{{ Storage::url($gallery->image_path) }}" 
                                 alt="{{ $gallery->title }}" 
                                 class="gallery-image img-fluid w-100"
                                 style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                            
                            <!-- Overlay -->
                            <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                                 style="background: rgba(0,0,0,0.7); opacity: 0; transition: opacity 0.3s ease;">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.gallery.show', $gallery) }}" 
                                       class="btn btn-sm btn-light" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.gallery.edit', $gallery) }}" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.gallery.destroy', $gallery) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Badges -->
                            <div class="position-absolute top-0 end-0 m-2">
                                @if($gallery->is_featured)
                                    <span class="badge bg-warning">
                                        <i class="fas fa-star"></i>
                                    </span>
                                @endif
                                <span class="badge bg-primary ms-1">
                                    {{ ucfirst($gallery->category) }}
                                </span>
                            </div>

                            <!-- Views -->
                            <div class="position-absolute bottom-0 start-0 m-2">
                                <span class="badge bg-dark bg-opacity-75">
                                    <i class="fas fa-eye me-1"></i>
                                    {{ $gallery->views }} kali dilihat
                                </span>
                            </div>
                        </div>

                        <!-- Gallery Info -->
                        <div class="gallery-info mt-3">
                            <div class="gallery-subtitle">{{ Str::limit($gallery->title, 20) }}</div>
                            <h6 class="gallery-main-title mb-1">{{ Str::limit($gallery->title, 30) }}</h6>
                            <p class="gallery-description small mb-2">{{ Str::limit($gallery->description, 60) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="gallery-date">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $gallery->created_at->format('d M Y') }}
                                </small>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.gallery.show', $gallery) }}">
                                                <i class="fas fa-eye me-2"></i>Lihat Detail
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.gallery.edit', $gallery) }}">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger"
                                                        onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($galleries->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $galleries->appends(request()->query())->links() }}
        </div>
    @endif
@else
    <!-- Empty State -->
    <div class="card">
        <div class="card-body text-center py-5">
            <div class="mb-4" style="font-size: 4rem; color: var(--gray-300);">
                <i class="fas fa-images"></i>
            </div>
            <h4 class="text-muted mb-3">Belum Ada Foto</h4>
            <p class="text-muted mb-4">
                @if(request()->has('search') || request()->has('category'))
                    Tidak ada foto yang sesuai dengan filter yang dipilih.
                @else
                    Mulai dengan menambahkan foto pertama ke galeri sekolah.
                @endif
            </p>
            <div class="d-flex justify-content-center gap-2">
                @if(request()->has('search') || request()->has('category'))
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-times me-1"></i>
                        Reset Filter
                    </a>
                @endif
                <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Foto Pertama
                </a>
            </div>
        </div>
    </div>
@endif
@endsection

@section('styles')
<style>
.gallery-item:hover .gallery-image {
    transform: scale(1.05);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-image-container {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: box-shadow 0.3s ease;
}

.gallery-item:hover .gallery-image-container {
    box-shadow: var(--shadow-md);
}

.pagination .page-link {
    color: var(--primary-color);
    border-color: var(--gray-300);
    border-radius: var(--border-radius);
    margin: 0 2px;
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.pagination .page-link:hover {
    color: var(--secondary-color);
    background-color: rgba(113, 90, 90, 0.1);
}

/* Gallery info styles for better contrast */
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

.gallery-description {
    color: var(--gray-600) !important;
    font-size: 0.875rem;
    line-height: 1.4;
}

.gallery-date {
    color: var(--gray-600) !important;
    font-size: 0.75rem;
    font-weight: 500;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to gallery items
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Auto-submit form when filter changes
    document.querySelectorAll('select[name="category"], select[name="sort"]').forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Confirm delete with sweet animation
    document.querySelectorAll('form[method="POST"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button && button.classList.contains('btn-danger')) {
                e.preventDefault();
                
                if (confirm('Yakin ingin menghapus foto ini? Tindakan ini tidak dapat dibatalkan.')) {
                    button.innerHTML = '<span class="spinner me-1"></span>Menghapus...';
                    button.disabled = true;
                    this.submit();
                }
            }
        });
    });
});
</script>
@endsection