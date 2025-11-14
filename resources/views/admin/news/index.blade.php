@extends('admin.layout')

@section('title', 'Berita - Admin Panel')

@section('page-title', 'Berita')

@section('breadcrumb')
<span class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></span>
<span class="breadcrumb-item active">Berita</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--gray-900); font-weight: 600;">Manajemen Berita</h2>
        <p class="text-muted mb-0">Kelola artikel berita sekolah</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tulis Berita
        </a>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-filter me-1"></i>
                Filter
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="?status=all">Semua Status</a></li>
                <li><a class="dropdown-item" href="?status=published">Dipublikasikan</a></li>
                <li><a class="dropdown-item" href="?status=draft">Draft</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="?category=all">Semua Kategori</a></li>
                <li><a class="dropdown-item" href="?category=umum">Umum</a></li>
                <li><a class="dropdown-item" href="?category=prestasi">Prestasi</a></li>
                <li><a class="dropdown-item" href="?category=kegiatan">Kegiatan</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-number">{{ $news->total() }}</div>
            <div class="stat-label">Total Berita</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success-color);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-number">{{ $news->where('is_published', true)->count() }}</div>
            <div class="stat-label">Dipublikasikan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--warning-color);">
                <i class="fas fa-edit"></i>
            </div>
            <div class="stat-number">{{ $news->where('is_published', false)->count() }}</div>
            <div class="stat-label">Draft</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(6, 182, 212, 0.1); color: var(--info-color);">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-number">{{ number_format($news->sum('views')) }}</div>
            <div class="stat-label">Total Dilihat</div>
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
                    <label class="form-label">Cari Berita</label>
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
                        <option value="umum" {{ request('category') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="prestasi" {{ request('category') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="kegiatan" {{ request('category') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="pengumuman" {{ request('category') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-control" name="status">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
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

<!-- News Table -->
@if($news->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Dilihat</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($news as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->image_path)
                                        <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" 
                                             class="img-thumbnail me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="fas fa-newspaper text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-1 news-title">{{ Str::limit($item->title, 50) }}</h6>
                                        <small class="text-muted">{{ Str::limit($item->excerpt ?? Str::limit(strip_tags($item->content), 100), 60) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ ucfirst($item->category) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->is_published ? 'success' : 'warning' }}">
                                    {{ $item->is_published ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">
                                    <i class="fas fa-eye me-1"></i>{{ number_format($item->views) }} kali dilihat
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $item->created_at->format('d M Y') }}<br>
                                    {{ $item->created_at->format('H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.news.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($news->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $news->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
@else
    <!-- Empty State -->
    <div class="card">
        <div class="card-body text-center py-5">
            <div class="mb-4" style="font-size: 4rem; color: var(--gray-300);">
                <i class="fas fa-newspaper"></i>
            </div>
            <h4 class="text-muted mb-3">Belum Ada Berita</h4>
            <p class="text-muted mb-4">
                @if(request()->has('search') || request()->has('category') || request()->has('status'))
                    Tidak ada berita yang sesuai dengan filter yang dipilih.
                @else
                    Mulai dengan menulis berita pertama untuk sekolah.
                @endif
            </p>
            <div class="d-flex justify-content-center gap-2">
                @if(request()->has('search') || request()->has('category') || request()->has('status'))
                    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-times me-1"></i>
                        Reset Filter
                    </a>
                @endif
                <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tulis Berita Pertama
                </a>
            </div>
        </div>
    </div>
@endif
@endsection

@section('styles')
<style>
/* News table styles with proper contrast */
.table th {
    border-top: none;
    font-weight: 600;
    color: var(--gray-700) !important;
    background-color: var(--gray-50) !important;
    border-bottom: 1px solid var(--gray-200) !important;
}

.table td {
    vertical-align: middle;
    color: var(--gray-900) !important;
    border-bottom: 1px solid var(--gray-100) !important;
}

.table tbody tr:hover {
    background-color: var(--gray-50) !important;
}

/* Button group styles */
.btn-group .btn {
    border-radius: 0;
}

.btn-group .btn:first-child {
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
}

.btn-group .btn:last-child {
    border-top-right-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
}

/* Image thumbnail styles */
.img-thumbnail {
    border: 1px solid var(--gray-300) !important;
}

/* Badge styles with proper contrast */
.badge {
    font-weight: 500;
    text-shadow: none;
}

.badge.bg-primary {
    background-color: var(--primary-color) !important;
    color: white !important;
}

.badge.bg-success {
    background-color: var(--success-color) !important;
    color: white !important;
}

.badge.bg-warning {
    background-color: var(--warning-color) !important;
    color: white !important;
}

/* Text color fixes */
.text-muted {
    color: var(--gray-500) !important;
}

/* News title styles */
.news-title {
    color: var(--gray-900) !important;
    font-weight: 600;
}

/* Card title styles */
.card-title {
    color: var(--gray-900) !important;
    font-weight: 600;
}

/* Page title styles */
.page-title {
    color: var(--gray-900) !important;
    font-weight: 600;
}

/* Breadcrumb styles */
.breadcrumb-item {
    color: var(--gray-500) !important;
}

.breadcrumb-item.active {
    color: var(--primary-color) !important;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: var(--gray-400) !important;
}

/* Pagination styles */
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
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            row.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 50);
    });

    // Auto-submit form when filter changes
    document.querySelectorAll('select[name="category"], select[name="status"]').forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Confirm delete with sweet animation
    document.querySelectorAll('form[method="POST"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button && button.classList.contains('btn-outline-danger')) {
                e.preventDefault();
                
                if (confirm('Yakin ingin menghapus berita ini? Tindakan ini tidak dapat dibatalkan.')) {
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















