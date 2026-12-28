<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['name' => 'Gedung Kuliah Terpadu', 'description' => 'Ruang kuliah nyaman berkapasitas besar dengan fasilitas multimedia untuk mendukung pembelajaran.', 'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80', 'icon' => 'school'],
            ['name' => 'Laboratorium Komputer', 'description' => 'Laboratorium dengan perangkat terkini untuk praktikum pemrograman, jaringan, dan desain.', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80', 'icon' => 'computer'],
            ['name' => 'Perpustakaan Teknik', 'description' => 'Koleksi buku, jurnal, dan referensi teknik lengkap dengan ruang baca yang tenang.', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80', 'icon' => 'local_library'],
            ['name' => 'Bengkel & Workshop', 'description' => 'Ruang praktik manufaktur dan fabrikasi untuk mendukung pembelajaran berbasis proyek.', 'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80', 'icon' => 'handyman'],
        ];

        foreach ($facilities as $index => $facility) {
            Facility::updateOrCreate(
                ['slug' => Str::slug($facility['name'])],
                array_merge($facility, ['sort_order' => $index + 1, 'is_active' => true]),
            );
        }
    }
}
