<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Admin</title>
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

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(220, 38, 38, 0.3);
            border-color: rgba(220, 38, 38, 0.6);
        }

        .news-card {
            background: rgba(31, 31, 31, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(220, 38, 38, 0.4);
        }

        .news-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .news-card:hover .news-image {
            transform: scale(1.1);
        }

        .news-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(220, 38, 38, 0.8), rgba(153, 27, 27, 0.8));
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .news-card:hover .news-overlay {
            opacity: 1;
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

        .btn-primary {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.4);
        }

        .badge {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border-radius: 10px;
            padding: 0.5rem 1rem;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%);
        }

        .alert-success {
            background: rgba(21, 83, 45, 0.9);
            border: 1px solid #16a34a;
            color: #bbf7d0;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .pagination .page-link {
            background: rgba(31, 31, 31, 0.8);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #e5e5e5;
        }

        .pagination .page-link:hover {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border-color: #dc2626;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border-color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h4 class="text-center mb-4">
                            <i class="bi bi-camera"></i> Galeri Sekolah
                        </h4>
                        <nav class="nav flex-column">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                            <a class="nav-link" href="{{ route('admin.gallery.index') }}">
                                <i class="bi bi-images me-2"></i> Galeri Foto
                            </a>
                            <a class="nav-link active" href="{{ route('admin.news.index') }}">
                                <i class="bi bi-newspaper me-2"></i> Berita
                            </a>
                            <a class="nav-link" href="#">
                                <i class="bi bi-tags me-2"></i> Kategori
                            </a>
                            <a class="nav-link" href="#">
                                <i class="bi bi-people me-2"></i> Pengguna
                            </a>
                            <a class="nav-link" href="#">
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
                            <h2 class="mb-0">Berita</h2>
                            <p class="text-muted mb-0">Kelola berita sekolah</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Tambah Berita
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- News Grid -->
                    @if($news->count() > 0)
                        <div class="row">
                            @foreach($news as $item)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="news-card">
                                        <div class="position-relative">
                                            @if($item->image_path)
                                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="news-image">
                                            @else
                                                <div class="news-image d-flex align-items-center justify-content-center bg-secondary">
                                                    <i class="bi bi-image fs-1 text-muted"></i>
                                                </div>
                                            @endif
                                            <div class="news-overlay">
                                                <a href="{{ route('admin.news.show', $item) }}" class="btn btn-light btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-light btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="p-3">
                                            <h6 class="mb-2">{{ Str::limit($item->title, 50) }}</h6>
                                            <p class="text-muted small mb-2">{{ Str::limit($item->excerpt, 80) }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge">{{ ucfirst($item->category) }}</span>
                                                <div class="d-flex gap-2">
                                                    @if($item->is_published)
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-check-circle me-1"></i>Published
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning">
                                                            <i class="bi bi-clock me-1"></i>Draft
                                                        </span>
                                                    @endif
                                                    <small class="text-muted">
                                                        <i class="bi bi-eye me-1"></i>{{ $item->views }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $news->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-newspaper fs-1 text-muted mb-3"></i>
                            <h4 class="text-muted">Belum ada berita</h4>
                            <p class="text-muted mb-4">Mulai tambahkan berita pertama Anda</p>
                            <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Tambah Berita Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



