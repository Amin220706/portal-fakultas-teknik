<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Teknik '.fake()->unique()->randomElement(['Sipil', 'Mesin', 'Elektro', 'Informatika', 'Arsitektur', 'Industri', 'Kimia', 'Lingkungan']);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 99999),
            'degree' => 'S1',
            'icon' => 'school',
            'description' => fake()->paragraph(),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali', 'Baik']),
            'sort_order' => fake()->numberBetween(0, 50),
            'is_active' => true,
        ];
    }
}
