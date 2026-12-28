<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'type' => Page::TYPE_LEADER,
                'title' => 'Sambutan Pimpinan',
                'subtitle' => 'Prof. Dr. Ir. Ahmad Santoso, M.T.',
                'body' => 'Selamat datang di Portal Fakultas Teknik. Kami berkomitmen menyelenggarakan pendidikan teknik yang bermutu, relevan dengan kebutuhan industri, dan berlandaskan integritas. Melalui riset dan pengabdian, kami hadir untuk memberi dampak nyata bagi masyarakat.',
                'items' => [
                    'position' => 'Dekan Fakultas Teknik',
                    'quote' => 'Bersama, kita wujudkan Fakultas Teknik yang unggul, inovatif, dan berdaya saing.',
                ],
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80',
                'is_active' => true,
            ],
        );

        Page::updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'type' => Page::TYPE_VISION_MISSION,
                'title' => 'Visi & Misi',
                'subtitle' => null,
                'body' => 'Menjadi fakultas teknik unggul yang menghasilkan lulusan berkarakter, inovatif, dan berdaya saing global dalam bidang rekayasa dan teknologi pada tahun 2035.',
                'items' => [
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
                ],
                'photo' => null,
                'is_active' => true,
            ],
        );
    }
}
