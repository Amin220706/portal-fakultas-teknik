<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => '#'],
            ['label' => 'E-Learning', 'url' => '#'],
            ['label' => 'Perpustakaan Digital', 'url' => '#'],
            ['label' => 'Repository Skripsi', 'url' => '#'],
            ['label' => 'Tracer Study', 'url' => '#'],
            ['label' => 'Sistem Informasi Alumni', 'url' => '#'],
        ];

        foreach ($links as $index => $link) {
            SiteLink::updateOrCreate(
                ['label' => $link['label']],
                array_merge($link, ['sort_order' => $index + 1, 'is_active' => true]),
            );
        }
    }
}
