<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('email', config('portal.admin_email'))->value('id');

        $news = [
            [
                'slug' => 'tim-robotik-ft-raih-juara-nasional-2026',
                'title' => 'Tim Robotik FT Raih Juara Nasional Kompetisi Robot Indonesia 2026',
                'excerpt' => 'Tim Robotik Fakultas Teknik berhasil meraih juara pertama pada ajang Kompetisi Robot Indonesia tingkat nasional setelah melalui seleksi ketat.',
                'body' => "Tim Robotik Fakultas Teknik berhasil meraih juara pertama pada ajang Kompetisi Robot Indonesia tingkat nasional tahun 2026. Prestasi ini diraih setelah melalui tahap seleksi regional dan nasional yang diikuti oleh puluhan perguruan tinggi di seluruh Indonesia.\n\nKetua tim menyampaikan bahwa kemenangan ini merupakan hasil kerja keras, latihan rutin di laboratorium, serta dukungan penuh dari dosen pembimbing dan fakultas. Robot yang dikembangkan mengusung konsep otomasi cerdas dengan efisiensi energi tinggi.\n\nDekan Fakultas Teknik memberikan apresiasi dan berharap prestasi ini memotivasi mahasiswa lain untuk terus berkarya dan berinovasi di bidang teknologi.",
                'category' => 'Prestasi',
                'author_name' => 'Humas FT',
                'published_at' => '2026-04-20',
                'image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
            ],
            [
                'slug' => 'kuliah-tamu-industri-4-0-dan-ai',
                'title' => 'Kuliah Tamu: Tantangan Industri 4.0 dan Peran Kecerdasan Buatan',
                'excerpt' => 'Fakultas Teknik menghadirkan praktisi industri teknologi untuk berbagi wawasan tentang penerapan AI di dunia kerja.',
                'body' => "Fakultas Teknik menyelenggarakan kuliah tamu bertema \"Tantangan Industri 4.0 dan Peran Kecerdasan Buatan\" yang menghadirkan praktisi dari industri teknologi nasional. Kegiatan ini diikuti oleh mahasiswa dari berbagai program studi.\n\nPemateri membahas perkembangan kecerdasan buatan, kebutuhan kompetensi lulusan teknik, serta peluang kolaborasi riset antara kampus dan industri. Sesi diskusi berlangsung interaktif dengan banyak pertanyaan dari mahasiswa.\n\nMelalui kegiatan ini, fakultas berharap mahasiswa semakin siap menghadapi perubahan dunia kerja yang berbasis teknologi.",
                'category' => 'Akademik',
                'author_name' => 'Bagian Akademik',
                'published_at' => '2026-04-15',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
            ],
            [
                'slug' => 'kerja-sama-riset-dengan-pt-teknologi-nusantara',
                'title' => 'FT Jalin Kerja Sama Riset dengan PT Teknologi Nusantara',
                'excerpt' => 'Penandatanganan MoU ini membuka peluang magang, riset terapan, dan pengembangan kurikulum berbasis kebutuhan industri.',
                'body' => "Fakultas Teknik resmi menjalin kerja sama riset dengan PT Teknologi Nusantara melalui penandatanganan nota kesepahaman (MoU). Kerja sama ini mencakup program magang mahasiswa, riset terapan, serta pengembangan kurikulum yang selaras dengan kebutuhan industri.\n\nPerwakilan perusahaan menyampaikan antusiasme untuk terlibat dalam pembinaan talenta teknik sejak dini. Pihak fakultas menegaskan komitmen untuk menghadirkan pengalaman belajar yang relevan dan berdampak.\n\nKolaborasi ini diharapkan menjadi langkah strategis dalam memperkuat ekosistem inovasi di lingkungan Fakultas Teknik.",
                'category' => 'Kerja Sama',
                'author_name' => 'Humas FT',
                'published_at' => '2026-04-10',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
            ],
            [
                'slug' => 'workshop-keselamatan-dan-kesehatan-kerja-laboratorium',
                'title' => 'Workshop Keselamatan dan Kesehatan Kerja di Laboratorium Teknik',
                'excerpt' => 'Seluruh asisten laboratorium mengikuti pelatihan K3 untuk memastikan praktik laboratorium yang aman dan terstandar.',
                'body' => "Fakultas Teknik mengadakan workshop Keselamatan dan Kesehatan Kerja (K3) yang ditujukan bagi asisten dan pengelola laboratorium. Materi mencakup prosedur penggunaan alat, penanganan bahan berbahaya, serta langkah tanggap darurat.\n\nInstruktur menekankan pentingnya budaya keselamatan sebagai bagian dari kompetensi dasar seorang engineer. Peserta juga mengikuti simulasi penggunaan alat pelindung diri dan prosedur evakuasi.\n\nKegiatan ini merupakan bagian dari komitmen fakultas dalam menjaga standar keselamatan pada seluruh kegiatan praktikum.",
                'category' => 'Kegiatan',
                'author_name' => 'Unit Laboratorium',
                'published_at' => '2026-04-05',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
            ],
            [
                'slug' => 'pengabdian-masyarakat-teknologi-tepat-guna-desa',
                'title' => 'Pengabdian Masyarakat: Penerapan Teknologi Tepat Guna di Desa Binaan',
                'excerpt' => 'Dosen dan mahasiswa FT menerapkan alat pengolahan hasil pertanian sederhana untuk membantu produktivitas warga desa binaan.',
                'body' => "Tim dosen dan mahasiswa Fakultas Teknik melaksanakan program pengabdian masyarakat di desa binaan dengan fokus pada penerapan teknologi tepat guna. Program ini menghadirkan alat pengolahan hasil pertanian sederhana yang dirancang untuk meningkatkan produktivitas warga.\n\nSelain penyerahan alat, tim juga memberikan pelatihan pengoperasian dan perawatan agar teknologi dapat dimanfaatkan secara berkelanjutan. Warga menyambut baik kegiatan ini karena membantu proses produksi sehari-hari.\n\nFakultas Teknik berkomitmen untuk terus menghadirkan solusi rekayasa yang bermanfaat langsung bagi masyarakat.",
                'category' => 'Pengabdian',
                'author_name' => 'LPPM FT',
                'published_at' => '2026-03-28',
                'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
            ],
            [
                'slug' => 'mahasiswa-sipil-presentasi-riset-jembatan-internasional',
                'title' => 'Mahasiswa Teknik Sipil Presentasikan Riset Jembatan di Konferensi Internasional',
                'excerpt' => 'Penelitian tentang material beton ramah lingkungan berhasil dipresentasikan dalam konferensi teknik sipil internasional.',
                'body' => "Mahasiswa Program Studi Teknik Sipil berhasil mempresentasikan penelitian tentang material beton ramah lingkungan dalam sebuah konferensi teknik sipil internasional. Penelitian ini membahas pemanfaatan material daur ulang untuk meningkatkan ketahanan struktur.\n\nDosen pembimbing menyampaikan bahwa capaian ini menunjukkan kualitas riset mahasiswa FT yang mampu bersaing di tingkat global. Presentasi mendapat tanggapan positif dari para akademisi dan praktisi yang hadir.\n\nFakultas terus mendorong budaya riset dan publikasi ilmiah bagi mahasiswa di semua program studi.",
                'category' => 'Prestasi',
                'author_name' => 'Prodi Teknik Sipil',
                'published_at' => '2026-03-20',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
            ],
        ];

        foreach ($news as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'type' => Post::TYPE_NEWS,
                    'author_id' => $authorId,
                    'is_published' => true,
                ]),
            );
        }

        $announcements = [
            [
                'title' => 'Jadwal Ujian Akhir Semester Genap 2025/2026',
                'published_at' => '2026-04-22',
                'category' => 'Akademik',
                'body' => 'Ujian akhir semester dilaksanakan mulai 5 Mei 2026. Mahasiswa wajib memeriksa kartu ujian di SIAKAD.',
            ],
            [
                'title' => 'Pendaftaran Asisten Laboratorium Semester Ganjil',
                'published_at' => '2026-04-18',
                'category' => 'Kemahasiswaan',
                'body' => 'Pendaftaran asisten laboratorium dibuka hingga 30 April 2026 melalui sekretariat masing-masing laboratorium.',
            ],
            [
                'title' => 'Pemeliharaan Sistem Informasi Akademik',
                'published_at' => '2026-04-16',
                'category' => 'Layanan',
                'body' => 'Layanan SIAKAD akan tidak tersedia pada 19 April 2026 pukul 22.00–02.00 WIB untuk pemeliharaan sistem.',
            ],
            [
                'title' => 'Batas Pengumpulan Proposal Tugas Akhir',
                'published_at' => '2026-04-12',
                'category' => 'Akademik',
                'body' => 'Proposal tugas akhir periode Mei 2026 paling lambat dikumpulkan pada 25 April 2026 melalui sistem akademik.',
            ],
        ];

        foreach ($announcements as $item) {
            Post::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'type' => Post::TYPE_ANNOUNCEMENT,
                    'title' => $item['title'],
                    'excerpt' => $item['body'],
                    'body' => $item['body'],
                    'category' => $item['category'],
                    'author_name' => 'Humas FT',
                    'author_id' => $authorId,
                    'image' => null,
                    'is_featured' => false,
                    'is_published' => true,
                    'published_at' => $item['published_at'],
                ],
            );
        }
    }
}
