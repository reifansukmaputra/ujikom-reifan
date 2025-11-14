@extends('public.layout')

@section('title', 'Berita - Galeri Sekolah')
@section('description', 'Baca berita dan informasi terkini dari sekolah kami.')

@section('content')
<!-- Page Header -->
<section class="page-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in">
                <nav class="breadcrumb-nav mb-3">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span class="separator">/</span>
                    <span class="current">Berita</span>
                </nav>
                <h1 class="page-title mb-4">Berita Sekolah</h1>
                <p class="page-subtitle mb-4">
                    Informasi dan berita terkini dari sekolah kami. 
                    Dapatkan update terbaru tentang kegiatan, prestasi, dan pengumuman penting.
                </p>
                <div class="page-stats">
                    <div class="stat-item">
                        <span class="stat-number">{{ $news->total() }}</span>
                        <span class="stat-label">Total Berita</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $categories->count() }}</span>
                        <span class="stat-label">Kategori</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-in" style="animation-delay: 0.3s;">
                <div class="hero-illustration">
                    <div class="illustration-bg"></div>
                    <div class="illustration-content">
                        <i class="fas fa-newspaper"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="filter-container fade-in">
            <form method="GET" class="filter-form" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-6 col-md-8">
                        <label class="filter-label">Cari Berita</label>
                        <div class="search-input-container">
                            <input type="text" name="search" class="form-control search-input" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan judul atau konten...">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <label class="filter-label">Kategori</label>
                        <select name="category" class="form-control filter-select" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ ucfirst($category) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-12">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>
                            Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        @if(request('search') || request('category'))
        <div class="filter-results fade-in mt-3">
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <span>
                    @if(request('search'))
                        Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
                    @endif
                    @if(request('category'))
                        Kategori: <strong>{{ ucfirst(request('category')) }}</strong>
                    @endif
                </span>
                <a href="{{ route('news') }}" class="btn btn-sm btn-outline-primary">Hapus Filter</a>
            </div>
        </div>
        @endif
    </div>
</section>

<!-- News Grid -->
<section class="py-5">
    <div class="container">
        @if($news->count() > 0)
        <div class="row">
            @foreach($news as $article)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card card-hover h-100">
                    @if($article->image_url)
                    <img src="{{ $article->image_url }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ $article->excerpt }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="category-badge">{{ $article->category }}</span>
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>{{ $article->views }} kali dilihat
                            </small>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>{{ $article->created_at->format('d M Y') }}
                            </small>
                            <a href="{{ route('news.show', $article) }}" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $news->appends(request()->query())->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-newspaper" style="font-size: 4rem; color: #ccc;"></i>
            <h3 class="mt-3">Belum Ada Berita</h3>
            <p class="text-muted">Berita akan segera tersedia.</p>
        </div>
        @endif
    </div>
</section>
@endsection
