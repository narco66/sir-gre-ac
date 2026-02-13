<?php

namespace Database\Factories;

use App\Enums\InstitutionType;
use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class InstitutionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'short_name' => strtoupper(fake()->lexify('???')),
            'code' => 'INST-' . strtoupper(fake()->lexify('???')),
            'type' => fake()->randomElement(InstitutionType::cases()),
            'country_id' => Country::factory(),
            'description' => fake()->sentence(),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'website' => fake()->url(),
            'is_active' => true,
        ];
    }
}
