<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Robe '.ucfirst(fake()->unique()->word());

        return [
            'name' => ['fr' => $name, 'en' => $name.' dress'],
            'slug' => Str::slug($name),
            'description' => ['fr' => fake()->paragraph(), 'en' => fake()->paragraph()],
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (): array => ['is_published' => false]);
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['is_featured' => true]);
    }
}
