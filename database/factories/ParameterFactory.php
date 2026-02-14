<?php

namespace Database\Factories;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParameterFactory extends Factory
{
    public function definition(): array
    {
        $min = fake()->optional()->randomFloat(2, 0, 100);
        $max = fake()->optional()->randomFloat(2, 100, 10000);

        return [
            'code' => strtoupper(fake()->lexify('???')),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'category' => fake()->randomElement(['hydrology', 'quality', 'climate']),
            'default_unit_id' => Unit::factory(),
            'min_value' => $min,
            'max_value' => $max !== null && $min !== null && $max < $min ? $min : $max,
            'is_active' => true,
        ];
    }
}
