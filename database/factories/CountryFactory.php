<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CountryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->country(),
            'iso_code' => strtoupper(fake()->lexify('??')),
            'iso_code_3' => strtoupper(fake()->lexify('???')),
            'is_ceeac_member' => fake()->boolean(50),
        ];
    }
}
