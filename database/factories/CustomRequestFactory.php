<?php

namespace Database\Factories;

use App\Enums\CustomRequestStatus;
use App\Models\CustomRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomRequest>
 */
class CustomRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'occasion' => 'Mariage',
            'description' => fake()->paragraph(),
            'status' => CustomRequestStatus::New,
            'locale' => 'fr',
        ];
    }
}
