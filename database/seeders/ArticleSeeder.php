<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first() ?? User::create([
            'name' => 'Admin Berita',
            'email' => 'admin@berita.com',
            'password' => bcrypt('password123')
        ]);

        $articles = [
            [
                'title' => 'Revolusi AI: Masa Depan Teknologi Dimulai Sekarang',
                'slug' => 'revolusi-ai-masa-depan-teknologi-dimulai-sekarang',
                'content' => 'Artificial Intelligence (AI) telah menjadi salah satu teknologi paling transformatif dalam sejarah manusia. Dengan kemampuannya untuk belajar, beradaptasi, dan mengotomatisasi tugas-tugas kompleks, AI membuka peluang baru yang tak terbatas di berbagai industri. Dari kesehatan hingga pendidikan, dari manufaktur hingga layanan keuangan, AI sedang mengubah cara kita bekerja dan hidup. Perusahaan-perusahaan teknologi terkemuka dunia telah menginvestasikan miliaran dolar untuk mengembangkan solusi AI yang canggih. Namun, dengan kekuatan besar datang tanggung jawab besar untuk memastikan bahwa AI dikembangkan dan digunakan secara etis dan bertanggung jawab.',
                'excerpt' => 'AI telah menjadi salah satu teknologi paling transformatif dalam sejarah manusia dengan kemampuannya mengubah berbagai industri.',
                'category_id' => 1,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()->subDays(5)
            ],
            [
                'title' => 'Strategi Bisnis Digital: Transformasi Perusahaan Tradisional',
                'slug' => 'strategi-bisnis-digital-transformasi-perusahaan-tradisional',
                'content' => 'Transformasi digital bukan lagi pilihan tetapi keharusan bagi setiap perusahaan yang ingin tetap relevan di era modern ini. Strategi bisnis digital yang efektif melibatkan lebih dari sekadar mengadopsi teknologi baru; ini tentang mengubah mindset organisasi secara fundamental. Perusahaan harus berinvestasi dalam infrastruktur digital yang kuat, mengembangkan talenta digital yang kompeten, dan menciptakan budaya inovasi yang mendorong eksperimentasi dan pembelajaran berkelanjutan. Transformasi digital yang sukses memerlukan kepemimpinan yang kuat, visi yang jelas, dan komitmen jangka panjang.',
                'excerpt' => 'Transformasi digital adalah keharusan bagi perusahaan modern yang ingin tetap kompetitif di pasar global.',
                'category_id' => 2,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()->subDays(4)
            ],
            [
                'title' => '5 Tips Gaya Hidup Sehat yang Bisa Anda Mulai Hari Ini',
                'slug' => '5-tips-gaya-hidup-sehat-yang-bisa-anda-mulai-hari-ini',
                'content' => 'Hidup sehat dimulai dengan keputusan kecil yang kita ambil setiap hari. Berikut adalah lima tips praktis untuk meningkatkan kualitas hidup Anda:\n\n1. Mulai Hari dengan Sarapan Bergizi - Sarapan yang sehat memberikan energi untuk memulai hari dengan baik. Pilih makanan yang kaya akan protein dan serat.\n\n2. Minum Air Putih yang Cukup - Tetap terhidrasi adalah kunci untuk kesehatan optimal. Usahakan untuk minum setidaknya 8 gelas air putih setiap hari.\n\n3. Olahraga Secara Teratur - Minimal 30 menit olahraga setiap hari dapat meningkatkan kesehatan jantung dan mental.\n\n4. Tidur yang Cukup dan Berkualitas - Tidur adalah waktu tubuh untuk memperbaiki dan memulihkan diri. Usahakan tidur 7-9 jam setiap malam.\n\n5. Kelola Stres dengan Baik - Stres adalah pembunuh diam-diam. Cari cara yang efektif untuk mengelola stres seperti meditasi, yoga, atau terapi.',
                'excerpt' => 'Hidup sehat dimulai dengan keputusan kecil. Temukan lima tips praktis untuk meningkatkan kualitas hidup Anda sekarang juga.',
                'category_id' => 3,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()->subDays(3)
            ],
            [
                'title' => 'Manfaat Kesehatan Mental: Mengapa Anda Harus Memprioritaskannya',
                'slug' => 'manfaat-kesehatan-mental-mengapa-anda-harus-memprioritaskannya',
                'content' => 'Kesehatan mental sama pentingnya dengan kesehatan fisik, tetapi sering kali terabaikan. Kesehatan mental yang baik membantu kita menghadapi tantangan hidup dengan lebih efektif, membangun hubungan yang kuat, dan mencapai potensi penuh kita. Depresi, kecemasan, dan stres adalah masalah kesehatan mental yang umum yang dapat mempengaruhi kualitas hidup kita. Penting untuk mencari bantuan profesional jika Anda mengalami masalah kesehatan mental. Berbicara dengan keluarga, teman, atau terapis dapat membuat perbedaan yang signifikan. Merawat kesehatan mental harus menjadi bagian dari rutinitas perawatan diri kita yang sehari-hari.',
                'excerpt' => 'Kesehatan mental sama pentingnya dengan kesehatan fisik. Mari kita pelajari mengapa memprioritaskan kesehatan mental sangat penting.',
                'category_id' => 4,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()->subDays(2)
            ],
            [
                'title' => 'Kampanye Olahraga Nasional 2026: Momentum Meraih Prestasi',
                'slug' => 'kampanye-olahraga-nasional-2026-momentum-meraih-prestasi',
                'content' => 'Tahun 2026 menandai periode penting bagi perkembangan olahraga nasional. Dengan berbagai kampanye yang diluncurkan oleh pemerintah dan lembaga olahraga, diharapkan dapat meningkatkan partisipasi masyarakat dalam kegiatan olahraga. Investasi dalam infrastruktur olahraga, pengembangan atlet muda, dan peningkatan standar pelatihan adalah beberapa fokus utama. Prestasi atlet Indonesia di berbagai event internasional menjadi bukti nyata dari komitmen ini. Kita harus bangga dengan pencapaian mereka dan terus mendukung mereka dalam mencapai prestasi yang lebih tinggi lagi di masa depan.',
                'excerpt' => 'Kampanye olahraga nasional 2026 membuka peluang besar untuk pengembangan olahraga Indonesia.',
                'category_id' => 5,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()->subDays(1)
            ],
            [
                'title' => 'Film Terbaru Bulan Ini: Wajib Ditonton!',
                'slug' => 'film-terbaru-bulan-ini-wajib-ditonton',
                'content' => 'Industri film Asia sedang mengalami boom dengan berbagai judul menarik yang dirilis setiap bulannya. Film-film terbaru bulan ini menampilkan cerita-cerita yang beragam, dari drama keluarga hingga aksi petualangan. Beberapa produksi lokal juga mendapat perhatian internasional dan dinanti-nantikan oleh pecinta film di seluruh dunia. Kualitas sinematografi, skenario yang kuat, dan akting yang memukau menjadi standar dalam film-film terbaru. Jangan lewatkan kesempatan untuk menonton karya-karya sinematik terbaik yang telah menghibur dan menginspirasi jutaan penonton.',
                'excerpt' => 'Temukan rekomendasi film terbaru bulan ini yang wajib untuk Anda tonton bersama keluarga dan teman-teman.',
                'category_id' => 6,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()
            ],
            [
                'title' => 'Inovasi Terbaru dalam Cloud Computing',
                'slug' => 'inovasi-terbaru-dalam-cloud-computing',
                'content' => 'Cloud computing telah merevolusi cara perusahaan menyimpan dan memproses data. Inovasi terbaru dalam teknologi cloud membawa efisiensi dan skalabilitas yang belum pernah ada sebelumnya. Dengan layanan cloud yang tersedia, perusahaan dapat fokus pada bisnis inti mereka tanpa khawatir tentang infrastruktur IT yang rumit. Keamanan data, redundansi, dan uptime yang tinggi menjadi prioritas utama penyedia layanan cloud modern. Migrasi ke cloud bukan lagi sesuatu yang dihindari tetapi diterima sebagai bagian integral dari transformasi digital.',
                'excerpt' => 'Inovasi cloud computing terbaru membawa perubahan besar dalam industri teknologi informasi.',
                'category_id' => 1,
                'user_id' => $user->id,
                'is_published' => true,
                'published_at' => now()->subDays(6)
            ]
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
