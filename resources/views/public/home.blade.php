@extends('public.layout')

@section('title', 'Beranda - Galeri Sekolah')
@section('description', 'Selamat datang di galeri sekolah kami. Lihat foto-foto terbaru dan berita terkini dari sekolah.')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="hero-title mb-4">
                    Galeri Sekolah Digital
                </h1>
                <p class="hero-subtitle mb-4">
                    Dokumentasi visual perjalanan pendidikan, prestasi siswa, dan kegiatan sekolah yang menginspirasi.
                </p>
                <div class="hero-actions d-flex flex-wrap justify-content-center gap-3 mb-5">
                    <a href="{{ route('gallery') }}" class="btn btn-primary">
                        <i class="fas fa-images me-2"></i>
                        Jelajahi Galeri
                    </a>
                    <a href="{{ route('news') }}" class="btn btn-outline-primary">
                        <i class="fas fa-newspaper me-2"></i>
                        Baca Berita
                    </a>
                </div>
                
                <!-- Quick Stats -->
                <div class="hero-stats">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="stat-number">{{ data_get($stats, 'totalPhotos', 0) }}+</div>
                            <div class="stat-label">Foto</div>
                        </div>
                        <div class="col-4">
                            <div class="stat-number">{{ number_format((int) data_get($stats, 'totalViews', 0)) }}+</div>
                            <div class="stat-label">Dilihat</div>
                        </div>
                        <div class="col-4">
                            <div class="stat-number">{{ data_get($stats, 'categories', 0) }}+</div>
                            <div class="stat-label">Kategori</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="content-section" style="background: #fdfcfc;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="section-title">Fitur Unggulan</h2>
                <p class="text-muted">Platform digital yang memudahkan akses ke galeri foto dan berita sekolah</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-images text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="card-title">Galeri Foto</h5>
                        <p class="card-text text-muted">
                            Koleksi lengkap foto kegiatan sekolah, prestasi siswa, dan momen bersejarah.
                        </p>
                        <a href="{{ route('gallery') }}" class="btn btn-outline-primary btn-sm">
                            Lihat Galeri
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-newspaper text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="card-title">Berita Terkini</h5>
                        <p class="card-text text-muted">
                            Update terbaru tentang kegiatan sekolah dan pengumuman penting.
                        </p>
                        <a href="{{ route('news') }}" class="btn btn-outline-primary btn-sm">
                            Baca Berita
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="fas fa-search text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="card-title">Pencarian Mudah</h5>
                        <p class="card-text text-muted">
                            Temukan foto dan berita dengan mudah menggunakan fitur pencarian.
                        </p>
                        <a href="{{ route('gallery') }}?search=" class="btn btn-outline-primary btn-sm">
                            Coba Cari
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Photos Section -->
@if(!empty($recentPhotos) && $recentPhotos->count() > 0)
<section class="content-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="section-title">Foto Terbaru</h2>
                <p class="text-muted">Momen-momen terbaru yang diabadikan dari kegiatan sekolah</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($recentPhotos->take(6) as $photo)
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <img src="{{ Storage::url($photo->image_path) }}" 
                         alt="{{ $photo->title ?? '' }}" 
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary">{{ ucfirst($photo->category ?? 'umum') }}</span>
                            <small class="text-muted">{{ (int) ($photo->views ?? 0) }} views</small>
                        </div>
                        <h6 class="card-title">{{ Str::limit($photo->title ?? '', 40) }}</h6>
                        <p class="card-text text-muted small">{{ Str::limit($photo->description ?? '', 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ optional($photo->created_at)->diffForHumans() }}</small>
                            <a href="{{ route('gallery.show', $photo) }}" class="btn btn-outline-primary btn-sm">
                                Lihat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('gallery') }}" class="btn btn-primary">
                <i class="fas fa-images me-2"></i>
                Lihat Semua Foto
            </a>
        </div>
    </div>
</section>
@endif

<!-- Recent News Section -->
@if(!empty($recentNews) && $recentNews->count() > 0)
<section class="content-section" style="background: #faf9f9;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="section-title">Berita Terbaru</h2>
                <p class="text-muted">Informasi dan update terkini dari sekolah</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($recentNews->take(3) as $news)
            <div class="col-lg-4">
                <article class="card h-100">
                    @if($news->image)
                    <img src="{{ Storage::url($news->image) }}" 
                         alt="{{ $news->title ?? '' }}" 
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-success">{{ ucfirst($news->category ?? 'umum') }}</span>
                            <small class="text-muted">{{ optional($news->created_at)->format('d M Y') }}</small>
                        </div>
                        <h6 class="card-title">
                            <a href="{{ route('news.show', $news) }}" class="text-decoration-none text-dark">{{ $news->title }}</a>
                        </h6>
                        <p class="card-text text-muted small">{{ Str::limit($news->excerpt ?? '', 120) }}</p>
                        <a href="{{ route('news.show', $news) }}" class="btn btn-outline-success btn-sm">
                            Baca Selengkapnya
                        </a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('news') }}" class="btn btn-success">
                <i class="fas fa-newspaper me-2"></i>
                Lihat Semua Berita
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="content-section" style="background: var(--primary-color); color: white;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="mb-4">Mari Terhubung dengan Komunitas Sekolah</h2>
                <p class="mb-4">
                    Jangan lewatkan momen-momen penting dan berita terbaru dari sekolah.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-light">
                        <i class="fas fa-envelope me-2"></i>
                        Hubungi Kami
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light">
                        <i class="fas fa-info-circle me-2"></i>
                        Tentang Sekolah
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('styles')
<style>
.hero-stats .stat-number {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--primary-color);
}

.hero-stats .stat-label {
    font-size: 0.875rem;
    color: var(--neutral-500);
    font-weight: 500;
}
</style>
@endsection
