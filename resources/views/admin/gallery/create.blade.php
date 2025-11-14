@extends('admin.layout')

@section('title', 'Tambah Foto - Admin Panel')

@section('page-title', 'Tambah Foto')

@section('breadcrumb')
<span class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></span>
<span class="breadcrumb-item"><a href="{{ route('admin.gallery.index') }}">Galeri Foto</a></span>
<span class="breadcrumb-item active">Tambah Foto</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--gray-900); font-weight: 600;">Upload Foto Baru</h2>
        <p class="text-muted mb-0">Tambahkan foto baru ke galeri sekolah</p>
    </div>
    <div>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Galeri
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

<div class="row">
    <!-- Form Section -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-upload me-2 text-primary"></i>
                    Informasi Foto
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" id="galleryForm">
                    @csrf
                    
                    <!-- Image Upload -->
                    <div class="form-group mb-4">
                        <label for="image" class="form-label">
                            <i class="fas fa-image me-2"></i>File Foto
                            <span class="text-danger">*</span>
                        </label>
                        <div class="upload-area" id="uploadArea">
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" required 
                                   style="display: none;" onchange="previewImage(this)">
                            <div class="upload-placeholder" id="uploadPlaceholder">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="upload-text">
                                    <strong>Klik untuk upload</strong> atau drag & drop
                                </div>
                                <div class="upload-hint">
                                    PNG, JPG, JPEG hingga 2MB
                                </div>
                            </div>
                            <div class="upload-preview" id="uploadPreview" style="display: none;">
                                <img id="previewImg" src="" alt="Preview" class="img-fluid rounded">
                                <div class="upload-overlay">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeImage()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Title -->
                    <div class="form-group mb-4">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading me-2"></i>Judul Foto
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Masukkan judul yang menarik" required maxlength="200">
                        <div class="form-text">
                            <span id="titleCounter">0</span>/200 karakter
                        </div>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group mb-4">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Deskripsi
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Ceritakan tentang foto ini... (opsional)" maxlength="500">{{ old('description') }}</textarea>
                        <div class="form-text">
                            <span id="descCounter">0</span>/500 karakter
                        </div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="form-group mb-4">
                        <label for="category" class="form-label">
                            <i class="fas fa-tags me-2"></i>Kategori
                            <span class="text-danger">*</span>
                        </label>
                        <select class="form-control @error('category') is-invalid @enderror" 
                                id="category" name="category" required>
                            <option value="">Pilih Kategori</option>
                            <option value="kegiatan" {{ old('category') == 'kegiatan' ? 'selected' : '' }}>
                                🎯 Kegiatan Sekolah
                            </option>
                            <option value="prestasi" {{ old('category') == 'prestasi' ? 'selected' : '' }}>
                                🏆 Prestasi
                            </option>
                            <option value="fasilitas" {{ old('category') == 'fasilitas' ? 'selected' : '' }}>
                                🏢 Fasilitas
                            </option>
                            <option value="ekstrakurikuler" {{ old('category') == 'ekstrakurikuler' ? 'selected' : '' }}>
                                🎨 Ekstrakurikuler
                            </option>
                            <option value="acara" {{ old('category') == 'acara' ? 'selected' : '' }}>
                                🎉 Acara Khusus
                            </option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Featured -->
                    <div class="form-group mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_featured" 
                                   name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                <i class="fas fa-star me-2 text-warning"></i>
                                <strong>Jadikan Foto Unggulan</strong>
                                <div class="form-text">Foto unggulan akan ditampilkan di halaman utama</div>
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 pt-3 border-top">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            Simpan Foto
                        </button>
                        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary btn-lg">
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
        <!-- Preview Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-eye me-2 text-info"></i>
                    Preview
                </h5>
            </div>
            <div class="card-body">
                <div class="preview-container text-center" id="sidebarPreview">
                    <div class="preview-placeholder">
                        <i class="fas fa-image mb-3" style="font-size: 3rem; color: var(--gray-300);"></i>
                        <p class="text-muted">Upload foto untuk melihat preview</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-lightbulb me-2 text-warning"></i>
                    Tips Upload
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan foto dengan resolusi tinggi
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Format: JPEG, PNG, JPG, GIF
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Ukuran maksimal 2MB
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Pastikan foto tidak blur
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check text-success me-2"></i>
                        Tulis judul yang menarik
                    </li>
                </ul>
            </div>
        </div>

        <!-- Recent Uploads -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-history me-2 text-primary"></i>
                    Upload Terbaru
                </h5>
            </div>
            <div class="card-body">
                <div class="recent-uploads">
                    @php
                        $recentPhotos = \App\Models\Gallery::latest()->take(3)->get();
                    @endphp
                    
                    @if($recentPhotos->count() > 0)
                        @foreach($recentPhotos as $photo)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ Storage::url($photo->image_path) }}" 
                                 alt="{{ $photo->title }}" 
                                 class="rounded me-3"
                                 style="width: 50px; height: 50px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-1" style="font-size: 0.875rem;">
                                    {{ Str::limit($photo->title, 25) }}
                                </h6>
                                <small class="text-muted">
                                    {{ $photo->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center small">Belum ada foto yang diupload</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.upload-area {
    border: 2px dashed var(--gray-300);
    border-radius: var(--border-radius-lg);
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.upload-area:hover {
    border-color: var(--primary-color);
    background: rgba(113, 90, 90, 0.02);
}

.upload-area.dragover {
    border-color: var(--primary-color);
    background: rgba(113, 90, 90, 0.05);
    transform: scale(1.02);
}

.upload-icon {
    font-size: 3rem;
    color: var(--gray-400);
    margin-bottom: 1rem;
}

.upload-text {
    font-size: 1.1rem;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.upload-hint {
    font-size: 0.875rem;
    color: var(--gray-500);
}

.upload-preview {
    position: relative;
    width: 100%;
    height: 200px;
}

.upload-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.upload-overlay {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
}

.preview-container {
    min-height: 200px;
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.preview-placeholder {
    text-align: center;
}

.char-counter {
    font-size: 0.8rem;
    color: var(--gray-500);
}

.char-counter.warning {
    color: var(--warning-color);
}

.char-counter.danger {
    color: var(--danger-color);
}

.form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.recent-uploads {
    max-height: 200px;
    overflow-y: auto;
}

.recent-uploads::-webkit-scrollbar {
    width: 4px;
}

.recent-uploads::-webkit-scrollbar-track {
    background: var(--gray-100);
    border-radius: 2px;
}

.recent-uploads::-webkit-scrollbar-thumb {
    background: var(--gray-300);
    border-radius: 2px;
}

.recent-uploads::-webkit-scrollbar-thumb:hover {
    background: var(--gray-400);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('image');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const uploadPreview = document.getElementById('uploadPreview');
    const previewImg = document.getElementById('previewImg');
    const sidebarPreview = document.getElementById('sidebarPreview');

    // Click to upload
    uploadArea.addEventListener('click', () => fileInput.click());

    // Drag & Drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            previewImage(fileInput);
        }
    });

    // Character counters
    const titleInput = document.getElementById('title');
    const descInput = document.getElementById('description');
    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');

    function updateCounter(input, counter, maxLength) {
        const currentLength = input.value.length;
        counter.textContent = currentLength;
        
        counter.classList.remove('warning', 'danger');
        if (currentLength > maxLength * 0.8) {
            counter.classList.add('warning');
        }
        if (currentLength > maxLength * 0.95) {
            counter.classList.add('danger');
        }
    }

    titleInput.addEventListener('input', () => updateCounter(titleInput, titleCounter, 200));
    descInput.addEventListener('input', () => updateCounter(descInput, descCounter, 500));

    // Auto-generate title from filename
    fileInput.addEventListener('change', function() {
        if (!titleInput.value && this.files[0]) {
            const filename = this.files[0].name;
            const nameWithoutExt = filename.substring(0, filename.lastIndexOf('.')) || filename;
            const cleanName = nameWithoutExt.replace(/[_-]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            titleInput.value = cleanName;
            updateCounter(titleInput, titleCounter, 200);
        }
    });

    // Form submission
    document.getElementById('galleryForm').addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<span class="spinner me-2"></span>Menyimpan...';
        submitBtn.disabled = true;
    });

    // Initialize counters
    updateCounter(titleInput, titleCounter, 200);
    updateCounter(descInput, descCounter, 500);
});

function previewImage(input) {
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const uploadPreview = document.getElementById('uploadPreview');
    const previewImg = document.getElementById('previewImg');
    const sidebarPreview = document.getElementById('sidebarPreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            uploadPlaceholder.style.display = 'none';
            uploadPreview.style.display = 'block';
            
            // Update sidebar preview
            sidebarPreview.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="img-fluid rounded" style="max-height: 200px; width: 100%; object-fit: cover;">
            `;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    const fileInput = document.getElementById('image');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const uploadPreview = document.getElementById('uploadPreview');
    const sidebarPreview = document.getElementById('sidebarPreview');
    
    fileInput.value = '';
    uploadPlaceholder.style.display = 'block';
    uploadPreview.style.display = 'none';
    
    sidebarPreview.innerHTML = `
        <div class="preview-placeholder">
            <i class="fas fa-image mb-3" style="font-size: 3rem; color: var(--gray-300);"></i>
            <p class="text-muted">Upload foto untuk melihat preview</p>
        </div>
    `;
}
</script>
@endsection