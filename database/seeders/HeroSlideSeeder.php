<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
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

        foreach ($slides as $index => $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                array_merge($slide, ['sort_order' => $index + 1, 'is_active' => true]),
            );
        }
    }
}
