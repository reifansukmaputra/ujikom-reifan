@extends('public.layout')

@section('title', $news->title . ' - Galeri Sekolah')
@section('description', Str::limit(strip_tags($news->content), 160))

@section('content')
<!-- Breadcrumb Section -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb-nav fade-in">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="separator">/</span>
            <a href="{{ route('news') }}">Berita</a>
            <span class="separator">/</span>
            <span class="current">{{ Str::limit($news->title, 30) }}</span>
        </nav>
    </div>
</section>

<!-- News Detail -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <article class="card">
                    @if($news->image_url)
                    <img src="{{ $news->image_url }}" class="card-img-top" alt="{{ $news->title }}" style="max-height: 400px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h1 class="card-title h2">{{ $news->title }}</h1>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="category-badge">{{ $news->category }}</span>
                            <div class="text-muted">
                                <i class="fas fa-eye me-1"></i>{{ $news->views }} kali dilihat
                                <span class="ms-3">
                                    <i class="fas fa-calendar me-1"></i>{{ $news->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="news-content">
                            {!! $news->content !!}
                        </div>
                    </div>
                </article>
            </div>
            
            <div class="col-lg-4">
                <!-- News Info -->
                <div class="info-card mb-4">
                    <h5><i class="fas fa-info-circle me-2"></i>Informasi Berita</h5>
                    <div class="info-item">
                        <span class="info-label">Judul:</span>
                        <span class="info-value">{{ $news->title }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kategori:</span>
                        <span class="info-value">
                            <span class="badge bg-warning text-dark">{{ ucfirst($news->category) }}</span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal:</span>
                        <span class="info-value">{{ $news->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Dilihat:</span>
                        <span class="info-value">{{ $news->views ?? 0 }} kali</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            <span class="badge bg-success">Diterbitkan</span>
                        </span>
                    </div>
                </div>
                
                <!-- Share -->
                <div class="info-card mb-4">
                    <h5><i class="fas fa-share-alt me-2"></i>Bagikan</h5>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" onclick="shareOnFacebook()">
                            <i class="fab fa-facebook me-2"></i>Facebook
                        </button>
                        <button class="btn btn-outline-info" onclick="shareOnTwitter()">
                            <i class="fab fa-twitter me-2"></i>Twitter
                        </button>
                        <button class="btn btn-outline-success" onclick="shareOnWhatsApp()">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related News -->
        @if($relatedNews->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Berita Terkait</h3>
                <div class="row">
                    @foreach($relatedNews as $related)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card card-hover">
                            @if($related->image_url)
                            <img src="{{ $related->image_url }}" class="card-img-top" alt="{{ $related->title }}" style="height: 200px; object-fit: cover;">
                            @endif
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($related->title, 60) }}</h6>
                                <p class="card-text text-muted small">{{ Str::limit($related->excerpt, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="category-badge">{{ $related->category }}</span>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>{{ $related->created_at->format('d M') }}
                                    </small>
                                </div>
                                <a href="{{ route('news.show', $related) }}" class="btn btn-primary btn-sm mt-2 w-100">Baca</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Back to News -->
<section class="py-3">
    <div class="container">
        <div class="text-center">
            <a href="{{ route('news') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Berita
            </a>
        </div>
    </div>
</section>
@endsection

@section('styles')
<style>
.news-content {
    line-height: 1.8;
    font-size: 1.1rem;
    color: #ffffff !important;
}

.news-content h1, .news-content h2, .news-content h3, .news-content h4, .news-content h5, .news-content h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #dc2626 !important;
    text-shadow: 0 0 10px rgba(220, 38, 38, 0.3);
}

.news-content p {
    margin-bottom: 1.5rem;
    color: #e5e7eb !important;
}

.news-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.news-content blockquote {
    border-left: 4px solid #dc2626;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #d1d5db !important;
    background: rgba(31, 31, 31, 0.5);
    padding: 1rem;
    border-radius: 8px;
}

.news-content ul, .news-content ol {
    color: #e5e7eb !important;
}

.news-content li {
    color: #e5e7eb !important;
    margin-bottom: 0.5rem;
}

.news-content strong {
    color: #ffffff !important;
    font-weight: 700;
}

.news-content a {
    color: #dc2626 !important;
    text-decoration: none;
}

.news-content a:hover {
    color: #ef4444 !important;
    text-decoration: underline;
}
</style>
@endsection

@section('scripts')
<script>
function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $news->title }}');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('Baca berita ini: {{ $news->title }}');
    window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
}
</script>
@endsection
