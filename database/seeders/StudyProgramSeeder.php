<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['name' => 'Teknik Sipil', 'degree' => 'S1', 'icon' => 'apartment', 'description' => 'Mengkaji perancangan, pembangunan, dan pemeliharaan infrastruktur seperti gedung, jembatan, dan jalan.', 'accreditation' => 'Unggul'],
            ['name' => 'Teknik Mesin', 'degree' => 'S1', 'icon' => 'precision_manufacturing', 'description' => 'Fokus pada perancangan, manufaktur, dan pemeliharaan sistem mekanik serta konversi energi.', 'accreditation' => 'Baik Sekali'],
            ['name' => 'Teknik Elektro', 'degree' => 'S1', 'icon' => 'bolt', 'description' => 'Mempelajari sistem tenaga, elektronika, kendali, dan telekomunikasi untuk kebutuhan industri modern.', 'accreditation' => 'Unggul'],
            ['name' => 'Teknik Informatika', 'degree' => 'S1', 'icon' => 'terminal', 'description' => 'Mengembangkan kompetensi rekayasa perangkat lunak, kecerdasan buatan, dan sistem informasi.', 'accreditation' => 'Baik Sekali'],
            ['name' => 'Teknik Arsitektur', 'degree' => 'S1', 'icon' => 'architecture', 'description' => 'Menyatukan aspek estetika, fungsi, dan teknis dalam perancangan bangunan dan lingkungan.', 'accreditation' => 'Baik'],
            ['name' => 'Teknik Industri', 'degree' => 'S1', 'icon' => 'factory', 'description' => 'Mengoptimalkan sistem terintegrasi manusia, material, informasi, peralatan, dan energi.', 'accreditation' => 'Baik Sekali'],
        ];

        foreach ($programs as $index => $program) {
            StudyProgram::updateOrCreate(
                ['slug' => Str::slug($program['name'])],
                array_merge($program, ['sort_order' => $index + 1, 'is_active' => true]),
            );
        }
    }
}
