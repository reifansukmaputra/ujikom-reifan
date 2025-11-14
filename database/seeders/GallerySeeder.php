<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Upacara Bendera Senin',
                'description' => 'Upacara bendera rutin setiap hari Senin dengan seluruh siswa dan guru.',
                'category' => 'Kegiatan Sekolah',
                'is_featured' => true,
                'views' => rand(50, 200),
            ],
            [
                'title' => 'Lomba Matematika',
                'description' => 'Siswa-siswi berprestasi dalam lomba matematika tingkat kabupaten.',
                'category' => 'Prestasi',
                'is_featured' => true,
                'views' => rand(30, 150),
            ],
            [
                'title' => 'Kegiatan Pramuka',
                'description' => 'Aktivitas pramuka di lapangan sekolah dengan berbagai permainan edukatif.',
                'category' => 'Ekstrakurikuler',
                'is_featured' => false,
                'views' => rand(20, 100),
            ],
            [
                'title' => 'Perpustakaan Sekolah',
                'description' => 'Ruang perpustakaan yang nyaman untuk membaca dan belajar.',
                'category' => 'Fasilitas',
                'is_featured' => false,
                'views' => rand(15, 80),
            ],
            [
                'title' => 'Laboratorium Komputer',
                'description' => 'Laboratorium komputer dengan fasilitas modern untuk pembelajaran IT.',
                'category' => 'Fasilitas',
                'is_featured' => true,
                'views' => rand(40, 120),
            ],
            [
                'title' => 'Kegiatan Seni Rupa',
                'description' => 'Siswa-siswi menampilkan karya seni rupa yang kreatif dan menarik.',
                'category' => 'Seni & Budaya',
                'is_featured' => false,
                'views' => rand(25, 90),
            ],
            [
                'title' => 'Olahraga Basket',
                'description' => 'Tim basket sekolah dalam latihan rutin untuk persiapan turnamen.',
                'category' => 'Olahraga',
                'is_featured' => false,
                'views' => rand(30, 110),
            ],
            [
                'title' => 'Kegiatan Gotong Royong',
                'description' => 'Kegiatan bersih-bersih lingkungan sekolah bersama siswa dan guru.',
                'category' => 'Kegiatan Sekolah',
                'is_featured' => false,
                'views' => rand(20, 70),
            ],
            [
                'title' => 'Pentas Seni',
                'description' => 'Pentas seni tahunan dengan berbagai pertunjukan menarik dari siswa.',
                'category' => 'Seni & Budaya',
                'is_featured' => true,
                'views' => rand(60, 180),
            ],
            [
                'title' => 'Kelas Bahasa Inggris',
                'description' => 'Pembelajaran bahasa Inggris dengan metode yang menyenangkan.',
                'category' => 'Pembelajaran',
                'is_featured' => false,
                'views' => rand(15, 60),
            ],
            [
                'title' => 'Kantin Sekolah',
                'description' => 'Kantin sekolah yang bersih dan menyediakan makanan sehat.',
                'category' => 'Fasilitas',
                'is_featured' => false,
                'views' => rand(10, 50),
            ],
            [
                'title' => 'Kegiatan Outbound',
                'description' => 'Kegiatan outbound untuk melatih kerjasama dan leadership siswa.',
                'category' => 'Kegiatan Sekolah',
                'is_featured' => true,
                'views' => rand(45, 160),
            ],
            [
                'title' => 'Lomba Cerdas Cermat',
                'description' => 'Tim cerdas cermat sekolah berhasil meraih juara pertama.',
                'category' => 'Prestasi',
                'is_featured' => false,
                'views' => rand(35, 130),
            ],
            [
                'title' => 'Kegiatan Menanam Pohon',
                'description' => 'Program penghijauan sekolah dengan menanam pohon bersama.',
                'category' => 'Lingkungan',
                'is_featured' => false,
                'views' => rand(25, 85),
            ],
            [
                'title' => 'Workshop Kreativitas',
                'description' => 'Workshop untuk mengembangkan kreativitas siswa dalam berbagai bidang.',
                'category' => 'Pembelajaran',
                'is_featured' => true,
                'views' => rand(40, 140),
            ],
        ];

        foreach ($galleries as $galleryData) {
            // Create a placeholder image path (you can replace this with actual images later)
            $imagePath = 'gallery/sample-' . strtolower(str_replace(' ', '-', $galleryData['title'])) . '.jpg';
            
            Gallery::create([
                'title' => $galleryData['title'],
                'description' => $galleryData['description'],
                'image_path' => $imagePath,
                'category' => $galleryData['category'],
                'is_featured' => $galleryData['is_featured'],
                'views' => $galleryData['views'],
            ]);
        }
    }
}


















