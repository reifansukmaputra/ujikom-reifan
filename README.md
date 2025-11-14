# Galeri Sekolah

Aplikasi web galeri sekolah yang memungkinkan admin mengelola foto dan berita, serta pengunjung dapat melihat galeri dan berita tanpa perlu login.

## Fitur

### Untuk Admin (Login Required)
- Dashboard dengan statistik
- Manajemen galeri foto (CRUD)
- Manajemen berita (CRUD)
- Pengaturan profil admin
- Upload foto dengan validasi

### Untuk Pengunjung (No Login Required)
- Beranda dengan foto unggulan dan berita terkini
- Galeri foto dengan pencarian dan filter kategori
- Detail foto dengan informasi lengkap
- Berita dengan pencarian dan filter kategori
- Detail berita dengan konten lengkap
- Halaman tentang sekolah
- Halaman kontak dengan form

## Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Frontend**: Bootstrap 5, Font Awesome
- **Database**: SQLite
- **Storage**: Local file storage

## Instalasi

1. Clone repository ini
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy file environment:
   ```bash
   cp .env.example .env
   ```
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Jalankan migrasi:
   ```bash
   php artisan migrate
   ```
6. Seed data admin:
   ```bash
   php artisan db:seed --class=AdminUserSeeder
   ```
7. Buat symbolic link untuk storage:
   ```bash
   php artisan storage:link
   ```
8. Jalankan server:
   ```bash
   php artisan serve
   ```

## Akses

- **Website Public**: http://localhost:8000
- **Admin Login**: http://localhost:8000/admin/login

### Default Admin Account
- Email: admin@sekolah.com
- Password: password

## Struktur Database

### Users Table
- id, name, email, password, role, avatar, timestamps

### Galleries Table
- id, title, description, image_path, category, views, is_featured, timestamps

### News Table
- id, title, slug, content, image_path, category, is_published, views, timestamps

## Routes

### Public Routes (No Authentication)
- `/` - Beranda
- `/galeri` - Galeri foto
- `/galeri/{gallery}` - Detail foto
- `/berita` - Berita
- `/berita/{news}` - Detail berita
- `/tentang` - Tentang sekolah
- `/kontak` - Kontak

### Admin Routes (Authentication Required)
- `/admin/login` - Login admin
- `/admin/register` - Register admin
- `/admin/dashboard` - Dashboard admin
- `/admin/gallery/*` - CRUD galeri
- `/admin/news/*` - CRUD berita
- `/admin/settings` - Pengaturan

## Fitur Unggulan

1. **Responsive Design**: Tampilan yang optimal di desktop dan mobile
2. **Search & Filter**: Pencarian dan filter berdasarkan kategori
3. **Image Optimization**: Upload dengan validasi format dan ukuran
4. **SEO Friendly**: URL yang SEO-friendly dengan slug
5. **Social Sharing**: Fitur berbagi ke media sosial
6. **View Counter**: Penghitung jumlah dilihat untuk foto dan berita
7. **Featured Content**: Konten unggulan yang ditampilkan di beranda

## Kontribusi

1. Fork repository ini
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## Lisensi

MIT License