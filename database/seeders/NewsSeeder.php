<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $news = [
            [
                'title' => 'Siswa SMP Juara 1 Lomba Matematika Tingkat Kabupaten',
                'content' => '<p>Kami bangga mengumumkan bahwa siswa kami, <strong>Ahmad Rizki</strong> dari kelas 9A berhasil meraih juara pertama dalam Lomba Matematika Tingkat Kabupaten yang diselenggarakan pada tanggal 15 September 2024.</p>

<p>Ahmad menunjukkan kemampuan matematika yang luar biasa dengan menyelesaikan semua soal dengan sempurna dalam waktu yang sangat singkat. Prestasi ini tidak lepas dari dukungan guru-guru matematika yang telah membimbing dengan tekun.</p>

<p>"Ini adalah prestasi yang membanggakan bagi sekolah kami. Ahmad telah menunjukkan dedikasi dan kerja keras yang luar biasa," kata Kepala Sekolah, Bapak Dr. Suryadi, M.Pd.</p>

<p>Kami mengucapkan selamat kepada Ahmad dan berharap prestasi ini dapat memotivasi siswa-siswa lain untuk terus berprestasi di bidang akademik.</p>',
                'category' => 'Prestasi',
                'is_published' => true,
                'views' => rand(100, 300),
            ],
            [
                'title' => 'Kegiatan Pentas Seni Tahun Ajaran 2024/2025',
                'content' => '<p>Pentas Seni tahunan sekolah akan diselenggarakan pada tanggal <strong>25 Oktober 2024</strong> di aula sekolah. Acara ini akan menampilkan berbagai pertunjukan menarik dari siswa-siswi mulai dari kelas 7 hingga kelas 9.</p>

<p>Berbagai kategori yang akan ditampilkan meliputi:</p>
<ul>
<li>Tari Tradisional</li>
<li>Modern Dance</li>
<li>Vokal Solo dan Grup</li>
<li>Drama/Musikal</li>
<li>Pameran Seni Rupa</li>
</ul>

<p>Pentas Seni ini merupakan wadah untuk mengembangkan bakat dan kreativitas siswa di bidang seni. Selain itu, acara ini juga bertujuan untuk mempererat tali persaudaraan antar siswa dan guru.</p>

<p>Tiket masuk gratis untuk seluruh warga sekolah. Kami mengundang orang tua siswa untuk hadir dan mendukung putra-putri mereka.</p>',
                'category' => 'Kegiatan',
                'is_published' => true,
                'views' => rand(80, 250),
            ],
            [
                'title' => 'Pembukaan Perpustakaan Digital Modern',
                'content' => '<p>Sekolah kami dengan bangga mengumumkan pembukaan <strong>Perpustakaan Digital Modern</strong> yang dilengkapi dengan teknologi terkini untuk mendukung pembelajaran siswa.</p>

<p>Fasilitas baru ini menyediakan:</p>
<ul>
<li>Koleksi buku digital lebih dari 10.000 judul</li>
<li>Komputer dengan akses internet cepat</li>
<li>Ruang baca yang nyaman dan modern</li>
<li>E-book reader untuk membaca buku digital</li>
<li>Area diskusi kelompok</li>
</ul>

<p>Perpustakaan digital ini diharapkan dapat meningkatkan minat baca siswa dan memberikan akses yang lebih mudah terhadap berbagai sumber pembelajaran.</p>

<p>"Dengan perpustakaan digital ini, siswa dapat mengakses berbagai sumber belajar dengan mudah dan efisien," ujar Kepala Perpustakaan, Ibu Siti Nurhaliza, S.Pd.</p>',
                'category' => 'Fasilitas',
                'is_published' => true,
                'views' => rand(60, 200),
            ],
            [
                'title' => 'Program Beasiswa untuk Siswa Berprestasi',
                'content' => '<p>Sekolah membuka program beasiswa untuk siswa-siswi yang berprestasi akademik maupun non-akademik. Program ini bertujuan untuk memberikan kesempatan yang sama bagi semua siswa untuk mengembangkan potensi mereka.</p>

<p>Kriteria penerima beasiswa:</p>
<ul>
<li>Memiliki nilai rata-rata minimal 8.0</li>
<li>Aktif dalam kegiatan ekstrakurikuler</li>
<li>Memiliki prestasi di bidang akademik atau non-akademik</li>
<li>Memiliki sikap dan perilaku yang baik</li>
</ul>

<p>Beasiswa yang diberikan meliputi:</p>
<ul>
<li>Beasiswa penuh (100% SPP)</li>
<li>Beasiswa sebagian (50% SPP)</li>
<li>Beasiswa prestasi khusus</li>
</ul>

<p>Pendaftaran beasiswa dibuka mulai tanggal 1 November 2024. Informasi lebih lengkap dapat diperoleh di kantor sekolah atau melalui website resmi sekolah.</p>',
                'category' => 'Informasi',
                'is_published' => true,
                'views' => rand(120, 350),
            ],
            [
                'title' => 'Kegiatan Outbound untuk Meningkatkan Kerjasama Tim',
                'content' => '<p>Pada tanggal 12 September 2024, siswa-siswi kelas 8 mengikuti kegiatan outbound di Taman Wisata Alam. Kegiatan ini bertujuan untuk meningkatkan kerjasama tim, leadership, dan komunikasi antar siswa.</p>

<p>Berbagai aktivitas yang dilakukan meliputi:</p>
<ul>
<li>High Rope Course</li>
<li>Team Building Games</li>
<li>Problem Solving Challenges</li>
<li>Trust Building Activities</li>
</ul>

<p>Kegiatan outbound ini sangat bermanfaat untuk mengembangkan soft skills siswa yang penting untuk masa depan mereka. Siswa belajar untuk bekerja sama, memecahkan masalah, dan saling percaya.</p>

<p>"Kegiatan ini sangat menyenangkan dan memberikan pengalaman berharga bagi siswa. Mereka belajar banyak tentang pentingnya kerjasama dan komunikasi," kata Wali Kelas 8A, Bapak Budi Santoso, S.Pd.</p>',
                'category' => 'Kegiatan',
                'is_published' => true,
                'views' => rand(70, 180),
            ],
            [
                'title' => 'Workshop Teknologi Informasi untuk Guru',
                'content' => '<p>Dalam rangka meningkatkan kompetensi guru dalam penggunaan teknologi informasi, sekolah menyelenggarakan workshop IT untuk seluruh guru pada tanggal 20 September 2024.</p>

<p>Workshop ini membahas berbagai topik penting:</p>
<ul>
<li>Penggunaan aplikasi pembelajaran online</li>
<li>Pembuatan media pembelajaran digital</li>
<li>Manajemen kelas virtual</li>
<li>Keamanan informasi dan privasi</li>
</ul>

<p>Workshop ini diharapkan dapat meningkatkan kualitas pembelajaran dan mempersiapkan guru untuk menghadapi era digital dalam pendidikan.</p>

<p>"Teknologi informasi adalah alat yang sangat penting dalam pendidikan modern. Guru harus mampu menggunakannya dengan baik untuk memberikan pembelajaran yang efektif," kata Kepala Sekolah.</p>',
                'category' => 'Pendidikan',
                'is_published' => true,
                'views' => rand(40, 120),
            ],
            [
                'title' => 'Program Penghijauan Sekolah',
                'content' => '<p>Sekolah meluncurkan program penghijauan yang melibatkan seluruh warga sekolah. Program ini bertujuan untuk menciptakan lingkungan sekolah yang hijau, asri, dan ramah lingkungan.</p>

<p>Kegiatan yang dilakukan meliputi:</p>
<ul>
<li>Penanaman pohon di area sekolah</li>
<li>Pembuatan taman mini di setiap kelas</li>
<li>Program daur ulang sampah</li>
<li>Edukasi lingkungan hidup</li>
</ul>

<p>Program ini tidak hanya bertujuan untuk mempercantik lingkungan sekolah, tetapi juga untuk menanamkan kesadaran lingkungan pada siswa sejak dini.</p>

<p>"Kami berharap program ini dapat menciptakan lingkungan belajar yang nyaman dan sehat, serta menanamkan nilai-nilai cinta lingkungan pada siswa," ujar Koordinator Program Lingkungan, Ibu Dewi Sartika, S.Pd.</p>',
                'category' => 'Lingkungan',
                'is_published' => true,
                'views' => rand(50, 150),
            ],
            [
                'title' => 'Prestasi Tim Basket Putra di Turnamen Antar Sekolah',
                'content' => '<p>Tim basket putra sekolah kami berhasil meraih juara kedua dalam Turnamen Basket Antar Sekolah SMP se-Kabupaten yang diselenggarakan pada tanggal 8 September 2024.</p>

<p>Tim yang terdiri dari siswa kelas 8 dan 9 ini menunjukkan performa yang luar biasa dengan permainan yang solid dan strategi yang matang. Kapten tim, <strong>Rizki Pratama</strong> dari kelas 9B, berhasil mencetak 25 poin dalam pertandingan final.</p>

<p>"Kami sangat bangga dengan prestasi tim basket kami. Mereka telah menunjukkan dedikasi dan kerja keras yang luar biasa dalam latihan dan pertandingan," kata Pelatih Basket, Bapak Agus Supriyadi, S.Pd.</p>

<p>Prestasi ini merupakan hasil dari latihan rutin yang dilakukan setiap hari setelah jam sekolah. Tim basket sekolah telah menjadi salah satu tim yang disegani di tingkat kabupaten.</p>',
                'category' => 'Olahraga',
                'is_published' => true,
                'views' => rand(90, 220),
            ],
        ];

        foreach ($news as $newsData) {
            News::create([
                'title' => $newsData['title'],
                'content' => $newsData['content'],
                'category' => $newsData['category'],
                'is_published' => $newsData['is_published'],
                'views' => $newsData['views'],
            ]);
        }
    }
}


















