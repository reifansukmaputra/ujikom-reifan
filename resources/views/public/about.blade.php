@extends('public.layout')

@section('title', 'Tentang Kami - Galeri Sekolah')
@section('description', 'Pelajari lebih lanjut tentang sekolah kami dan visi misi pendidikan yang kami jalankan.')

@section('content')
<!-- Page Header -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-5 fw-bold">Tentang Kami</h1>
                <p class="lead text-muted">Mengenal lebih dekat sekolah kami</p>
            </div>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h3 mb-4">Selamat Datang di Sekolah Kami</h2>
                        <p class="lead">
                            Kami adalah institusi pendidikan yang berkomitmen untuk memberikan pendidikan berkualitas tinggi 
                            dan menciptakan lingkungan belajar yang kondusif bagi semua siswa.
                        </p>
                        
                        <h3 class="h4 mt-5 mb-3">Visi</h3>
                        <p>
                            Menjadi sekolah unggulan yang menghasilkan generasi berkarakter, berprestasi, dan siap menghadapi 
                            tantangan masa depan dengan landasan nilai-nilai luhur.
                        </p>
                        
                        <h3 class="h4 mt-5 mb-3">Misi</h3>
                        <ul>
                            <li>Menyelenggarakan pendidikan yang berkualitas tinggi dengan kurikulum yang relevan</li>
                            <li>Mengembangkan karakter siswa melalui pembinaan akhlak dan moral</li>
                            <li>Menyediakan fasilitas pembelajaran yang memadai dan modern</li>
                            <li>Membina kerjasama yang baik dengan orang tua dan masyarakat</li>
                            <li>Mengembangkan potensi siswa dalam berbagai bidang akademik dan non-akademik</li>
                        </ul>
                        
                        <h3 class="h4 mt-5 mb-3">Sejarah Singkat</h3>
                        <p>
                            Sekolah kami didirikan dengan tujuan mulia untuk memberikan pendidikan terbaik bagi generasi muda. 
                            Sejak berdiri, kami telah berhasil mencetak banyak alumni yang berprestasi di berbagai bidang.
                        </p>
                        
                        <h3 class="h4 mt-5 mb-3">Program Unggulan</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-graduation-cap text-primary me-3 mt-1"></i>
                                    <div>
                                        <h5>Program Akademik</h5>
                                        <p class="text-muted mb-0">Kurikulum terpadu dengan metode pembelajaran modern</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-palette text-primary me-3 mt-1"></i>
                                    <div>
                                        <h5>Program Seni & Budaya</h5>
                                        <p class="text-muted mb-0">Pengembangan bakat seni dan budaya lokal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-running text-primary me-3 mt-1"></i>
                                    <div>
                                        <h5>Program Olahraga</h5>
                                        <p class="text-muted mb-0">Pembinaan prestasi dalam berbagai cabang olahraga</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-users text-primary me-3 mt-1"></i>
                                    <div>
                                        <h5>Program Kepemimpinan</h5>
                                        <p class="text-muted mb-0">Pengembangan jiwa kepemimpinan dan organisasi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h3 class="h4 mt-5 mb-3">Fasilitas</h3>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-book fa-2x text-primary mb-2"></i>
                                    <h6>Perpustakaan</h6>
                                    <p class="text-muted small">Koleksi buku lengkap dan ruang baca nyaman</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-flask fa-2x text-primary mb-2"></i>
                                    <h6>Laboratorium</h6>
                                    <p class="text-muted small">Lab sains dengan peralatan modern</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-laptop fa-2x text-primary mb-2"></i>
                                    <h6>Lab Komputer</h6>
                                    <p class="text-muted small">Teknologi informasi terkini</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-futbol fa-2x text-primary mb-2"></i>
                                    <h6>Lapangan Olahraga</h6>
                                    <p class="text-muted small">Fasilitas olahraga lengkap</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-music fa-2x text-primary mb-2"></i>
                                    <h6>Ruang Seni</h6>
                                    <p class="text-muted small">Studio musik dan seni rupa</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-utensils fa-2x text-primary mb-2"></i>
                                    <h6>Kantin</h6>
                                    <p class="text-muted small">Makanan sehat dan bergizi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Bergabunglah dengan Kami</h2>
        <p class="lead mb-4">Mari bersama-sama membangun generasi yang unggul dan berkarakter.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                <i class="fas fa-envelope me-2"></i>Hubungi Kami
            </a>
            <a href="{{ route('gallery') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-images me-2"></i>Lihat Galeri
            </a>
        </div>
    </div>
</section>
@endsection
