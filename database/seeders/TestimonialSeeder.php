<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['name' => 'Rina Putri, S.T.', 'role' => 'Alumni Teknik Informatika, Software Engineer', 'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80', 'quote' => 'Pembelajaran di FT sangat aplikatif. Dosen mendorong kami untuk terlibat proyek nyata sehingga siap masuk dunia kerja.'],
            ['name' => 'Dimas Pratama', 'role' => 'Mahasiswa Teknik Mesin, Angkatan 2023', 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80', 'quote' => 'Fasilitas laboratorium lengkap dan suasana akademiknya mendukung. Saya banyak belajar lewat praktikum dan riset bersama dosen.'],
            ['name' => 'Ir. Budi Hartono, M.Eng.', 'role' => 'Mitra Industri, PT Teknologi Nusantara', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80', 'quote' => 'Lulusan Fakultas Teknik memiliki dasar teknis yang kuat dan sikap profesional. Kolaborasi riset dengan FT berjalan sangat baik.'],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                array_merge($testimonial, ['sort_order' => $index + 1, 'is_active' => true]),
            );
        }
    }
}
