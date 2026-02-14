<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CountryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->country();

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'code_iso2' => strtoupper(fake()->unique()->lexify('??')),
            'code_iso3' => strtoupper(fake()->unique()->lexify('???')),
            'capital' => fake()->city(),
            'is_ceeac_member' => fake()->boolean(50),
            'is_active' => true,
        ];
    }
}
