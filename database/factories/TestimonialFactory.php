<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'occasion' => ['fr' => 'Mariage', 'en' => 'Wedding'],
            'quote' => ['fr' => fake()->sentence(12), 'en' => fake()->sentence(12)],
            'rating' => 5,
            'is_published' => true,
        ];
    }
}
