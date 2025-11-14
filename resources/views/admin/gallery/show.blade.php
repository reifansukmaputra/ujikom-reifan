<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $gallery->title }} - Admin</title>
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

        .btn-danger {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.4);
        }

        .badge {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            border-radius: 10px;
            padding: 0.5rem 1rem;
        }

        .gallery-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stats-card {
            background: rgba(45, 45, 45, 0.6);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            padding: 1rem;
            text-align: center;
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
                            <a class="nav-link active" href="{{ route('admin.gallery.index') }}">
                                <i class="bi bi-images me-2"></i> Galeri Foto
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
                            <h2 class="mb-0">{{ $gallery->title }}</h2>
                            <p class="text-muted mb-0">Detail foto galeri</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.gallery.edit', $gallery) }}" class="btn btn-primary">
                                <i class="bi bi-pencil me-2"></i>Edit
                            </a>
                            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Image -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="gallery-image">
                                </div>
                            </div>
                        </div>

                        <!-- Details -->
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="mb-3">Informasi Foto</h5>
                                    
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Judul</label>
                                        <p class="mb-0">{{ $gallery->title }}</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-muted">Kategori</label>
                                        <div>
                                            <span class="badge">{{ ucfirst($gallery->category) }}</span>
                                        </div>
                                    </div>

                                    @if($gallery->is_featured)
                                        <div class="mb-3">
                                            <span class="badge bg-warning">
                                                <i class="bi bi-star-fill me-1"></i>Foto Unggulan
                                            </span>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label class="form-label text-muted">Deskripsi</label>
                                        <p class="mb-0">{{ $gallery->description ?: 'Tidak ada deskripsi' }}</p>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="stats-card">
                                                <i class="bi bi-eye fs-4 mb-2"></i>
                                                <div class="fs-5">{{ $gallery->views }}</div>
                                                <small class="text-muted">Views</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="stats-card">
                                                <i class="bi bi-calendar fs-4 mb-2"></i>
                                                <div class="fs-6">{{ $gallery->created_at->format('d M Y') }}</div>
                                                <small class="text-muted">Upload</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="mb-3">Aksi</h6>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.gallery.edit', $gallery) }}" class="btn btn-primary">
                                            <i class="bi bi-pencil me-2"></i>Edit Foto
                                        </a>
                                        <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" class="d-grid">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                <i class="bi bi-trash me-2"></i>Hapus Foto
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
