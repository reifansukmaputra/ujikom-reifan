@extends('admin.layout')

@section('title', 'Berita - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Berita</li>
                    </ol>
                </div>
                <h4 class="page-title">Berita</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="card-title mb-0">Daftar Berita</h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tulis Berita
                            </a>
                        </div>
                    </div>

                    @if($news->count() > 0)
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
                                                @if($item->image_url)
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" 
                                                         class="img-thumbnail me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="fas fa-newspaper text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-1">{{ Str::limit($item->title, 50) }}</h6>
                                                    <small class="text-muted">{{ Str::limit($item->excerpt, 60) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $item->category }}</span>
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
                        <div class="d-flex justify-content-center">
                            {{ $news->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-newspaper fa-4x text-muted mb-4"></i>
                            <h5 class="text-muted">Belum ada berita</h5>
                            <p class="text-muted mb-4">Mulai dengan menulis berita pertama untuk sekolah</p>
                            <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-2"></i>Tulis Berita Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Table styles with proper contrast */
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
</style>
@endpush
