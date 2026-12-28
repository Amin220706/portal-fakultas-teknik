<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'eyebrow' => 'Fakultas Teknik',
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80',
            'primary_label' => 'Jelajahi Program Studi',
            'primary_url' => '/program-studi',
            'secondary_label' => 'Profil Fakultas',
            'secondary_url' => '/profil',
            'sort_order' => fake()->numberBetween(0, 50),
            'is_active' => true,
        ];
    }
}
