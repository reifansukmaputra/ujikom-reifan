@extends('admin.layout')

@section('title', 'Detail Pengguna - Admin Panel')

@section('page-title', 'Detail Pengguna')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.users.index') }}">Kelola Pengguna</a>
</li>
<li class="breadcrumb-item active">Detail Pengguna</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>
                        Detail Pengguna
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>
                            Edit
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Avatar Section -->
                    <div class="col-md-4 text-center mb-4">
                        <div class="user-avatar mb-3">
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" 
                                     alt="{{ $user->name }}" 
                                     class="rounded-circle mx-auto" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-user fa-4x"></i>
                                </div>
                            @endif
                        </div>
                        <h4 class="mb-1">{{ $user->name }}</h4>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'primary' : 'secondary' }} fs-6">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <!-- User Details -->
                    <div class="col-md-8">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Informasi Dasar
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-semibold" style="width: 30%;">
                                                <i class="fas fa-user me-2 text-muted"></i>
                                                Nama Lengkap
                                            </td>
                                            <td>{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">
                                                <i class="fas fa-envelope me-2 text-muted"></i>
                                                Email
                                            </td>
                                            <td>
                                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                                    {{ $user->email }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">
                                                <i class="fas fa-user-tag me-2 text-muted"></i>
                                                Role
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">
                                                <i class="fas fa-calendar-plus me-2 text-muted"></i>
                                                Tanggal Dibuat
                                            </td>
                                            <td>{{ $user->created_at->format('d F Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">
                                                <i class="fas fa-clock me-2 text-muted"></i>
                                                Terakhir Update
                                            </td>
                                            <td>{{ $user->updated_at->format('d F Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Account Status -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    Status Akun
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                                            <div>
                                                <div class="fw-semibold">Status</div>
                                                <small class="text-muted">Aktif</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            @if($user->email_verified_at)
                                                <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                                                <div>
                                                    <div class="fw-semibold">Verifikasi Email</div>
                                                    <small class="text-muted">Terverifikasi</small>
                                                </div>
                                            @else
                                                <div class="bg-warning rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                                                <div>
                                                    <div class="fw-semibold">Verifikasi Email</div>
                                                    <small class="text-muted">Belum Terverifikasi</small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Info -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-lock me-2"></i>
                                    Informasi Keamanan
                                </h6>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Password terakhir diubah pada: {{ $user->created_at->format('d F Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="border-top pt-4 mt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Dibuat {{ $user->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>
                                Edit Pengguna
                            </a>
                            @if($user->role !== 'admin' || User::where('role', 'admin')->count() > 1)
                                @if($user->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash me-2"></i>
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection








