<?php

namespace Database\Seeders;

use App\Models\AdminUnit;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Infrastructure;
use App\Models\Institution;
use App\Models\SubBasin;
use Illuminate\Database\Seeder;

class InfrastructuresSeeder extends Seeder
{
    public function run(): void
    {
        $countries = Country::all();
        $basins = Basin::all();
        $institutions = Institution::all();
        $types = ['dam', 'reservoir', 'pumping_station', 'treatment_plant', 'irrigation', 'borehole', 'other'];

        for ($i = 1; $i <= 18; $i++) {
            $country = $countries->random();
            $adminUnit = AdminUnit::where('country_id', $country->id)->inRandomOrder()->first();
            $basin = $basins->random();
            $subBasin = SubBasin::where('basin_id', $basin->id)->inRandomOrder()->first();
            $institution = $institutions->random();

            Infrastructure::updateOrCreate(
                ['code' => sprintf('INF-%04d', $i)],
                [
                    'name' => "Infrastructure {$i} {$country->name}",
                    'type' => $types[array_rand($types)],
                    'country_id' => $country->id,
                    'admin_unit_id' => $adminUnit?->id,
                    'basin_id' => $basin->id,
                    'sub_basin_id' => $subBasin?->id,
                    'institution_id' => $institution->id,
                    'longitude' => fake()->longitude(5, 35),
                    'latitude' => fake()->latitude(-15, 15),
                    'altitude' => fake()->numberBetween(0, 1600),
                    'geometry_type' => 'POINT',
                    'capacity' => fake()->numberBetween(10, 500),
                    'capacity_unit' => $i % 2 === 0 ? 'm3/s' : 'MW',
                    'year_built' => rand(1980, 2022),
                    'year_commissioned' => rand(1985, 2024),
                    'status' => $i % 5 === 0 ? 'planned' : 'operational',
                    'owner' => $institution->name,
                    'operator' => $institution->short_name ?? $institution->name,
                    'description' => 'Infrastructure stratégique pour la gestion de l\'eau.',
                    'technical_specs' => [
                        'risk_level' => $i % 4 === 0 ? 'medium' : 'low',
                        'monitoring' => true,
                    ],
                    'metadata' => [
                        'last_inspection' => now()->subMonths(rand(1, 24))->toDateString(),
                    ],
                ]
            );
        }

        $this->command->info('Infrastructures seeded (18 enregistrements).');
    }
}
