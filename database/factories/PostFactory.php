<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => ['fr' => $title, 'en' => $title],
            'slug' => Str::slug($title),
            'excerpt' => ['fr' => fake()->sentence(), 'en' => fake()->sentence()],
            'body' => ['fr' => fake()->paragraphs(2, true), 'en' => fake()->paragraphs(2, true)],
            'event_date' => fake()->dateTimeBetween('-1 year'),
            'location' => fake()->city(),
            'is_published' => true,
        ];
    }
}
