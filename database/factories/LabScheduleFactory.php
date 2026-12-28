<?php

namespace Database\Factories;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LabSchedule>
 */
class LabScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'laboratory_id' => Laboratory::factory(),
            'activity' => 'Praktikum '.fake()->words(2, true),
            'borrower' => 'Prodi Teknik '.fake()->randomElement(['Informatika', 'Sipil', 'Mesin', 'Elektro']),
            'date' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'start_time' => '08:00:00',
            'end_time' => '10:30:00',
            'status' => LabSchedule::STATUS_PENDING,
            'notes' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LabSchedule::STATUS_APPROVED,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LabSchedule::STATUS_REJECTED,
        ]);
    }
}
