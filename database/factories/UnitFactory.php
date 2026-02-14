<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    public function definition(): array
    {
        $units = [
            ['code' => 'M3S', 'name' => 'Metre cube par seconde', 'symbol' => 'm3/s', 'dimension' => 'flow'],
            ['code' => 'MM', 'name' => 'Millimetre', 'symbol' => 'mm', 'dimension' => 'length'],
            ['code' => 'DEGC', 'name' => 'Degre Celsius', 'symbol' => 'degC', 'dimension' => 'temperature'],
            ['code' => 'MGL', 'name' => 'Milligramme par litre', 'symbol' => 'mg/L', 'dimension' => 'concentration'],
        ];

        $unit = fake()->randomElement($units);

        return [
            'code' => $unit['code'] . '-' . strtoupper(fake()->lexify('??')),
            'name' => $unit['name'],
            'symbol' => $unit['symbol'],
            'dimension' => $unit['dimension'],
            'conversion_factor' => 1,
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
