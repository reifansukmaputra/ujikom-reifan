@extends('public.layout')

@section('title', 'Kontak - Galeri Sekolah')
@section('description', 'Hubungi kami untuk informasi lebih lanjut tentang sekolah dan program pendidikan.')

@section('content')
<!-- Page Header -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-5 fw-bold">Hubungi Kami</h1>
                <p class="lead text-muted">Kami siap membantu dan menjawab pertanyaan Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0"><i class="fas fa-envelope me-2"></i>Kirim Pesan</h3>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">No. Telepon</label>
                                    <input type="tel" class="form-control" id="phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <select class="form-select" id="subject">
                                        <option value="">Pilih subjek</option>
                                        <option value="informasi">Informasi Pendaftaran</option>
                                        <option value="program">Program Sekolah</option>
                                        <option value="fasilitas">Fasilitas</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Contact Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Informasi Kontak</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6><i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat</h6>
                            <p class="mb-0">
                                Jl. Pendidikan No. 123<br>
                                Kelurahan Sekolah<br>
                                Kecamatan Pendidikan<br>
                                Kota Jakarta 12345
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-phone text-primary me-2"></i>Telepon</h6>
                            <p class="mb-0">
                                <a href="tel:+62211234567" class="text-decoration-none">(021) 123-4567</a><br>
                                <a href="tel:+62211234568" class="text-decoration-none">(021) 123-4568</a>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-envelope text-primary me-2"></i>Email</h6>
                            <p class="mb-0">
                                <a href="mailto:info@sekolah.com" class="text-decoration-none">info@sekolah.com</a><br>
                                <a href="mailto:admin@sekolah.com" class="text-decoration-none">admin@sekolah.com</a>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <h6><i class="fas fa-clock text-primary me-2"></i>Jam Operasional</h6>
                            <p class="mb-0">
                                Senin - Jumat: 07:00 - 16:00<br>
                                Sabtu: 07:00 - 12:00<br>
                                Minggu: Tutup
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fab fa-facebook me-2"></i>Media Sosial</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="#" class="btn btn-outline-primary">
                                <i class="fab fa-facebook me-2"></i>Facebook
                            </a>
                            <a href="#" class="btn btn-outline-info">
                                <i class="fab fa-twitter me-2"></i>Twitter
                            </a>
                            <a href="#" class="btn btn-outline-success">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp
                            </a>
                            <a href="#" class="btn btn-outline-danger">
                                <i class="fab fa-youtube me-2"></i>YouTube
                            </a>
                            <a href="#" class="btn btn-outline-secondary">
                                <i class="fab fa-instagram me-2"></i>Instagram
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Map -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map me-2"></i>Lokasi</h5>
                    </div>
                    <div class="card-body p-0">
                        <div style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center text-muted">
                                <i class="fas fa-map-marker-alt fa-2x mb-2"></i>
                                <p class="mb-0">Peta Lokasi<br><small>Integrasikan dengan Google Maps</small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-muted">Temukan jawaban untuk pertanyaan umum</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                Bagaimana cara mendaftar ke sekolah ini?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Pendaftaran dapat dilakukan secara online melalui website resmi sekolah atau datang langsung ke kantor administrasi. 
                                Persyaratan pendaftaran meliputi fotokopi akta kelahiran, kartu keluarga, dan foto terbaru.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                Apa saja program unggulan yang ditawarkan?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Sekolah kami menawarkan berbagai program unggulan seperti program akademik terpadu, program seni dan budaya, 
                                program olahraga, dan program kepemimpinan. Setiap program dirancang untuk mengembangkan potensi siswa secara optimal.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                Bagaimana sistem pembelajaran di sekolah ini?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kami menggunakan sistem pembelajaran yang mengintegrasikan teknologi modern dengan metode pembelajaran konvensional. 
                                Siswa akan mendapatkan pengalaman belajar yang interaktif dan menyenangkan.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                Apakah ada program beasiswa yang tersedia?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, kami menyediakan berbagai program beasiswa untuk siswa berprestasi dan siswa yang membutuhkan bantuan finansial. 
                                Informasi lengkap dapat diperoleh di bagian administrasi sekolah.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
// Form submission handling
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Show success message (in real implementation, you would send to server)
    alert('Terima kasih! Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.');
    
    // Reset form
    this.reset();
});
</script>
@endsection
