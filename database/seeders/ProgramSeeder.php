<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Program::insert([
            // Program Pendidikan
            [
                'title' => 'Kurikulum Merdeka',
                'kategori' => 'Pendidikan',
                'description' => 'Program pembelajaran yang mengutamakan kebebasan belajar siswa dengan fokus pada kompetensi inti.',
                'deskripsi_panjang' => 'Kurikulum Merdeka adalah inovasi pembelajaran yang memberikan kesempatan kepada siswa untuk belajar sesuai dengan kecepatan dan gaya belajar mereka. Program ini menekankan pengembangan karakter, kreativitas, dan pemikiran kritis melalui proyek-proyek nyata dan kolaboratif yang relevan dengan kehidupan sehari-hari.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Program Bahasa Internasional',
                'kategori' => 'Pendidikan',
                'description' => 'Pembelajaran bahasa Inggris dan Mandarin dengan metode komunikatif interaktif untuk meningkatkan kemampuan global siswa.',
                'deskripsi_panjang' => 'Kami menyediakan program pembelajaran bahasa yang komprehensif dengan native speaker dan kurikulum internasional. Siswa akan menguasai empat keterampilan bahasa (mendengarkan, berbicara, membaca, dan menulis) melalui aktivitas yang menyenangkan dan menantang, serta persiapan sertifikasi internasional.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pembelajaran Sains Terpadu',
                'kategori' => 'Pendidikan',
                'description' => 'Program IPA yang menggabungkan Biologi, Kimia, dan Fisika dengan pendekatan eksperimental dan diskusi mendalam.',
                'deskripsi_panjang' => 'Siswa akan belajar sains melalui praktikum laboratorium, observasi lapangan, dan diskusi Socratic. Program ini dirancang untuk membangun pemahaman konseptual yang kuat dan kemampuan berpikir ilmiah, serta mengaitkan sains dengan masalah-masalah nyata di masyarakat.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Program Literasi dan Numerasi',
                'kategori' => 'Pendidikan',
                'description' => 'Program penguatan kemampuan membaca, menulis, dan berhitung melalui strategi pembelajaran yang terukur dan individual.',
                'deskripsi_panjang' => 'Program ini fokus pada peningkatan kemampuan dasar dalam literasi (membaca dan menulis) dan numerasi (berhitung) dengan pendekatan yang disesuaikan dengan kebutuhan individual siswa. Hasil pembelajaran dimonitor secara berkala melalui asesmen formatif dan sumatif.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pembelajaran Kewirausahaan',
                'kategori' => 'Pendidikan',
                'description' => 'Program yang mengajarkan nilai-nilai wirausaha, kelayakan bisnis, dan pengembangan ide bisnis di era digital.',
                'deskripsi_panjang' => 'Siswa akan mempelajari prinsip-prinsip bisnis, membuat rencana bisnis, dan meluncurkan usaha kecil melalui proyek nyata. Program ini melibatkan mentor dari dunia bisnis dan mencakup pembelajaran tentang pemasaran digital, keuangan dasar, dan pengembangan produk.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Layanan Sekolah
            [
                'title' => 'Bimbingan Karir dan Akademik',
                'kategori' => 'Layanan Bimbingan',
                'description' => 'Layanan konseling untuk membantu siswa dalam perencanaan karir dan penyelesaian masalah akademik dari konselor berpengalaman.',
                'deskripsi_panjang' => 'Tim konselor kami siap memberikan bimbingan individual dan kelompok untuk membantu siswa menemukan minat dan bakat, perencanaan akademis, dan persiapan lanjut ke jenjang pendidikan lebih tinggi. Layanan ini juga mencakup intervensi untuk masalah belajar dan pengembangan soft skills.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Fasilitas Perpustakaan Digital',
                'kategori' => 'Layanan Umum',
                'description' => 'Akses ke koleksi digital berupa e-book, jurnal, dan database pembelajaran yang mendukung penelitian dan belajar mandiri siswa.',
                'deskripsi_panjang' => 'Perpustakaan kami dilengkapi dengan koleksi buku fisik yang luas dan platform digital yang dapat diakses 24/7. Siswa dapat mengakses e-learning resources, jurnal ilmiah, dan berbagai materi pembelajaran dari berbagai disiplin ilmu untuk mendukung proses belajar mereka.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Program Kesehatan dan Wellness',
                'kategori' => 'Layanan Umum',
                'description' => 'Layanan kesehatan fisik dan mental termasuk pemeriksaan kesehatan rutin, vaksinasi, dan program wellness untuk siswa.',
                'deskripsi_panjang' => 'Sekolah menyediakan klinik kesehatan dengan perawat dan dokter, serta program promosi kesehatan mental melalui workshop dan konseling. Kami juga menyelenggarakan kegiatan olahraga, yoga, dan program nutrisi untuk mendukung gaya hidup sehat siswa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Sistem Transportasi Sekolah',
                'kategori' => 'Layanan Umum',
                'description' => 'Layanan transportasi aman dengan armada bus modern yang melayani berbagai rute di kota untuk kenyamanan siswa.',
                'deskripsi_panjang' => 'Sekolah menyediakan sistem transportasi terintegrasi dengan aplikasi mobile untuk memantau lokasi bus, jadwal, dan keselamatan pengemudi. Armada kami dilengkapi dengan GPS, CCTV, dan sistem pendingin untuk memberikan kenyamanan maksimal kepada siswa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Program Asrama dan Boarding School',
                'kategori' => 'Layanan Umum',
                'description' => 'Fasilitas asrama modern dengan pengawasan 24 jam yang mendukung perkembangan akademis dan karakter siswa yang tinggal di asrama.',
                'deskripsi_panjang' => 'Asrama kami menyediakan lingkungan yang kondusif untuk belajar dengan program kegiatan malam, mentoring, dan pembinaan karakter. Siswa akan belajar mandiri, bertanggung jawab, dan mengembangkan kemampuan sosial melalui kehidupan bersama dalam komunitas yang terstruktur.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
