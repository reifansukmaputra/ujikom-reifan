@extends('admin.layout')

@section('title', 'Analytics')
@section('page-title', 'Analytics')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Analytics</li>
    </ol>
@endsection

@section('content')
<div class="main-content">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div class="stat-number">{{ number_format($stats['totalLikes']) }}</div>
            <div class="stat-label">Total Likes</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-comments"></i></div>
            <div class="stat-number">{{ number_format($stats['totalComments']) }}</div>
            <div class="stat-label">Total Komentar</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-number">{{ number_format($stats['approvedComments']) }}</div>
            <div class="stat-label">Komentar Disetujui</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            <div class="stat-number">{{ number_format($stats['pendingComments']) }}</div>
            <div class="stat-label">Menunggu Persetujuan</div>
        </div>
    </div>

    <!-- Top lists -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-thumbs-up me-2"></i>Top Galeri berdasarkan Like</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-container">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Galeri</th>
                                    <th class="text-end">Likes</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($topLikedGalleries as $g)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ Storage::url($g->image_path) }}" alt="{{ $g->title }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                                            <div>
                                                <div class="fw-semibold">{{ Str::limit($g->title, 40) }}</div>
                                                <small class="text-muted">Kategori: {{ ucfirst($g->category) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold">{{ $g->likes_count }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted p-3">Belum ada data</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-comment-dots me-2"></i>Top Galeri berdasarkan Komentar</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-container">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Galeri</th>
                                    <th class="text-end">Komentar</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($topCommentedGalleries as $g)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ Storage::url($g->image_path) }}" alt="{{ $g->title }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                                            <div>
                                                <div class="fw-semibold">{{ Str::limit($g->title, 40) }}</div>
                                                <small class="text-muted">Kategori: {{ ucfirst($g->category) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold">{{ $g->comments_count }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted p-3">Belum ada data</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="fas fa-comments me-2"></i>Komentar Terbaru</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-container">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Galeri</th>
                            <th>Pengguna</th>
                            <th>Komentar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($recentComments as $c)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ Storage::url($c->gallery->image_path) }}" alt="{{ $c->gallery->title }}" style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                                    <div>
                                        <div class="fw-semibold">{{ Str::limit($c->gallery->title, 36) }}</div>
                                        <small class="text-muted">#{{ $c->gallery->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $c->user_name }}</div>
                                <small class="text-muted">{{ $c->user_email ?: '-' }}</small>
                            </td>
                            <td>{{ Str::limit($c->comment, 80) }}</td>
                            <td>
                                @if($c->is_approved)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $c->created_at->format('d M Y H:i') }}</small></td>
                            <td class="text-end">
                                @if(!$c->is_approved)
                                <form method="POST" action="{{ route('admin.comments.approve', $c) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm" onclick="return confirm('Setujui komentar ini?')">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('admin.comments.delete', $c) }}" class="d-inline" onsubmit="return confirm('Hapus komentar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted p-3">Tidak ada komentar</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-body">
            {{ $recentComments->withQueryString()->links() }}
        </div>
    </div>

    <!-- Recent Likes -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="fas fa-heart me-2"></i>Like Terbaru</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-container">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Galeri</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>IP</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($recentLikes as $l)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ Storage::url($l->gallery->image_path) }}" alt="{{ $l->gallery->title }}" style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                                    <div>
                                        <div class="fw-semibold">{{ Str::limit($l->gallery->title, 36) }}</div>
                                        <small class="text-muted">#{{ $l->gallery->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $l->user_name ?: '-' }}</td>
                            <td>{{ $l->user_email ?: '-' }}</td>
                            <td><code>{{ $l->ip_address }}</code></td>
                            <td><small class="text-muted">{{ $l->created_at->format('d M Y H:i') }}</small></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.likes.delete', $l) }}" class="d-inline" onsubmit="return confirm('Hapus like ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted p-3">Tidak ada like</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-body">
            {{ $recentLikes->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
