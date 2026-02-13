<?php

namespace Database\Seeders;

use App\Enums\StationType;
use App\Models\AdminUnit;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Institution;
use App\Models\RiverSegment;
use App\Models\Station;
use App\Models\SubBasin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StationsSeeder extends Seeder
{
    public function run(): void
    {
        $countries = Country::all();
        $basins = Basin::all();
        $institutions = Institution::all();
        $types = StationType::cases();

        for ($i = 1; $i <= 30; $i++) {
            $country = $countries->random();
            $adminUnit = AdminUnit::where('country_id', $country->id)->inRandomOrder()->first();
            $basin = $basins->random();
            $subBasin = SubBasin::where('basin_id', $basin->id)->inRandomOrder()->first();
            $riverSegment = $subBasin
                ? RiverSegment::where('sub_basin_id', $subBasin->id)->inRandomOrder()->first()
                : null;
            $institution = $institutions->random();

            Station::updateOrCreate(
                ['code' => sprintf('ST-%04d', $i)],
                [
                    'name' => "Station {$country->name} {$i}",
                    'name_local' => "Station locale {$i}",
                    'type' => $types[array_rand($types)]->value,
                    'country_id' => $country->id,
                    'admin_unit_id' => $adminUnit?->id,
                    'basin_id' => $basin->id,
                    'sub_basin_id' => $subBasin?->id,
                    'river_segment_id' => $riverSegment?->id,
                    'institution_id' => $institution->id,
                    'longitude' => fake()->longitude(5, 35),
                    'latitude' => fake()->latitude(-15, 15),
                    'altitude' => fake()->numberBetween(0, 1800),
                    'srid' => 4326,
                    'start_date' => now()->subYears(rand(5, 25))->toDateString(),
                    'status' => $i % 6 === 0 ? 'inactive' : 'active',
                    'description' => 'Station de mesure hydrologique prioritaire.',
                    'metadata' => [
                        'operator' => $institution->short_name ?? $institution->name,
                        'river' => $basin->name,
                        'maintenance_cycle' => 'quarterly',
                    ],
                ]
            );
        }

        $this->command->info('Stations seeded (30 enregistrements).');
    }
}
