<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => Page::TYPE_LEADER,
            'title' => 'Sambutan Pimpinan',
            'slug' => fake()->unique()->slug(3),
            'subtitle' => fake()->name().', Dekan Fakultas Teknik',
            'body' => fake()->paragraphs(2, true),
            'items' => null,
            'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
        ];
    }

    public function visionMission(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Page::TYPE_VISION_MISSION,
            'title' => 'Visi & Misi',
            'subtitle' => null,
            'photo' => null,
            'items' => [
                'missions' => [fake()->sentence(), fake()->sentence()],
            ],
        ]);
    }
}
