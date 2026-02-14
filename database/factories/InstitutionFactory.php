<?php

namespace Database\Factories;

use App\Enums\InstitutionType;
use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class InstitutionFactory extends Factory
{
    public function definition(): array
    {
        $countryCode = Country::query()->inRandomOrder()->value('code_iso2')
            ?? Country::factory()->create()->code_iso2;

        return [
            'name' => fake()->company(),
            'short_name' => strtoupper(fake()->lexify('???')),
            'code' => 'INST-' . strtoupper(fake()->lexify('???')),
            'type' => fake()->randomElement(InstitutionType::cases())->value,
            'country_code' => $countryCode,
            'description' => fake()->sentence(),
            'city' => fake()->city(),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'website' => fake()->url(),
            'is_active' => true,
        ];
    }
}
