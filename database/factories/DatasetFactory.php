<?php

namespace Database\Factories;

use App\Enums\DataClassification;
use App\Enums\WorkflowState;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

class DatasetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'DS-' . strtoupper(fake()->lexify('???')) . '-' . fake()->year(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'institution_id' => Institution::factory(),
            'status' => WorkflowState::DRAFT,
            'classification' => fake()->randomElement(DataClassification::cases()),
            'license' => fake()->randomElement(['CC-BY-4.0', 'CC-BY-SA-4.0', 'ODbL-1.0', null]),
            'source' => fake()->company(),
            'keywords' => fake()->words(5),
            'temporal_start' => fake()->dateTimeBetween('-10 years', '-1 year'),
            'temporal_end' => fake()->dateTimeBetween('-1 year', 'now'),
            'version' => 1,
            'quality_score' => fake()->optional()->numberBetween(0, 100),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WorkflowState::PUBLISHED,
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WorkflowState::DRAFT,
        ]);
    }
}
