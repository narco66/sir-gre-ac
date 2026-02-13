<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    public function definition(): array
    {
        $units = [
            ['name' => 'Mètre cube par seconde', 'symbol' => 'm3/s', 'category' => 'debit'],
            ['name' => 'Millimètre', 'symbol' => 'mm', 'category' => 'longueur'],
            ['name' => 'Degré Celsius', 'symbol' => '°C', 'category' => 'temperature'],
            ['name' => 'Milligramme par litre', 'symbol' => 'mg/L', 'category' => 'concentration'],
        ];

        $unit = fake()->randomElement($units);

        return [
            'name' => $unit['name'],
            'symbol' => $unit['symbol'],
            'category' => $unit['category'],
            'description' => fake()->sentence(),
        ];
    }
}
