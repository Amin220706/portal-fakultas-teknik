<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use Illuminate\Database\Seeder;

class LaboratorySeeder extends Seeder
{
    public function run(): void
    {
        $laboratories = [
            [
                'slug' => 'laboratorium-komputer-dasar',
                'name' => 'Laboratorium Komputer Dasar',
                'code' => 'LAB-KOM-01',
                'category' => 'Komputer',
                'location' => 'Gedung A, Lantai 2, R. A-201',
                'capacity' => 40,
                'head' => 'Dr. Rina Wulandari, S.Kom., M.T.',
                'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80',
                'description' => 'Laboratorium untuk praktikum dasar pemrograman, algoritma, dan pengantar sistem komputer.',
                'facilities' => ['40 PC Desktop', 'Proyektor & Smart Board', 'AC & Jaringan LAN', 'Perangkat Lunak Pemrograman'],
            ],
            [
                'slug' => 'laboratorium-jaringan-komputer',
                'name' => 'Laboratorium Jaringan Komputer',
                'code' => 'LAB-KOM-02',
                'category' => 'Komputer',
                'location' => 'Gedung A, Lantai 2, R. A-205',
                'capacity' => 30,
                'head' => 'Andi Prasetyo, S.T., M.Kom.',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80',
                'description' => 'Mendukung praktikum jaringan komputer, administrasi server, dan keamanan siber.',
                'facilities' => ['Router & Switch Cisco', 'Rack Server', 'PC Praktikum', 'Simulator Jaringan'],
            ],
            [
                'slug' => 'laboratorium-material-dan-struktur',
                'name' => 'Laboratorium Material & Struktur',
                'code' => 'LAB-SIP-01',
                'category' => 'Sipil',
                'location' => 'Gedung B, Lantai 1, R. B-102',
                'capacity' => 25,
                'head' => 'Ir. Siti Rahma, M.T.',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80',
                'description' => 'Laboratorium pengujian material konstruksi dan perilaku struktur bangunan.',
                'facilities' => ['Universal Testing Machine', 'Alat Uji Beton', 'Alat Ukur Struktur', 'Ruang Preparasi Sampel'],
            ],
            [
                'slug' => 'laboratorium-mesin-dan-manufaktur',
                'name' => 'Laboratorium Mesin & Manufaktur',
                'code' => 'LAB-MSN-01',
                'category' => 'Mesin',
                'location' => 'Gedung C, Lantai 1, R. C-101',
                'capacity' => 20,
                'head' => 'Dr. Eng. Budi Santoso, S.T., M.Eng.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80',
                'description' => 'Fasilitas praktikum proses manufaktur, CNC, dan perawatan mesin.',
                'facilities' => ['Mesin CNC', 'Mesin Bubut & Frais', 'Alat Ukur Presisi', 'Area Fabrikasi'],
            ],
            [
                'slug' => 'laboratorium-elektronika-dan-kendali',
                'name' => 'Laboratorium Elektronika & Kendali',
                'code' => 'LAB-ELK-01',
                'category' => 'Elektro',
                'location' => 'Gedung B, Lantai 2, R. B-203',
                'capacity' => 24,
                'head' => 'Hendra Wijaya, S.T., M.T.',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
                'description' => 'Praktikum rangkaian elektronika, sistem kendali, dan instrumentasi.',
                'facilities' => ['Oscilloscope', 'Trainer Kit Kendali', 'Power Supply', 'Komponen Elektronika'],
            ],
            [
                'slug' => 'laboratorium-desain-dan-studio-arsitektur',
                'name' => 'Laboratorium Desain & Studio Arsitektur',
                'code' => 'LAB-ARS-01',
                'category' => 'Arsitektur',
                'location' => 'Gedung D, Lantai 3, R. D-301',
                'capacity' => 35,
                'head' => 'Ar. Maya Putri, S.T., M.Ars.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
                'description' => 'Ruang studio untuk perancangan arsitektur, maket, dan visualisasi desain.',
                'facilities' => ['Meja Gambar', 'Ruang Maket', 'Printer Plotter', 'Perangkat Lunak Desain'],
            ],
        ];

        foreach ($laboratories as $laboratory) {
            Laboratory::updateOrCreate(
                ['slug' => $laboratory['slug']],
                array_merge($laboratory, ['is_active' => true]),
            );
        }
    }
}
