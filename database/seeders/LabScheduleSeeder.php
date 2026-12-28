<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Database\Seeder;

class LabScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            ['lab' => 'Laboratorium Komputer Dasar', 'activity' => 'Praktikum Algoritma & Pemrograman', 'borrower' => 'Prodi Teknik Informatika', 'date' => '2026-04-28', 'time' => '08:00 - 10:30', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'Laboratorium Jaringan Komputer', 'activity' => 'Praktikum Jaringan Komputer', 'borrower' => 'Prodi Teknik Informatika', 'date' => '2026-04-28', 'time' => '13:00 - 15:30', 'status' => LabSchedule::STATUS_PENDING],
            ['lab' => 'Laboratorium Material & Struktur', 'activity' => 'Pengujian Sampel Beton', 'borrower' => 'Prodi Teknik Sipil', 'date' => '2026-04-29', 'time' => '09:00 - 12:00', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'Laboratorium Mesin & Manufaktur', 'activity' => 'Praktikum Proses Manufaktur', 'borrower' => 'Prodi Teknik Mesin', 'date' => '2026-04-29', 'time' => '13:00 - 16:00', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'Laboratorium Elektronika & Kendali', 'activity' => 'Praktikum Sistem Kendali', 'borrower' => 'Prodi Teknik Elektro', 'date' => '2026-04-30', 'time' => '08:00 - 11:00', 'status' => LabSchedule::STATUS_PENDING],
            ['lab' => 'Laboratorium Desain & Studio Arsitektur', 'activity' => 'Studio Perancangan Arsitektur', 'borrower' => 'Prodi Teknik Arsitektur', 'date' => '2026-04-30', 'time' => '10:00 - 15:00', 'status' => LabSchedule::STATUS_APPROVED],
            ['lab' => 'Laboratorium Komputer Dasar', 'activity' => 'Pelatihan Software Desain', 'borrower' => 'Himpunan Mahasiswa Teknik', 'date' => '2026-05-02', 'time' => '09:00 - 12:00', 'status' => LabSchedule::STATUS_REJECTED],
        ];

        $laboratories = Laboratory::all()->keyBy('name');

        foreach ($schedules as $schedule) {
            $laboratory = $laboratories->get($schedule['lab']);

            if (! $laboratory) {
                continue;
            }

            [$startTime, $endTime] = array_map(
                fn (string $time): string => trim($time).':00',
                explode(' - ', $schedule['time']),
            );

            LabSchedule::updateOrCreate(
                [
                    'laboratory_id' => $laboratory->id,
                    'activity' => $schedule['activity'],
                    'date' => $schedule['date'],
                ],
                [
                    'borrower' => $schedule['borrower'],
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'status' => $schedule['status'],
                ],
            );
        }
    }
}
