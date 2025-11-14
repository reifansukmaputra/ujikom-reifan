@extends('admin.layout')

@section('title', 'Detail Berita - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Berita</a></li>
                        <li class="breadcrumb-item active">Detail Berita</li>
                    </ol>
                </div>
                <h4 class="page-title">Detail Berita</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="mb-3">{{ $news->title }}</h2>
                            
                            <div class="mb-3">
                                <span class="badge bg-{{ $news->is_published ? 'success' : 'warning' }} me-2">
                                    {{ $news->is_published ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                                <span class="badge bg-primary me-2">{{ $news->category }}</span>
                                <small class="text-muted">
                                    <i class="fas fa-eye me-1"></i>{{ $news->views }} dilihat
                                </small>
                            </div>

                            @if($news->image_url)
                                <div class="mb-4">
                                    <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="img-fluid rounded">
                                </div>
                            @endif

                            <div class="news-content">
                                {!! $news->content !!}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Informasi Berita</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Judul:</strong></td>
                                            <td>{{ $news->title }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Slug:</strong></td>
                                            <td><code>{{ $news->slug }}</code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kategori:</strong></td>
                                            <td>{{ $news->category }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $news->is_published ? 'success' : 'warning' }}">
                                                    {{ $news->is_published ? 'Dipublikasikan' : 'Draft' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dilihat:</strong></td>
                                            <td>{{ number_format($news->views) }} kali</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dibuat:</strong></td>
                                            <td>{{ $news->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Diupdate:</strong></td>
                                            <td>{{ $news->updated_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Aksi</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.news.edit', $news) }}" class="btn btn-primary">
                                            <i class="fas fa-edit me-1"></i>Edit Berita
                                        </a>
                                        
                                        <a href="{{ route('news.show', $news) }}" class="btn btn-info" target="_blank">
                                            <i class="fas fa-external-link-alt me-1"></i>Lihat di Website
                                        </a>
                                        
                                        <form action="{{ route('admin.news.destroy', $news) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger w-100">
                                                <i class="fas fa-trash me-1"></i>Hapus Berita
                                            </button>
                                        </form>
                                        
                                        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar
                                        </a>
                                    </div>
                                </div>
                            </div>

                            @if($news->is_published)
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Share</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('news.show', $news)) }}" 
                                               target="_blank" class="btn btn-primary btn-sm">
                                                <i class="fab fa-facebook me-1"></i>Facebook
                                            </a>
                                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('news.show', $news)) }}&text={{ urlencode($news->title) }}" 
                                               target="_blank" class="btn btn-info btn-sm">
                                                <i class="fab fa-twitter me-1"></i>Twitter
                                            </a>
                                            <a href="https://wa.me/?text={{ urlencode($news->title . ' - ' . route('news.show', $news)) }}" 
                                               target="_blank" class="btn btn-success btn-sm">
                                                <i class="fab fa-whatsapp me-1"></i>WhatsApp
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.news-content {
    line-height: 1.8;
}

.news-content h1, .news-content h2, .news-content h3, .news-content h4, .news-content h5, .news-content h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.news-content p {
    margin-bottom: 1rem;
}

.news-content ul, .news-content ol {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.news-content blockquote {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
    margin: 1rem 0;
    font-style: italic;
    color: #6c757d;
}

.news-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.375rem;
    margin: 1rem 0;
}

.news-content table {
    width: 100%;
    margin-bottom: 1rem;
    border-collapse: collapse;
}

.news-content table th,
.news-content table td {
    padding: 0.5rem;
    border: 1px solid #dee2e6;
}

.news-content table th {
    background-color: #f8f9fa;
    font-weight: 600;
}
</style>
@endpush


















