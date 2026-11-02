<?php

namespace Database\Factories;

use App\Models\ProductCollection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ProductCollection>
 */
class ProductCollectionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(2, true));

        return [
            'name' => ['fr' => $name, 'en' => $name],
            'slug' => Str::slug($name),
            'description' => ['fr' => fake()->sentence(), 'en' => fake()->sentence()],
            'is_published' => true,
            'is_highlighted' => false,
            'sort_order' => 0,
        ];
    }
}
