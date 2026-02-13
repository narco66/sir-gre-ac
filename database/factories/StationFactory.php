<?php

namespace Database\Factories;

use App\Enums\StationType;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

class StationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'ST-' . strtoupper(fake()->lexify('???')) . '-' . fake()->numerify('###'),
            'name' => fake()->city() . ' Station',
            'description' => fake()->sentence(),
            'type' => fake()->randomElement(StationType::cases()),
            'latitude' => fake()->latitude(-15, 15),
            'longitude' => fake()->longitude(5, 35),
            'altitude' => fake()->optional()->numberBetween(0, 2000),
            'srid' => 4326,
            'country_id' => Country::factory(),
            'basin_id' => null,
            'institution_id' => Institution::factory(),
            'waterbody' => fake()->optional()->word(),
            'operator' => fake()->optional()->company(),
            'installation_date' => fake()->optional()->dateTimeBetween('-30 years', '-1 year'),
            'is_active' => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
