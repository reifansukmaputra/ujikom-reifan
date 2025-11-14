@extends('admin.layout')

@section('title', 'Edit Foto')
@section('page-title', 'Edit Foto')
@section('breadcrumb')
    <a href="{{ route('admin.gallery.index') }}" class="text-decoration-none">Galeri Foto</a>
    <span class="breadcrumb-item active">/ Edit</span>
@endsection

@section('content')
        <div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Form Edit Foto</h5>
            </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        
                    <div class="mb-3">
                                            <label for="title" class="form-label">Judul Foto</label>
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $gallery->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                    <div class="mb-3">
                                            <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                    <div class="mb-3">
                                            <label for="category" class="form-label">Kategori</label>
                        <select id="category" name="category" class="form-control @error('category') is-invalid @enderror" required>
                                                <option value="">Pilih Kategori</option>
                                                <option value="acara" {{ old('category', $gallery->category) == 'acara' ? 'selected' : '' }}>Acara Sekolah</option>
                                                <option value="kegiatan" {{ old('category', $gallery->category) == 'kegiatan' ? 'selected' : '' }}>Kegiatan Siswa</option>
                                                <option value="fasilitas" {{ old('category', $gallery->category) == 'fasilitas' ? 'selected' : '' }}>Fasilitas Sekolah</option>
                                                <option value="prestasi" {{ old('category', $gallery->category) == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                                <option value="umum" {{ old('category', $gallery->category) == 'umum' ? 'selected' : '' }}>Umum</option>
                                            </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">Jadikan sebagai foto unggulan</label>
                                        </div>

                                        <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-primary">Batal</a>
                        <a href="{{ route('admin.gallery.show', $gallery) }}" class="btn btn-outline-secondary">Lihat</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

    <div class="col-lg-4">
                            <div class="card">
            <div class="card-header"><h6 class="mb-0">Foto Saat Ini</h6></div>
                                <div class="card-body">
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="img-fluid rounded mb-3">
                <div class="mb-3">
                    <label for="image" class="form-label">Ganti Foto</label>
                    <input type="file" id="image" name="image" class="form-control" form="" accept="image/*">
                    @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <ul class="text-muted small mb-0">
                    <li>Format: JPEG, PNG, JPG, GIF</li>
                    <li>Ukuran maksimal: 2MB</li>
                    <li>Kosongkan jika tidak ingin mengganti foto</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

