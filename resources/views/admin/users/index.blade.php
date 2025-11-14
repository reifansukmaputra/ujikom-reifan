@extends('admin.layout')

@section('title', 'Kelola Pengguna - Admin Panel')

@section('page-title', 'Kelola Pengguna')

@section('breadcrumb')
<span class="breadcrumb-item active">Kelola Pengguna</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Kelola Pengguna</h2>
        <p class="text-muted mb-0">Kelola semua pengguna sistem</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Tambah Pengguna
    </a>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Avatar</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                @if($user->avatar)
                                    <img src="{{ Storage::url($user->avatar) }}" 
                                         alt="{{ $user->name }}" 
                                         class="rounded-circle" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $user->name }}</div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="btn btn-sm btn-outline-warning" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Hapus"
                                                {{ $user->role === 'admin' && \App\Models\User::where('role', 'admin')->count() <= 1 ? 'disabled' : '' }}>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada pengguna</h5>
                <p class="text-muted">Mulai dengan menambahkan pengguna pertama</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Pengguna Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
/* Perbaikan kontras untuk tabel pengguna */
.table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.table thead th {
    background: #2c3e50 !important;
    color: white !important;
    font-weight: 600;
    padding: 1rem;
    border: none;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    background: white;
    color: #2c3e50 !important;
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
    font-weight: 500;
    vertical-align: middle;
}

.table tbody tr:hover {
    background: #f8f9fa !important;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Perbaikan badge role */
.badge {
    font-weight: 600;
    padding: 0.5rem 0.75rem;
    font-size: 0.8rem;
    border-radius: 20px;
}

.badge.bg-primary {
    background: #3498db !important;
    color: white !important;
}

.badge.bg-secondary {
    background: #95a5a6 !important;
    color: white !important;
}

/* Perbaikan tombol aksi */
.btn-group .btn {
    border-radius: 6px;
    margin: 0 2px;
    font-weight: 500;
}

.btn-outline-info {
    border-color: #3498db;
    color: #3498db;
}

.btn-outline-info:hover {
    background: #3498db;
    color: white;
}

.btn-outline-warning {
    border-color: #f39c12;
    color: #f39c12;
}

.btn-outline-warning:hover {
    background: #f39c12;
    color: white;
}

.btn-outline-danger {
    border-color: #e74c3c;
    color: #e74c3c;
}

.btn-outline-danger:hover {
    background: #e74c3c;
    color: white;
}

/* Perbaikan avatar */
.rounded-circle {
    border: 2px solid #e9ecef;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Perbaikan header */
h2 {
    color: #2c3e50 !important;
    font-weight: 700;
    font-size: 1.8rem;
}

.text-muted {
    color: #7f8c8d !important;
    font-weight: 500;
}

/* Perbaikan tombol utama */
.btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2980b9, #1f618d);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(52, 152, 219, 0.4);
}

/* Perbaikan alert */
.alert-success {
    background: #d5f4e6;
    color: #27ae60;
    border: 1px solid #27ae60;
    border-radius: 8px;
    font-weight: 500;
}

/* Perbaikan card */
.card {
    border: none;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
}

.card-body {
    padding: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .btn-group .btn {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
    }
}
</style>
@endsection

