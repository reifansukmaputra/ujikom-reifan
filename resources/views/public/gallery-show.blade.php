@extends('public.layout')

@section('title', $gallery->title . ' - Galeri Sekolah')
@section('description', Str::limit($gallery->description ?? 'Foto dari galeri sekolah', 160))

@section('content')
<!-- Breadcrumb Section -->
<section class="breadcrumb-section">
    <div class="container">
        <nav class="breadcrumb-nav fade-in">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="separator">/</span>
            <a href="{{ route('gallery') }}">Galeri</a>
            <span class="separator">/</span>
            <span class="current">{{ Str::limit($gallery->title, 30) }}</span>
        </nav>
    </div>
</section>

<!-- Gallery Detail Section -->
<section class="gallery-detail-section">
    <div class="container">
        <div class="row g-4">
            <!-- Main Image -->
            <div class="col-lg-8">
                <div class="main-image-container fade-in">
                    <div class="image-wrapper">
                        <img src="{{ Storage::url($gallery->image_path) }}" 
                             alt="{{ $gallery->title }}" 
                             class="main-image img-fluid"
                             id="mainImage">
                        <div class="image-actions">
                            <button class="action-btn" onclick="toggleFullscreen()" title="Fullscreen">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button class="action-btn" onclick="downloadImage()" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="action-btn" onclick="shareImage()" title="Bagikan">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Image Info -->
                <div class="image-info-card fade-in" style="animation-delay: 0.2s;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h1 class="image-title">{{ $gallery->title }}</h1>
                                <div class="image-meta">
                                    <span class="meta-item">
                                        <i class="fas fa-tag me-1"></i>
                                        <span class="category-badge">{{ ucfirst($gallery->category) }}</span>
                                    </span>
                                    <span class="meta-item">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $gallery->created_at->translatedFormat('d F Y') }}
                                    </span>
                                    <span class="meta-item">
                                        <i class="fas fa-eye me-1"></i>
                                        {{ $gallery->views }} kali dilihat
                                    </span>
                                    @if($gallery->is_featured)
                                    <span class="meta-item">
                                        <i class="fas fa-star me-1 text-warning"></i>
                                        Foto Unggulan
                                </span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-3 mt-2">
                                    <button
                                        id="likeBtn"
                                        class="btn btn-outline-primary btn-sm"
                                        data-liked="{{ $liked ? '1' : '0' }}"
                                        data-like-url="{{ route('gallery.like', $gallery) }}"
                                        type="button"
                                    >
                                        <i id="likeIcon" class="fa{{ $liked ? 's' : 'r' }} fa-heart me-1"></i>
                                        <span id="likeBtnText">{{ $liked ? 'Disukai' : 'Suka' }}</span>
                                    </button>
                                    <span class="text-muted small"><span id="likesCount">{{ $gallery->likes_count }}</span> suka</span>
                                </div>
                            </div>
                            <div class="social-share">
                                <h6 class="share-title">Bagikan:</h6>
                                <div class="share-buttons">
                                    <a href="#" class="share-btn facebook" onclick="shareToFacebook()">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" class="share-btn twitter" onclick="shareToTwitter()">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#" class="share-btn whatsapp" onclick="shareToWhatsApp()">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                    <a href="#" class="share-btn copy" onclick="copyLink()">
                                        <i class="fas fa-link"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if($gallery->description)
                        <div class="image-description">
                            <h6 class="description-title">
                                <i class="fas fa-align-left me-2"></i>
                                Deskripsi
                            </h6>
                            <div class="description-content">
                            {!! nl2br(e($gallery->description)) !!}
                            </div>
                        </div>
                        @endif

                        <!-- Comments -->
                        <div class="mt-4">
                            <h6 class="description-title">
                                <i class="fas fa-comments me-2"></i>
                                Komentar
                            </h6>
                            <div class="mb-3" id="commentsContainer">
                                <div id="commentsList" class="list-group"></div>
                                <div id="noComments" class="text-muted small" style="display:none;">Belum ada komentar.</div>
                            </div>
                            @auth
                            <div class="card p-3">
                                <form id="commentForm" data-url="{{ route('gallery.comments.store', $gallery) }}">
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <textarea name="comment" class="form-control" placeholder="Tulis komentar..." rows="3" required></textarea>
                                        </div>
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-paper-plane me-1"></i>Kirim
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            @else
                            <div class="alert alert-warning" role="alert">
                                Silakan <a href="{{ route('login') }}" class="alert-link">login</a> untuk berkomentar. Belum punya akun? <a href="{{ route('register') }}" class="alert-link">Daftar</a>.
                            </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Stats -->
                <div class="stats-card fade-in" style="animation-delay: 0.3s;">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-chart-bar me-2"></i>
                            Statistik Foto
                        </h6>
                        <div class="stats-grid-small">
                            <div class="stat-item-small">
                                <div class="stat-number-small">{{ $gallery->views }}</div>
                                <div class="stat-label-small">Kali Dilihat</div>
                            </div>
                            <div class="stat-item-small">
                                <div class="stat-number-small">{{ $gallery->created_at->diffForHumans() }}</div>
                                <div class="stat-label-small">Diupload</div>
                            </div>
                    </div>
                    </div>
                    </div>

                <!-- Navigation -->
                <div class="navigation-card fade-in" style="animation-delay: 0.4s;">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-compass me-2"></i>
                            Navigasi
                        </h6>
                        <div class="nav-buttons">
                            <a href="{{ route('gallery') }}" class="nav-btn">
                                <i class="fas fa-th me-2"></i>
                                Kembali ke Galeri
                            </a>
                            <a href="{{ route('gallery') }}?category={{ $gallery->category }}" class="nav-btn">
                                <i class="fas fa-filter me-2"></i>
                                Lihat Kategori {{ ucfirst($gallery->category) }}
                            </a>
                    </div>
                    </div>
                </div>
                
                <!-- Category Info -->
                <div class="category-info-card fade-in" style="animation-delay: 0.5s;">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>
                            Tentang Kategori
                        </h6>
                        <div class="category-description">
                            @switch($gallery->category)
                                @case('kegiatan')
                                    <p>Dokumentasi berbagai kegiatan sekolah seperti upacara, pembelajaran, dan aktivitas harian siswa.</p>
                                    @break
                                @case('prestasi')
                                    <p>Koleksi foto prestasi siswa dalam berbagai kompetisi akademik maupun non-akademik.</p>
                                    @break
                                @case('fasilitas')
                                    <p>Foto-foto fasilitas sekolah yang mendukung proses pembelajaran dan kegiatan siswa.</p>
                                    @break
                                @case('ekstrakurikuler')
                                    <p>Dokumentasi kegiatan ekstrakurikuler yang mengembangkan bakat dan minat siswa.</p>
                                    @break
                                @case('acara')
                                    <p>Foto-foto acara khusus seperti wisuda, festival, dan perayaan penting sekolah.</p>
                                    @break
                                @default
                                    <p>Koleksi foto dari berbagai aspek kehidupan sekolah.</p>
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
        
<!-- Related Photos Section -->
        @if($relatedGalleries->count() > 0)
<section class="related-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="section-title text-center mb-5 fade-in">
                    Foto Serupa dari Kategori {{ ucfirst($gallery->category) }}
                </h3>
            </div>
        </div>
        <div class="row g-4">
            @foreach($relatedGalleries as $index => $related)
            <div class="col-lg-3 col-md-6 fade-in" style="animation-delay: {{ 0.1 * $index }}s;">
                <div class="related-card">
                    <div class="related-image">
                        <img src="{{ Storage::url($related->image_path) }}" 
                             alt="{{ $related->title }}" 
                             class="img-fluid">
                        <div class="related-overlay">
                            <a href="{{ route('gallery.show', $related) }}" class="view-btn">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="related-content">
                        <h6 class="related-title">
                            <a href="{{ route('gallery.show', $related) }}">{{ Str::limit($related->title, 40) }}</a>
                        </h6>
                        <div class="related-meta">
                                    <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>{{ $related->views }} views
                                    </small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5 fade-in">
            <a href="{{ route('gallery') }}?category={{ $gallery->category }}" class="btn btn-primary">
                <i class="fas fa-images me-2"></i>
                Lihat Semua Foto {{ ucfirst($gallery->category) }}
            </a>
        </div>
    </div>
</section>
@endif
@endsection

@section('styles')
<style>
/* Breadcrumb */
.breadcrumb-section {
    background: white;
    border-bottom: 1px solid var(--neutral-200);
    padding: 1rem 0;
}

.breadcrumb-nav {
    font-size: 0.875rem;
    color: var(--neutral-500);
}

.breadcrumb-nav a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-nav a:hover {
    color: var(--secondary-color);
}

.breadcrumb-nav .separator {
    margin: 0 0.5rem;
    color: var(--neutral-400);
}

.breadcrumb-nav .current {
    color: var(--neutral-600);
    font-weight: 500;
}

/* Gallery Detail */
.gallery-detail-section {
    padding: 3rem 0;
}

.main-image-container {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    position: relative;
}

.image-wrapper {
    position: relative;
    overflow: hidden;
}

.main-image {
    width: 100%;
    height: auto;
    max-height: 600px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.main-image:hover {
    transform: scale(1.02);
}

.image-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
    display: flex;
    gap: 0.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.main-image-container:hover .image-actions {
    opacity: 1;
}

.action-btn {
    width: 44px;
    height: 44px;
    background: rgba(255,255,255,0.9);
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--neutral-700);
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.action-btn:hover {
    background: white;
    color: var(--primary-color);
    transform: scale(1.1);
}

/* Image Info Card */
.image-info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--neutral-200);
    margin-top: 2rem;
}

.image-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--neutral-900);
    font-family: 'Poppins', sans-serif;
    line-height: 1.3;
    margin-bottom: 1rem;
}

.image-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.meta-item {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    color: var(--neutral-600);
}

.category-badge {
    background: var(--primary-color);
    color: white;
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.image-description {
    border-top: 1px solid var(--neutral-200);
    padding-top: 1.5rem;
}

.description-title {
    font-weight: 600;
    color: var(--neutral-800);
    margin-bottom: 1rem;
}

.description-content {
    color: var(--neutral-700);
    line-height: 1.8;
    font-size: 1.1rem;
}

/* Social Share */
.social-share {
    text-align: center;
}

.share-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--neutral-700);
    margin-bottom: 0.75rem;
}

.share-buttons {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.share-btn.facebook {
    background: #1877f2;
}

.share-btn.twitter {
    background: #1da1f2;
}

.share-btn.whatsapp {
    background: #25d366;
}

.share-btn.copy {
    background: var(--neutral-600);
}

.share-btn:hover {
    transform: scale(1.1);
    color: white;
}

/* Sidebar Cards */
.stats-card, .navigation-card, .category-info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--neutral-200);
    margin-bottom: 1.5rem;
}

.card-title {
    font-weight: 600;
    color: var(--neutral-800);
    margin-bottom: 1rem;
    font-size: 1rem;
}

.stats-grid-small {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    text-align: center;
}

.stat-item-small {
    padding: 1rem;
    background: var(--neutral-50);
    border-radius: 12px;
}

.stat-number-small {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    font-family: 'Poppins', sans-serif;
}

.stat-label-small {
    font-size: 0.75rem;
    color: var(--neutral-500);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.nav-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.nav-btn {
    display: flex;
    align-items: center;
    padding: 0.875rem 1rem;
    background: var(--neutral-50);
    border: 1px solid var(--neutral-200);
    border-radius: 12px;
    color: var(--neutral-700);
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-btn:hover {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
    transform: translateX(4px);
}

.category-description {
    color: var(--neutral-600);
    line-height: 1.6;
    font-size: 0.875rem;
}

/* Related Photos */
.related-section {
    padding: 4rem 0;
}

.related-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.related-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-overlay {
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

.related-card:hover .related-overlay {
    opacity: 1;
}

.view-btn {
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

.view-btn:hover {
    transform: scale(1.1);
    color: var(--primary-color);
}

.related-content {
    padding: 1.5rem;
}

.related-title {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.related-title a {
    color: var(--neutral-900);
    text-decoration: none;
    transition: color 0.3s ease;
}

.related-title a:hover {
    color: var(--primary-color);
}

.related-meta {
    font-size: 0.75rem;
    color: var(--neutral-500);
}

/* Fullscreen Modal */
.fullscreen-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.95);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
}

.fullscreen-image {
    max-width: 95%;
    max-height: 95%;
    object-fit: contain;
    border-radius: 8px;
}

.fullscreen-close {
    position: absolute;
    top: 2rem;
    right: 2rem;
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.1);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.fullscreen-close:hover {
    background: rgba(255,255,255,0.2);
    transform: scale(1.1);
}

/* Responsive */
@media (max-width: 768px) {
    .image-title {
        font-size: 2rem;
    }
    
    .image-meta {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .social-share {
        margin-top: 1.5rem;
        text-align: left;
    }
    
    .share-buttons {
        justify-content: flex-start;
    }
    
    .stats-grid-small {
        grid-template-columns: 1fr;
    }
    
    .image-actions {
        position: relative;
        top: auto;
        right: auto;
        justify-content: center;
        margin-top: 1rem;
        opacity: 1;
    }
}
</style>
@endsection

@section('scripts')
<script>
// Setup CSRF token for AJAX
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Like functionality
document.addEventListener('DOMContentLoaded', function() {
    const likeBtn = document.getElementById('likeBtn');
    const likeIcon = document.getElementById('likeIcon');
    const likeBtnText = document.getElementById('likeBtnText');
    const likesCount = document.getElementById('likesCount');
    
    likeBtn.addEventListener('click', function() {
        const url = this.dataset.likeUrl;
        const isLiked = this.dataset.liked === '1';
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                if (data.liked) {
                    likeIcon.className = 'fas fa-heart me-1';
                    likeBtnText.textContent = 'Disukai';
                    likeBtn.dataset.liked = '1';
                } else {
                    likeIcon.className = 'far fa-heart me-1';
                    likeBtnText.textContent = 'Suka';
                    likeBtn.dataset.liked = '0';
                }
                likesCount.textContent = data.likes_count;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan', 'danger');
        });
    });
    
    // Load comments on page load
    loadComments();
});

// Load comments
function loadComments() {
    const url = '{{ route("gallery.comments", $gallery) }}';
    
    fetch(url, {
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayComments(data.comments);
        }
    })
    .catch(error => {
        console.error('Error loading comments:', error);
    });
}

// Display comments
function displayComments(comments) {
    const commentsList = document.getElementById('commentsList');
    const noComments = document.getElementById('noComments');
    
    if (comments.length === 0) {
        commentsList.innerHTML = '';
        noComments.style.display = 'block';
        return;
    }
    
    noComments.style.display = 'none';
    commentsList.innerHTML = comments.map(comment => `
        <div class="list-group-item">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="mb-0 fw-bold">${escapeHtml(comment.user_name)}</h6>
                <small class="text-muted">${comment.created_at}</small>
            </div>
            <p class="mb-0">${escapeHtml(comment.comment)}</p>
        </div>
    `).join('');
}

// Handle comment form submission
document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.getElementById('commentForm');
    
    commentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const url = this.dataset.url;
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                commentForm.reset();
                loadComments();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat mengirim komentar', 'danger');
        });
    });
});

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Fullscreen functionality
function toggleFullscreen() {
    const modal = document.getElementById('fullscreenModal') || createFullscreenModal();
    const mainImage = document.getElementById('mainImage');
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // Clone image for fullscreen
    const fullscreenImg = modal.querySelector('.fullscreen-image');
    fullscreenImg.src = mainImage.src;
    fullscreenImg.alt = mainImage.alt;
}

function createFullscreenModal() {
    const modal = document.createElement('div');
    modal.id = 'fullscreenModal';
    modal.className = 'fullscreen-modal';
    modal.innerHTML = `
        <img class="fullscreen-image" src="" alt="">
        <button class="fullscreen-close" onclick="closeFullscreen()">
            <i class="fas fa-times"></i>
        </button>
    `;
    document.body.appendChild(modal);
    
    // Close on click outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeFullscreen();
        }
    });
    
    return modal;
}

function closeFullscreen() {
    const modal = document.getElementById('fullscreenModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Download functionality
function downloadImage() {
    const mainImage = document.getElementById('mainImage');
    const link = document.createElement('a');
    link.href = mainImage.src;
    link.download = '{{ $gallery->title }}.jpg';
    link.click();
}

// Share functionality
function shareImage() {
    const url = window.location.href;
    const title = '{{ $gallery->title }}';
    
    if (navigator.share) {
        navigator.share({
            title: title,
            url: url
        });
    } else {
        copyLink();
    }
}

function shareToFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
}

function shareToTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('{{ $gallery->title }}');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
}

function shareToWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('Lihat foto ini: {{ $gallery->title }}');
    window.open(`https://wa.me/?text=${text} ${url}`, '_blank');
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showToast('Link berhasil disalin!', 'success');
    });
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 2rem;
        right: 2rem;
        background: var(--success-color);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeFullscreen();
    }
});

// Image loading animation
document.addEventListener('DOMContentLoaded', function() {
    const mainImage = document.getElementById('mainImage');
    
    mainImage.addEventListener('load', function() {
        this.style.opacity = '0';
        this.style.transition = 'opacity 0.5s ease';
        setTimeout(() => {
            this.style.opacity = '1';
        }, 100);
    });
});
</script>

<style>
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}
</style>
@endsection