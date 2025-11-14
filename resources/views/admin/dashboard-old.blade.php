<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Galeri Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 25%, #2d1b1b 50%, #1a0a0a 75%, #0a0a0a 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            color: #e5e5e5;
            font-family: 'Exo 2', sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animated Background Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #dc2626;
            border-radius: 50%;
            animation: float 6s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .sidebar {
            background: linear-gradient(180deg, rgba(31, 31, 31, 0.95) 0%, rgba(44, 44, 44, 0.9) 50%, rgba(220, 38, 38, 0.1) 100%);
            backdrop-filter: blur(20px);
            min-height: 100vh;
            color: white;
            border-right: 2px solid rgba(220, 38, 38, 0.3);
            position: relative;
            z-index: 10;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.5);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(220, 38, 38, 0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            border-radius: 15px;
            margin: 0.5rem 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(220, 38, 38, 0.3), transparent);
            transition: left 0.5s;
        }

        .sidebar .nav-link:hover::before {
            left: 100%;
        }

        .sidebar .nav-link:hover {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.3) 0%, rgba(153, 27, 27, 0.2) 100%);
            color: white;
            transform: translateX(10px) scale(1.05);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.4);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            box-shadow: 0 15px 35px rgba(220, 38, 38, 0.6);
            transform: translateX(5px);
        }

        .main-content {
            padding: 2rem;
            background: transparent;
            position: relative;
            z-index: 5;
        }

        .card {
            background: rgba(31, 31, 31, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(220, 38, 38, 0.1) 50%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .card:hover::before {
            opacity: 1;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(220, 38, 38, 0.3);
            border-color: rgba(220, 38, 38, 0.6);
        }

        .card-header {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            border: none;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.2); opacity: 0; }
        }

        .stats-card {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            border-radius: 20px;
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: rotate 4s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .stats-card:hover {
            transform: translateY(-15px) scale(1.05);
            box-shadow: 0 25px 50px rgba(220, 38, 38, 0.5);
        }

        .stats-card .card-body {
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 900;
            font-family: 'Orbitron', monospace;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { text-shadow: 0 0 20px rgba(255, 255, 255, 0.5); }
            to { text-shadow: 0 0 30px rgba(255, 255, 255, 0.8), 0 0 40px rgba(220, 38, 38, 0.6); }
        }

        .btn-outline-secondary {
            background: rgba(45, 45, 45, 0.8);
            border: 2px solid rgba(220, 38, 38, 0.5);
            color: #e5e5e5;
            border-radius: 15px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .btn-outline-secondary:hover {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border-color: #dc2626;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.4);
        }

        .dropdown-menu {
            background: rgba(31, 31, 31, 0.95);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }

        .dropdown-item {
            color: #e5e5e5;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s;
            border-radius: 10px;
            margin: 0.25rem;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            transform: translateX(5px);
        }

        .text-muted {
            color: #9ca3af !important;
        }

        .alert-success {
            background: rgba(21, 83, 45, 0.9);
            border: 1px solid #16a34a;
            color: #bbf7d0;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%) !important;
            animation: pulse 2s infinite;
        }

        /* Floating Animation for Cards */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        /* Glitch Effect for Title */
        .glitch {
            position: relative;
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            animation: glitch-1 0.5s infinite;
            color: #dc2626;
            z-index: -1;
        }

        .glitch::after {
            animation: glitch-2 0.5s infinite;
            color: #991b1b;
            z-index: -2;
        }

        @keyframes glitch-1 {
            0%, 100% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
        }

        @keyframes glitch-2 {
            0%, 100% { transform: translate(0); }
            20% { transform: translate(2px, 2px); }
            40% { transform: translate(2px, -2px); }
            60% { transform: translate(-2px, 2px); }
            80% { transform: translate(-2px, -2px); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            
            .stats-number {
                font-size: 2rem;
            }
            
            .main-content {
                padding: 1rem;
            }

            .d-flex.gap-2 {
                flex-direction: column;
                gap: 0.5rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background Particles -->
    <div class="particles" id="particles"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h4 class="text-center mb-4 glitch" data-text="Galeri Sekolah">
                            <i class="bi bi-camera"></i> Galeri Sekolah
                        </h4>
                        <nav class="nav flex-column">
                            <a class="nav-link active" href="#">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                            <a class="nav-link" href="{{ route('admin.gallery.index') }}">
                                <i class="bi bi-images me-2"></i> Galeri Foto
                            </a>
                            <a class="nav-link" href="{{ route('admin.news.index') }}">
                                <i class="bi bi-newspaper me-2"></i> Berita
                            </a>
                            <a class="nav-link" href="#">
                                <i class="bi bi-tags me-2"></i> Kategori
                            </a>
                            <a class="nav-link" href="#">
                                <i class="bi bi-people me-2"></i> Pengguna
                            </a>
                            <a class="nav-link" href="{{ route('admin.settings') }}">
                                <i class="bi bi-gear me-2"></i> Pengaturan
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="mb-0 glitch" data-text="Dashboard Admin">Dashboard Admin</h2>
                            <p class="text-muted mb-0">Selamat datang, <span class="text-danger fw-bold">{{ $user->name }}</span></p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.settings') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-gear me-2"></i>Pengaturan
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-2"></i>{{ $user->name }}
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card stats-card floating">
                                <div class="card-body text-center">
                                    <i class="bi bi-images fs-1 mb-2" style="animation: bounce 2s infinite;"></i>
                                    <div class="stats-number">{{ $stats['totalPhotos'] }}</div>
                                    <div>Total Foto</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stats-card floating" style="animation-delay: 0.5s;">
                                <div class="card-body text-center">
                                    <i class="bi bi-tags fs-1 mb-2" style="animation: bounce 2s infinite 0.5s;"></i>
                                    <div class="stats-number">{{ $stats['categories'] }}</div>
                                    <div>Kategori</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stats-card floating" style="animation-delay: 1s;">
                                <div class="card-body text-center">
                                    <i class="bi bi-eye fs-1 mb-2" style="animation: bounce 2s infinite 1s;"></i>
                                    <div class="stats-number">{{ $stats['totalViews'] }}</div>
                                    <div>Total Views</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stats-card floating" style="animation-delay: 1.5s;">
                                <div class="card-body text-center">
                                    <i class="bi bi-star fs-1 mb-2" style="animation: bounce 2s infinite 1.5s;"></i>
                                    <div class="stats-number">{{ $stats['featuredPhotos'] }}</div>
                                    <div>Foto Unggulan</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Foto Terbaru</h5>
                                </div>
                                <div class="card-body">
                                    @if($recentPhotos->count() > 0)
                                        <div class="row">
                                            @foreach($recentPhotos as $photo)
                                                <div class="col-md-6 mb-3">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" 
                                                             class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <h6 class="mb-1">{{ Str::limit($photo->title, 25) }}</h6>
                                                            <small class="text-muted">
                                                                <i class="bi bi-calendar me-1"></i>{{ $photo->created_at->format('d M Y') }}
                                                                <span class="ms-2">
                                                                    <i class="bi bi-eye me-1"></i>{{ $photo->views }} views
                                                                </span>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="text-center mt-3">
                                            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary btn-sm">
                                                Lihat Semua Foto
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-1 mb-3" style="animation: pulse 2s infinite;"></i>
                                            <p class="fs-5">Belum ada foto</p>
                                            <small>Mulai upload foto untuk melihat aktivitas di sini</small>
                                            <div class="mt-3">
                                                <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-plus-circle me-2"></i>Tambah Foto Pertama
                                                </a>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Initialize particles when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Add hover effects to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });

        // Add typing effect to welcome message
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.innerHTML = '';
            
            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }
            
            type();
        }

        // Initialize typing effect for welcome message
        setTimeout(() => {
            const welcomeMsg = document.querySelector('.text-muted');
            if (welcomeMsg) {
                const originalText = welcomeMsg.textContent;
                typeWriter(welcomeMsg, originalText, 50);
            }
        }, 1000);
    </script>
</body>
</html>
