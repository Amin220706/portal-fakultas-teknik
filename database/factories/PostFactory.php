<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'type' => Post::TYPE_NEWS,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 999999),
            'excerpt' => fake()->paragraph(),
            'body' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement(['Prestasi', 'Akademik', 'Kegiatan', 'Kerja Sama']),
            'author_name' => fake()->name(),
            'author_id' => User::factory(),
            'image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=1200&q=80',
            'is_featured' => false,
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function news(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_NEWS,
        ]);
    }

    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_ANNOUNCEMENT,
            'category' => fake()->randomElement(['Akademik', 'Kemahasiswaan', 'Layanan']),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
