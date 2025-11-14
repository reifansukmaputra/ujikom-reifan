@extends('admin.layout')

@section('title', 'Tambah Berita - Admin Panel')

@section('page-title', 'Tambah Berita')

@section('breadcrumb')
<span class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></span>
<span class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Berita</a></span>
<span class="breadcrumb-item active">Tambah Berita</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--gray-900); font-weight: 600;">Tambah Berita Baru</h2>
        <p class="text-muted mb-0">Buat artikel berita untuk sekolah</p>
    </div>
    <div>
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Daftar Berita
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <h6><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan:</h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- News Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-edit me-2 text-primary"></i>
                    Form Berita
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Masukkan judul berita..." maxlength="200" required>
                        <div class="form-text">
                            <span id="titleCounter">0/200</span> karakter
                        </div>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-control @error('category') is-invalid @enderror" 
                                id="category" name="category" required>
                            <option value="">Pilih Kategori</option>
                            <option value="umum" {{ old('category') == 'umum' ? 'selected' : '' }}>Umum</option>
                            <option value="prestasi" {{ old('category') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                            <option value="kegiatan" {{ old('category') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="pengumuman" {{ old('category') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            <option value="fasilitas" {{ old('category') == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                            <option value="pendidikan" {{ old('category') == 'pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label for="image" class="form-label">Gambar Berita</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        <div class="form-text">
                            Format yang didukung: JPEG, PNG, JPG, GIF. Maksimal 2MB.
                        </div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- Image Preview -->
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="mb-4">
                        <label for="content" class="form-label">Konten Berita <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" name="content" rows="15" 
                                  placeholder="Tulis konten berita di sini..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Publish Status -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_published" 
                                   name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">
                                <strong>Publikasikan Berita</strong>
                                <small class="text-muted d-block">Centang untuk langsung mempublikasikan berita</small>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Simpan Berita
                        </button>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Tips Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="fas fa-lightbulb me-2 text-warning"></i>
                    Tips Menulis Berita
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan judul yang menarik dan informatif
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Pilih kategori yang sesuai dengan konten
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan gambar yang relevan dan berkualitas
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Tulis konten yang jelas dan mudah dipahami
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check text-success me-2"></i>
                        Periksa kembali sebelum mempublikasikan
                    </li>
                </ul>
            </div>
        </div>

        <!-- Preview Card -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="fas fa-eye me-2 text-info"></i>
                    Preview Berita
                </h6>
            </div>
            <div class="card-body">
                <div id="previewContent" class="text-muted">
                    <p class="mb-2"><strong>Judul:</strong> <span id="previewTitle">-</span></p>
                    <p class="mb-2"><strong>Kategori:</strong> <span id="previewCategory">-</span></p>
                    <p class="mb-0"><strong>Status:</strong> <span id="previewStatus">Draft</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Form styles */
.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(113, 90, 90, 0.25);
}

.form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

/* Image preview styles */
#imagePreview {
    border: 2px dashed var(--gray-300);
    border-radius: var(--border-radius);
    padding: 1rem;
    text-align: center;
}

#previewImg {
    max-width: 100%;
    height: auto;
}

/* Character counter styles */
.form-text {
    font-size: 0.875rem;
    color: var(--gray-500);
}

/* Preview styles */
#previewContent {
    font-size: 0.875rem;
}

#previewContent strong {
    color: var(--gray-700);
}

/* Tips list styles */
.list-unstyled li {
    font-size: 0.875rem;
    line-height: 1.4;
}

/* Button styles */
.btn {
    border-radius: var(--border-radius);
    font-weight: 500;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
    transform: translateY(-1px);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for title
    const titleInput = document.getElementById('title');
    const titleCounter = document.getElementById('titleCounter');
    
    titleInput.addEventListener('input', function() {
        const length = this.value.length;
        titleCounter.textContent = `${length}/200`;
        
        // Update preview
        document.getElementById('previewTitle').textContent = length > 0 ? this.value : '-';
    });

    // Category change handler
    const categorySelect = document.getElementById('category');
    categorySelect.addEventListener('change', function() {
        const selectedText = this.options[this.selectedIndex].text;
        document.getElementById('previewCategory').textContent = this.value ? selectedText : '-';
    });

    // Publish status handler
    const publishCheckbox = document.getElementById('is_published');
    publishCheckbox.addEventListener('change', function() {
        document.getElementById('previewStatus').textContent = this.checked ? 'Dipublikasikan' : 'Draft';
    });

    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const title = titleInput.value.trim();
        const category = categorySelect.value;
        const content = document.getElementById('content').value.trim();
        
        if (!title || !category || !content) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi!');
            return false;
        }
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<span class="spinner me-2"></span>Menyimpan...';
        submitBtn.disabled = true;
    });

    // Auto-save draft (optional)
    let autoSaveTimeout;
    const inputs = [titleInput, categorySelect, document.getElementById('content')];
    
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimeout);
            autoSaveTimeout = setTimeout(() => {
                // You can implement auto-save functionality here
                console.log('Auto-save triggered');
            }, 2000);
        });
    });
});
</script>
@endsection