<?php

namespace Database\Factories;

use App\Models\Laboratory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Laboratory>
 */
class LaboratoryFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Laboratorium '.fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 99999),
            'code' => fake()->unique()->bothify('LAB-???-##'),
            'category' => fake()->randomElement(['Komputer', 'Sipil', 'Mesin', 'Elektro', 'Arsitektur']),
            'location' => 'Gedung A, Lantai '.fake()->numberBetween(1, 4),
            'capacity' => fake()->numberBetween(15, 50),
            'head' => fake()->name().', M.T.',
            'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80',
            'description' => fake()->paragraph(),
            'facilities' => [fake()->words(2, true), fake()->words(2, true)],
            'is_active' => true,
        ];
    }
}
