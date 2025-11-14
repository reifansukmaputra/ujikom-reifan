@extends('admin.layout')

@section('title', 'Edit Berita - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Berita</a></li>
                        <li class="breadcrumb-item active">Edit Berita</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Berita</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $news->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label">Konten Berita <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" 
                                              id="content" name="content" rows="15" required>{{ old('content', $news->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category') is-invalid @enderror" 
                                            id="category" name="category" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Prestasi" {{ old('category', $news->category) == 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                                        <option value="Kegiatan" {{ old('category', $news->category) == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                                        <option value="Fasilitas" {{ old('category', $news->category) == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                                        <option value="Informasi" {{ old('category', $news->category) == 'Informasi' ? 'selected' : '' }}>Informasi</option>
                                        <option value="Pendidikan" {{ old('category', $news->category) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                                        <option value="Lingkungan" {{ old('category', $news->category) == 'Lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                                        <option value="Olahraga" {{ old('category', $news->category) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Gambar Berita</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                           id="image" name="image" accept="image/*">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    
                                    @if($news->image_url)
                                        <div class="mt-2">
                                            <small class="text-muted">Gambar saat ini:</small><br>
                                            <img src="{{ $news->image_url }}" alt="Current image" class="img-thumbnail" style="max-width: 200px;">
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" 
                                               id="is_published" name="is_published" value="1" 
                                               {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">
                                            Publikasikan Berita
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-save me-1"></i>Update Berita
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary w-100">
                                                <i class="fas fa-times me-1"></i>Batal
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Simple rich text editor (you can replace with CKEditor or TinyMCE)
    document.addEventListener('DOMContentLoaded', function() {
        const contentTextarea = document.getElementById('content');
        
        // Add some basic formatting buttons
        const toolbar = document.createElement('div');
        toolbar.className = 'btn-toolbar mb-2';
        toolbar.innerHTML = `
            <div class="btn-group me-2" role="group">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="formatText('bold')">
                    <i class="fas fa-bold"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="formatText('italic')">
                    <i class="fas fa-italic"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="formatText('underline')">
                    <i class="fas fa-underline"></i>
                </button>
            </div>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertTag('<p>', '</p>')">
                    Paragraf
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertTag('<h3>', '</h3>')">
                    Heading
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="insertTag('<ul><li>', '</li></ul>')">
                    List
                </button>
            </div>
        `;
        
        contentTextarea.parentNode.insertBefore(toolbar, contentTextarea);
    });

    function formatText(command) {
        const textarea = document.getElementById('content');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        
        let formattedText = '';
        switch(command) {
            case 'bold':
                formattedText = `<strong>${selectedText}</strong>`;
                break;
            case 'italic':
                formattedText = `<em>${selectedText}</em>`;
                break;
            case 'underline':
                formattedText = `<u>${selectedText}</u>`;
                break;
        }
        
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
    }

    function insertTag(startTag, endTag) {
        const textarea = document.getElementById('content');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        
        const formattedText = startTag + selectedText + endTag;
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
    }
</script>
@endpush


















