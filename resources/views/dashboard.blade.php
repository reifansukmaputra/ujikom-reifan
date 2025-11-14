@extends('public.layout')

@section('title', 'Dashboard Pengguna')

@section('content')
<section class="content-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="me-3" style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, var(--primary-color), var(--accent-color));color:white;font-weight:700;">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="mb-0">Halo, {{ auth()->user()->name ?? 'Pengguna' }}</h4>
                                <small class="text-muted">Selamat datang di dashboard pengguna</small>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="card p-3">
                                    <div class="text-muted small">Email</div>
                                    <div class="fw-semibold">{{ auth()->user()->email ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card p-3">
                                    <div class="text-muted small">Bergabung</div>
                                    <div class="fw-semibold">{{ optional(auth()->user()->created_at)->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card p-3">
                                    <div class="text-muted small">Aksi Cepat</div>
                                    <div class="d-flex gap-2 flex-wrap mt-2">
                                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">Edit Profil</a>
                                        <a href="{{ route('gallery') }}" class="btn btn-primary">Lihat Galeri</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
@endsection

