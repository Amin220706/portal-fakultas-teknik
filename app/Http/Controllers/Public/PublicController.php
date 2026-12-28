<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicController extends Controller
{
    protected function siteLinks(): array
    {
        return [
            ['label' => 'SIAKAD', 'url' => '#'],
            ['label' => 'E-Learning', 'url' => '#'],
            ['label' => 'Perpustakaan Digital', 'url' => '#'],
            ['label' => 'Repository Skripsi', 'url' => '#'],
            ['label' => 'Tracer Study', 'url' => '#'],
            ['label' => 'Sistem Informasi Alumni', 'url' => '#'],
        ];
    }

    protected function heroSlides(): array
    {
        return [
            [
                'eyebrow' => 'Fakultas Teknik',
                'title' => 'Membangun Insinyur Berkarakter dan Berdaya Saing',
                'description' => 'Pusat pendidikan, riset, dan pengabdian yang menghasilkan lulusan unggul di bidang rekayasa dan teknologi.',
                'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80',
                'primary_label' => 'Jelajahi Program Studi',
                'primary_url' => '/program-studi',
                'secondary_label' => 'Profil Fakultas',
                'secondary_url' => '/profil',
            ],
            [
                'eyebrow' => 'Riset & Inovasi',
                'title' => 'Laboratorium Modern untuk Pembelajaran Nyata',
                'description' => 'Fasilitas laboratorium yang mendukung praktikum, riset mahasiswa, dan kolaborasi industri.',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1600&q=80',
                'primary_label' => 'Lihat Laboratorium',
                'primary_url' => '/laboratorium',
                'secondary_label' => 'Fasilitas Kampus',
                'secondary_url' => '/fasilitas',
            ],
            [
                'eyebrow' => 'Berita & Kegiatan',
                'title' => 'Kabar Terbaru dari Civitas Akademika',
                'description' => 'Ikuti perkembangan kegiatan akademik, prestasi, dan pengumuman resmi Fakultas Teknik.',
                'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1600&q=80',
                'primary_label' => 'Baca Berita',
                'primary_url' => '/berita',
                'secondary_label' => 'Lihat Pengumuman',
                'secondary_url' => '/#pengumuman',
            ],
        ];
    }

    protected function leader(): array
    {
        return [
            'name' => 'Prof. Dr. Ir. Ahmad Santoso, M.T.',
            'title' => 'Dekan Fakultas Teknik',
            'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80',
            'greeting' => 'Selamat datang di Portal Fakultas Teknik. Kami berkomitmen menyelenggarakan pendidikan teknik yang bermutu, relevan dengan kebutuhan industri, dan berlandaskan integritas. Melalui riset dan pengabdian, kami hadir untuk memberi dampak nyata bagi masyarakat.',
            'quote' => 'Bersama, kita wujudkan Fakultas Teknik yang unggul, inovatif, dan berdaya saing.',
        ];
    }

    protected function news(): array
    {
        return [
            [
                'slug' => 'tim-robotik-ft-raih-juara-nasional-2026',
                'title' => 'Tim Robotik FT Raih Juara Nasional Kompetisi Robot Indonesia 2026',
                'excerpt' => 'Tim Robotik Fakultas Teknik berhasil meraih juara pertama pada ajang Kompetisi Robot Indonesia tingkat nasional setelah melalui seleksi ketat.',
                'body' => "Tim Robotik Fakultas Teknik berhasil meraih juara pertama pada ajang Kompetisi Robot Indonesia tingkat nasional tahun 2026. Prestasi ini diraih setelah melalui tahap seleksi regional dan nasional yang diikuti oleh puluhan perguruan tinggi di seluruh Indonesia.\n\nKetua tim menyampaikan bahwa kemenangan ini merupakan hasil kerja keras, latihan rutin di laboratorium, serta dukungan penuh dari dosen pembimbing dan fakultas. Robot yang dikembangkan mengusung konsep otomasi cerdas dengan efisiensi energi tinggi.\n\nDekan Fakultas Teknik memberikan apresiasi dan berharap prestasi ini memotivasi mahasiswa lain untuk terus berkarya dan berinovasi di bidang teknologi.",
                'category' => 'Prestasi',
                'author' => 'Humas FT',
                'published_at' => '2026-04-20',
                'image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1200&q=80',
                'featured' => true,
            ],
            [
                'slug' => 'kuliah-tamu-industri-4-0-dan-ai',
                'title' => 'Kuliah Tamu: Tantangan Industri 4.0 dan Peran Kecerdasan Buatan',
                'excerpt' => 'Fakultas Teknik menghadirkan praktisi industri teknologi untuk berbagi wawasan tentang penerapan AI di dunia kerja.',
                'body' => "Fakultas Teknik menyelenggarakan kuliah tamu bertema \"Tantangan Industri 4.0 dan Peran Kecerdasan Buatan\" yang menghadirkan praktisi dari industri teknologi nasional. Kegiatan ini diikuti oleh mahasiswa dari berbagai program studi.\n\nPemateri membahas perkembangan kecerdasan buatan, kebutuhan kompetensi lulusan teknik, serta peluang kolaborasi riset antara kampus dan industri. Sesi diskusi berlangsung interaktif dengan banyak pertanyaan dari mahasiswa.\n\nMelalui kegiatan ini, fakultas berharap mahasiswa semakin siap menghadapi perubahan dunia kerja yang berbasis teknologi.",
                'category' => 'Akademik',
                'author' => 'Bagian Akademik',
                'published_at' => '2026-04-15',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
            ],
            [
                'slug' => 'kerja-sama-riset-dengan-pt-teknologi-nusantara',
                'title' => 'FT Jalin Kerja Sama Riset dengan PT Teknologi Nusantara',
                'excerpt' => 'Penandatanganan MoU ini membuka peluang magang, riset terapan, dan pengembangan kurikulum berbasis kebutuhan industri.',
                'body' => "Fakultas Teknik resmi menjalin kerja sama riset dengan PT Teknologi Nusantara melalui penandatanganan nota kesepahaman (MoU). Kerja sama ini mencakup program magang mahasiswa, riset terapan, serta pengembangan kurikulum yang selaras dengan kebutuhan industri.\n\nPerwakilan perusahaan menyampaikan antusiasme untuk terlibat dalam pembinaan talenta teknik sejak dini. Pihak fakultas menegaskan komitmen untuk menghadirkan pengalaman belajar yang relevan dan berdampak.\n\nKolaborasi ini diharapkan menjadi langkah strategis dalam memperkuat ekosistem inovasi di lingkungan Fakultas Teknik.",
                'category' => 'Kerja Sama',
                'author' => 'Humas FT',
                'published_at' => '2026-04-10',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
            ],
            [
                'slug' => 'workshop-keselamatan-dan-kesehatan-kerja-laboratorium',
                'title' => 'Workshop Keselamatan dan Kesehatan Kerja di Laboratorium Teknik',
                'excerpt' => 'Seluruh asisten laboratorium mengikuti pelatihan K3 untuk memastikan praktik laboratorium yang aman dan terstandar.',
                'body' => "Fakultas Teknik mengadakan workshop Keselamatan dan Kesehatan Kerja (K3) yang ditujukan bagi asisten dan pengelola laboratorium. Materi mencakup prosedur penggunaan alat, penanganan bahan berbahaya, serta langkah tanggap darurat.\n\nInstruktur menekankan pentingnya budaya keselamatan sebagai bagian dari kompetensi dasar seorang engineer. Peserta juga mengikuti simulasi penggunaan alat pelindung diri dan prosedur evakuasi.\n\nKegiatan ini merupakan bagian dari komitmen fakultas dalam menjaga standar keselamatan pada seluruh kegiatan praktikum.",
                'category' => 'Kegiatan',
                'author' => 'Unit Laboratorium',
                'published_at' => '2026-04-05',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
            ],
            [
                'slug' => 'pengabdian-masyarakat-teknologi-tepat-guna-desa',
                'title' => 'Pengabdian Masyarakat: Penerapan Teknologi Tepat Guna di Desa Binaan',
                'excerpt' => 'Dosen dan mahasiswa FT menerapkan alat pengolahan hasil pertanian sederhana untuk membantu produktivitas warga desa binaan.',
                'body' => "Tim dosen dan mahasiswa Fakultas Teknik melaksanakan program pengabdian masyarakat di desa binaan dengan fokus pada penerapan teknologi tepat guna. Program ini menghadirkan alat pengolahan hasil pertanian sederhana yang dirancang untuk meningkatkan produktivitas warga.\n\nSelain penyerahan alat, tim juga memberikan pelatihan pengoperasian dan perawatan agar teknologi dapat dimanfaatkan secara berkelanjutan. Warga menyambut baik kegiatan ini karena membantu proses produksi sehari-hari.\n\nFakultas Teknik berkomitmen untuk terus menghadirkan solusi rekayasa yang bermanfaat langsung bagi masyarakat.",
                'category' => 'Pengabdian',
                'author' => 'LPPM FT',
                'published_at' => '2026-03-28',
                'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
            ],
            [
                'slug' => 'mahasiswa-sipil-presentasi-riset-jembatan-internasional',
                'title' => 'Mahasiswa Teknik Sipil Presentasikan Riset Jembatan di Konferensi Internasional',
                'excerpt' => 'Penelitian tentang material beton ramah lingkungan berhasil dipresentasikan dalam konferensi teknik sipil internasional.',
                'body' => "Mahasiswa Program Studi Teknik Sipil berhasil mempresentasikan penelitian tentang material beton ramah lingkungan dalam sebuah konferensi teknik sipil internasional. Penelitian ini membahas pemanfaatan material daur ulang untuk meningkatkan ketahanan struktur.\n\nDosen pembimbing menyampaikan bahwa capaian ini menunjukkan kualitas riset mahasiswa FT yang mampu bersaing di tingkat global. Presentasi mendapat tanggapan positif dari para akademisi dan praktisi yang hadir.\n\nFakultas terus mendorong budaya riset dan publikasi ilmiah bagi mahasiswa di semua program studi.",
                'category' => 'Prestasi',
                'author' => 'Prodi Teknik Sipil',
                'published_at' => '2026-03-20',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'featured' => false,
            ],
        ];
    }

    protected function announcements(): array
    {
        return [
            ['title' => 'Jadwal Ujian Akhir Semester Genap 2025/2026', 'date' => '2026-04-22', 'category' => 'Akademik', 'content' => 'Ujian akhir semester dilaksanakan mulai 5 Mei 2026. Mahasiswa wajib memeriksa kartu ujian di SIAKAD.'],
            ['title' => 'Pendaftaran Asisten Laboratorium Semester Ganjil', 'date' => '2026-04-18', 'category' => 'Kemahasiswaan', 'content' => 'Pendaftaran asisten laboratorium dibuka hingga 30 April 2026 melalui sekretariat masing-masing laboratorium.'],
            ['title' => 'Pemeliharaan Sistem Informasi Akademik', 'date' => '2026-04-16', 'category' => 'Layanan', 'content' => 'Layanan SIAKAD akan tidak tersedia pada 19 April 2026 pukul 22.00–02.00 WIB untuk pemeliharaan sistem.'],
            ['title' => 'Batas Pengumpulan Proposal Tugas Akhir', 'date' => '2026-04-12', 'category' => 'Akademik', 'content' => 'Proposal tugas akhir periode Mei 2026 paling lambat dikumpulkan pada 25 April 2026 melalui sistem akademik.'],
        ];
    }

    protected function studyProgramsData(): array
    {
        return [
            ['name' => 'Teknik Sipil', 'degree' => 'S1', 'icon' => 'apartment', 'description' => 'Mengkaji perancangan, pembangunan, dan pemeliharaan infrastruktur seperti gedung, jembatan, dan jalan.', 'accreditation' => 'Unggul'],
            ['name' => 'Teknik Mesin', 'degree' => 'S1', 'icon' => 'precision_manufacturing', 'description' => 'Fokus pada perancangan, manufaktur, dan pemeliharaan sistem mekanik serta konversi energi.', 'accreditation' => 'Baik Sekali'],
            ['name' => 'Teknik Elektro', 'degree' => 'S1', 'icon' => 'bolt', 'description' => 'Mempelajari sistem tenaga, elektronika, kendali, dan telekomunikasi untuk kebutuhan industri modern.', 'accreditation' => 'Unggul'],
            ['name' => 'Teknik Informatika', 'degree' => 'S1', 'icon' => 'terminal', 'description' => 'Mengembangkan kompetensi rekayasa perangkat lunak, kecerdasan buatan, dan sistem informasi.', 'accreditation' => 'Baik Sekali'],
            ['name' => 'Teknik Arsitektur', 'degree' => 'S1', 'icon' => 'architecture', 'description' => 'Menyatukan aspek estetika, fungsi, dan teknis dalam perancangan bangunan dan lingkungan.', 'accreditation' => 'Baik'],
            ['name' => 'Teknik Industri', 'degree' => 'S1', 'icon' => 'factory', 'description' => 'Mengoptimalkan sistem terintegrasi manusia, material, informasi, peralatan, dan energi.', 'accreditation' => 'Baik Sekali'],
        ];
    }

    protected function facilitiesData(): array
    {
        return [
            ['name' => 'Gedung Kuliah Terpadu', 'description' => 'Ruang kuliah nyaman berkapasitas besar dengan fasilitas multimedia untuk mendukung pembelajaran.', 'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80', 'icon' => 'school'],
            ['name' => 'Laboratorium Komputer', 'description' => 'Laboratorium dengan perangkat terkini untuk praktikum pemrograman, jaringan, dan desain.', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80', 'icon' => 'computer'],
            ['name' => 'Perpustakaan Teknik', 'description' => 'Koleksi buku, jurnal, dan referensi teknik lengkap dengan ruang baca yang tenang.', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80', 'icon' => 'local_library'],
            ['name' => 'Bengkel & Workshop', 'description' => 'Ruang praktik manufaktur dan fabrikasi untuk mendukung pembelajaran berbasis proyek.', 'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80', 'icon' => 'handyman'],
        ];
    }

    protected function testimonials(): array
    {
        return [
            ['name' => 'Rina Putri, S.T.', 'role' => 'Alumni Teknik Informatika, Software Engineer', 'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80', 'quote' => 'Pembelajaran di FT sangat aplikatif. Dosen mendorong kami untuk terlibat proyek nyata sehingga siap masuk dunia kerja.'],
            ['name' => 'Dimas Pratama', 'role' => 'Mahasiswa Teknik Mesin, Angkatan 2023', 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80', 'quote' => 'Fasilitas laboratorium lengkap dan suasana akademiknya mendukung. Saya banyak belajar lewat praktikum dan riset bersama dosen.'],
            ['name' => 'Ir. Budi Hartono, M.Eng.', 'role' => 'Mitra Industri, PT Teknologi Nusantara', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80', 'quote' => 'Lulusan Fakultas Teknik memiliki dasar teknis yang kuat dan sikap profesional. Kolaborasi riset dengan FT berjalan sangat baik.'],
        ];
    }

    protected function laboratoriesData(): array
    {
        return [
            ['slug' => 'laboratorium-komputer-dasar', 'name' => 'Laboratorium Komputer Dasar', 'code' => 'LAB-KOM-01', 'category' => 'Komputer', 'location' => 'Gedung A, Lantai 2, R. A-201', 'capacity' => 40, 'head' => 'Dr. Rina Wulandari, S.Kom., M.T.', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80', 'description' => 'Laboratorium untuk praktikum dasar pemrograman, algoritma, dan pengantar sistem komputer.', 'facilities' => ['40 PC Desktop', 'Proyektor & Smart Board', 'AC & Jaringan LAN', 'Perangkat Lunak Pemrograman']],
            ['slug' => 'laboratorium-jaringan-komputer', 'name' => 'Laboratorium Jaringan Komputer', 'code' => 'LAB-KOM-02', 'category' => 'Komputer', 'location' => 'Gedung A, Lantai 2, R. A-205', 'capacity' => 30, 'head' => 'Andi Prasetyo, S.T., M.Kom.', 'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80', 'description' => 'Mendukung praktikum jaringan komputer, administrasi server, dan keamanan siber.', 'facilities' => ['Router & Switch Cisco', 'Rack Server', 'PC Praktikum', 'Simulator Jaringan']],
            ['slug' => 'laboratorium-material-dan-struktur', 'name' => 'Laboratorium Material & Struktur', 'code' => 'LAB-SIP-01', 'category' => 'Sipil', 'location' => 'Gedung B, Lantai 1, R. B-102', 'capacity' => 25, 'head' => 'Ir. Siti Rahma, M.T.', 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80', 'description' => 'Laboratorium pengujian material konstruksi dan perilaku struktur bangunan.', 'facilities' => ['Universal Testing Machine', 'Alat Uji Beton', 'Alat Ukur Struktur', 'Ruang Preparasi Sampel']],
            ['slug' => 'laboratorium-mesin-dan-manufaktur', 'name' => 'Laboratorium Mesin & Manufaktur', 'code' => 'LAB-MSN-01', 'category' => 'Mesin', 'location' => 'Gedung C, Lantai 1, R. C-101', 'capacity' => 20, 'head' => 'Dr. Eng. Budi Santoso, S.T., M.Eng.', 'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80', 'description' => 'Fasilitas praktikum proses manufaktur, CNC, dan perawatan mesin.', 'facilities' => ['Mesin CNC', 'Mesin Bubut & Frais', 'Alat Ukur Presisi', 'Area Fabrikasi']],
            ['slug' => 'laboratorium-elektronika-dan-kendali', 'name' => 'Laboratorium Elektronika & Kendali', 'code' => 'LAB-ELK-01', 'category' => 'Elektro', 'location' => 'Gedung B, Lantai 2, R. B-203', 'capacity' => 24, 'head' => 'Hendra Wijaya, S.T., M.T.', 'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80', 'description' => 'Praktikum rangkaian elektronika, sistem kendali, dan instrumentasi.', 'facilities' => ['Oscilloscope', 'Trainer Kit Kendali', 'Power Supply', 'Komponen Elektronika']],
            ['slug' => 'laboratorium-desain-dan-studio-arsitektur', 'name' => 'Laboratorium Desain & Studio Arsitektur', 'code' => 'LAB-ARS-01', 'category' => 'Arsitektur', 'location' => 'Gedung D, Lantai 3, R. D-301', 'capacity' => 35, 'head' => 'Ar. Maya Putri, S.T., M.Ars.', 'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80', 'description' => 'Ruang studio untuk perancangan arsitektur, maket, dan visualisasi desain.', 'facilities' => ['Meja Gambar', 'Ruang Maket', 'Printer Plotter', 'Perangkat Lunak Desain']],
        ];
    }

    protected function labSchedules(): array
    {
        return [
            ['lab' => 'Laboratorium Komputer Dasar', 'activity' => 'Praktikum Algoritma & Pemrograman', 'borrower' => 'Prodi Teknik Informatika', 'date' => '2026-04-28', 'time' => '08:00 - 10:30', 'status' => 'Disetujui'],
            ['lab' => 'Laboratorium Jaringan Komputer', 'activity' => 'Praktikum Jaringan Komputer', 'borrower' => 'Prodi Teknik Informatika', 'date' => '2026-04-28', 'time' => '13:00 - 15:30', 'status' => 'Menunggu'],
            ['lab' => 'Laboratorium Material & Struktur', 'activity' => 'Pengujian Sampel Beton', 'borrower' => 'Prodi Teknik Sipil', 'date' => '2026-04-29', 'time' => '09:00 - 12:00', 'status' => 'Disetujui'],
            ['lab' => 'Laboratorium Mesin & Manufaktur', 'activity' => 'Praktikum Proses Manufaktur', 'borrower' => 'Prodi Teknik Mesin', 'date' => '2026-04-29', 'time' => '13:00 - 16:00', 'status' => 'Disetujui'],
            ['lab' => 'Laboratorium Elektronika & Kendali', 'activity' => 'Praktikum Sistem Kendali', 'borrower' => 'Prodi Teknik Elektro', 'date' => '2026-04-30', 'time' => '08:00 - 11:00', 'status' => 'Menunggu'],
            ['lab' => 'Laboratorium Desain & Studio Arsitektur', 'activity' => 'Studio Perancangan Arsitektur', 'borrower' => 'Prodi Teknik Arsitektur', 'date' => '2026-04-30', 'time' => '10:00 - 15:00', 'status' => 'Disetujui'],
            ['lab' => 'Laboratorium Komputer Dasar', 'activity' => 'Pelatihan Software Desain', 'borrower' => 'Himpunan Mahasiswa Teknik', 'date' => '2026-05-02', 'time' => '09:00 - 12:00', 'status' => 'Ditolak'],
        ];
    }

    protected function shared(): array
    {
        return [
            'siteName' => 'Fakultas Teknik',
            'siteTagline' => 'Portal Resmi Fakultas Teknik',
            'siteAddress' => 'Jl. Pendidikan No. 1, Kota Akademik, Indonesia 12345',
            'sitePhone' => '(021) 555-0123',
            'siteEmail' => 'info@ft.ac.id',
            'siteLinks' => $this->siteLinks(),
        ];
    }

    public function home(): View
    {
        $news = $this->news();
        return view('public.home', array_merge($this->shared(), [
            'slides' => $this->heroSlides(),
            'leader' => $this->leader(),
            'latestNews' => array_slice($news, 0, 3),
            'announcements' => $this->announcements(),
            'studyPrograms' => array_slice($this->studyProgramsData(), 0, 4),
            'facilities' => $this->facilitiesData(),
            'testimonials' => $this->testimonials(),
        ]));
    }

    public function profile(): View
    {
        return view('public.profile', array_merge($this->shared(), [
            'leader' => $this->leader(),
            'vision' => 'Menjadi fakultas teknik unggul yang menghasilkan lulusan berkarakter, inovatif, dan berdaya saing global dalam bidang rekayasa dan teknologi pada tahun 2035.',
            'missions' => [
                'Menyelenggarakan pendidikan teknik yang bermutu dan relevan dengan perkembangan ilmu pengetahuan dan teknologi.',
                'Mengembangkan penelitian terapan yang inovatif dan bermanfaat bagi masyarakat serta industri.',
                'Melaksanakan pengabdian kepada masyarakat berbasis solusi rekayasa yang berkelanjutan.',
                'Membangun kerja sama strategis dengan institusi pendidikan, pemerintah, dan dunia usaha.',
                'Menumbuhkan budaya akademik yang berintegritas, kolaboratif, dan berorientasi pada keunggulan.',
            ],
            'values' => [
                ['icon' => 'verified', 'title' => 'Integritas', 'description' => 'Menjunjung tinggi kejujuran dan etika dalam setiap kegiatan akademik.'],
                ['icon' => 'lightbulb', 'title' => 'Inovasi', 'description' => 'Mendorong gagasan baru dan solusi kreatif di bidang rekayasa.'],
                ['icon' => 'groups', 'title' => 'Kolaborasi', 'description' => 'Membangun kerja sama lintas disiplin untuk dampak yang lebih luas.'],
                ['icon' => 'workspace_premium', 'title' => 'Keunggulan', 'description' => 'Berorientasi pada mutu dan pencapaian terbaik.'],
            ],
        ]));
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs', array_merge($this->shared(), [
            'studyPrograms' => $this->studyProgramsData(),
        ]));
    }

    public function facilities(): View
    {
        return view('public.facilities', array_merge($this->shared(), [
            'facilities' => $this->facilitiesData(),
        ]));
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));
        $items = $this->news();

        if ($query !== '') {
            $q = mb_strtolower($query);
            $items = array_values(array_filter($items, function ($item) use ($q) {
                return str_contains(mb_strtolower($item['title']), $q)
                    || str_contains(mb_strtolower($item['excerpt']), $q)
                    || str_contains(mb_strtolower($item['category']), $q);
            }));
        }

        if ($category !== '') {
            $items = array_values(array_filter($items, fn ($item) => $item['category'] === $category));
        }

        $categories = array_values(array_unique(array_map(fn ($n) => $n['category'], $this->news())));

        $perPage = 6;
        $page = max(1, (int) $request->query('page', 1));
        $total = count($items);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($page, $lastPage);
        $paged = array_slice($items, ($page - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator($paged, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('public.news.index', array_merge($this->shared(), [
            'news' => $paginator,
            'categories' => $categories,
            'activeCategory' => $category,
            'q' => $query,
        ]));
    }

    public function newsShow(string $slug): View
    {
        $all = $this->news();
        $article = collect($all)->firstWhere('slug', $slug);
        abort_if(!$article, 404);

        $related = array_slice(array_values(array_filter($all, fn ($n) => $n['slug'] !== $slug)), 0, 3);

        return view('public.news.show', array_merge($this->shared(), [
            'article' => $article,
            'related' => $related,
        ]));
    }

    public function laboratories(Request $request): View
    {
        $category = trim((string) $request->query('kategori', ''));
        $q = trim((string) $request->query('q', ''));
        $labs = $this->laboratoriesData();

        if ($q !== '') {
            $needle = mb_strtolower($q);
            $labs = array_values(array_filter($labs, function ($lab) use ($needle) {
                return str_contains(mb_strtolower($lab['name']), $needle)
                    || str_contains(mb_strtolower($lab['code']), $needle)
                    || str_contains(mb_strtolower($lab['description']), $needle);
            }));
        }
        if ($category !== '') {
            $labs = array_values(array_filter($labs, fn ($lab) => $lab['category'] === $category));
        }

        $categories = array_values(array_unique(array_map(fn ($l) => $l['category'], $this->laboratoriesData())));
        $schedules = $this->labSchedules();
        $labNames = array_map(fn ($l) => $l['name'], $labs);
        $filteredSchedules = ($category !== '' || $q !== '')
            ? array_values(array_filter($schedules, fn ($s) => in_array($s['lab'], $labNames, true)))
            : $schedules;

        return view('public.laboratories', array_merge($this->shared(), [
            'laboratories' => $labs,
            'schedules' => $filteredSchedules,
            'categories' => $categories,
            'activeCategory' => $category,
            'q' => $q,
        ]));
    }
}
