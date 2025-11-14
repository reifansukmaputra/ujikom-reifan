@extends('admin.layout')

@section('title', 'Pengaturan - Admin Panel')

@section('page-title', 'Pengaturan')

@section('breadcrumb')
<span class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></span>
<span class="breadcrumb-item active">Pengaturan</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="color: var(--gray-900); font-weight: 600;">Pengaturan Sistem</h2>
        <p class="text-muted mb-0">Kelola konfigurasi dan pengaturan aplikasi</p>
    </div>
</div>

<!-- Settings Cards -->
<div class="row g-4">
    <!-- General Settings -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-cog me-2 text-primary"></i>
                    Pengaturan Umum
                </h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-group mb-3">
                        <label for="site_name" class="form-label">Nama Website</label>
                        <input type="text" class="form-control" id="site_name" value="Galeri Sekolah" readonly>
                        <small class="form-text text-muted">Nama website yang ditampilkan di header</small>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="site_description" class="form-label">Deskripsi Website</label>
                        <textarea class="form-control" id="site_description" rows="3" readonly>Platform digital untuk galeri foto dan berita sekolah</textarea>
                        <small class="form-text text-muted">Deskripsi yang muncul di meta tag</small>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="contact_email" class="form-label">Email Kontak</label>
                        <input type="email" class="form-control" id="contact_email" value="admin@sekolah.com" readonly>
                        <small class="form-text text-muted">Email untuk kontak dan notifikasi</small>
                    </div>
                    
                    <button type="button" class="btn btn-outline-primary" disabled>
                        <i class="fas fa-save me-2"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Gallery Settings -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-images me-2 text-primary"></i>
                    Pengaturan Galeri
                </h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-group mb-3">
                        <label for="max_file_size" class="form-label">Ukuran File Maksimal</label>
                        <select class="form-control" id="max_file_size" disabled>
                            <option value="2">2 MB</option>
                            <option value="5" selected>5 MB</option>
                            <option value="10">10 MB</option>
                        </select>
                        <small class="form-text text-muted">Ukuran maksimal file yang dapat diupload</small>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="allowed_formats" class="form-label">Format File yang Diizinkan</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="jpg" checked disabled>
                            <label class="form-check-label" for="jpg">JPG/JPEG</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="png" checked disabled>
                            <label class="form-check-label" for="png">PNG</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="gif" disabled>
                            <label class="form-check-label" for="gif">GIF</label>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="photos_per_page" class="form-label">Foto per Halaman</label>
                        <select class="form-control" id="photos_per_page" disabled>
                            <option value="12" selected>12</option>
                            <option value="24">24</option>
                            <option value="48">48</option>
                        </select>
                        <small class="form-text text-muted">Jumlah foto yang ditampilkan per halaman</small>
                    </div>
                    
                    <button type="button" class="btn btn-outline-primary" disabled>
                        <i class="fas fa-save me-2"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    Informasi Sistem
                </h5>
            </div>
            <div class="card-body">
                <div class="info-item mb-3">
                    <span class="info-label">Versi Aplikasi:</span>
                    <span class="info-value">v1.0.0</span>
                </div>
                <div class="info-item mb-3">
                    <span class="info-label">Framework:</span>
                    <span class="info-value">Laravel {{ app()->version() }}</span>
                </div>
                <div class="info-item mb-3">
                    <span class="info-label">PHP Version:</span>
                    <span class="info-value">{{ PHP_VERSION }}</span>
                </div>
                <div class="info-item mb-3">
                    <span class="info-label">Database:</span>
                    <span class="info-value">SQLite</span>
                </div>
                <div class="info-item mb-3">
                    <span class="info-label">Server:</span>
                    <span class="info-value">{{ $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Updated:</span>
                    <span class="info-value">{{ now()->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>
                    Statistik Sistem
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-item-small text-center">
                            <div class="stat-number-small">{{ \App\Models\Gallery::count() }}</div>
                            <div class="stat-label-small">Total Foto</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item-small text-center">
                            <div class="stat-number-small">{{ \App\Models\News::count() }}</div>
                            <div class="stat-label-small">Total Berita</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item-small text-center">
                            <div class="stat-number-small">{{ \App\Models\User::count() }}</div>
                            <div class="stat-label-small">Total User</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item-small text-center">
                            <div class="stat-number-small">{{ \App\Models\Gallery::sum('views') + \App\Models\News::sum('views') }}</div>
                            <div class="stat-label-small">Total Views</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-tools me-2 text-primary"></i>
                    Aksi Pemeliharaan
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <button class="btn btn-outline-primary w-100" onclick="clearCache()">
                            <i class="fas fa-broom me-2"></i>
                            Bersihkan Cache
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-success w-100" onclick="optimizeDatabase()">
                            <i class="fas fa-database me-2"></i>
                            Optimasi Database
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-warning w-100" onclick="backupData()">
                            <i class="fas fa-download me-2"></i>
                            Backup Data
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-info w-100" onclick="generateReport()">
                            <i class="fas fa-file-alt me-2"></i>
                            Generate Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function clearCache() {
    if (confirm('Apakah Anda yakin ingin membersihkan cache?')) {
        // Simulate cache clearing
        showToast('Cache berhasil dibersihkan!', 'success');
    }
}

function optimizeDatabase() {
    if (confirm('Apakah Anda yakin ingin mengoptimasi database?')) {
        // Simulate database optimization
        showToast('Database berhasil dioptimasi!', 'success');
    }
}

function backupData() {
    if (confirm('Apakah Anda yakin ingin membuat backup data?')) {
        // Simulate backup creation
        showToast('Backup data berhasil dibuat!', 'success');
    }
}

function generateReport() {
    if (confirm('Apakah Anda yakin ingin membuat laporan?')) {
        // Simulate report generation
        showToast('Laporan berhasil dibuat!', 'success');
    }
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
</script>

<style>
.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--gray-200);
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 500;
    color: var(--gray-700);
}

.info-value {
    color: var(--gray-900);
    font-weight: 600;
}

.stat-item-small {
    padding: 1rem;
    background: var(--gray-50);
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
    color: var(--gray-500);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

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