<?php

namespace Database\Seeders;

use App\Models\AdminUnit;
use App\Models\Basin;
use App\Models\Country;
use App\Models\RiverSegment;
use App\Models\SubBasin;
use Illuminate\Database\Seeder;

class GeographySeeder extends Seeder
{
    public function run(): void
    {
        $countries = Country::all();

        foreach ($countries as $country) {
            for ($regionIndex = 1; $regionIndex <= 2; $regionIndex++) {
                $regionCode = "{$country->code_iso2}-REG-{$regionIndex}";
                $region = AdminUnit::updateOrCreate(
                    ['code' => $regionCode],
                    [
                        'country_id' => $country->id,
                        'parent_id' => null,
                        'name' => "Region {$regionIndex} {$country->name}",
                        'name_en' => "Region {$regionIndex} {$country->name_en}",
                        'level' => 'region',
                        'level_order' => 2,
                        'area_km2' => 25000 + ($regionIndex * 3500),
                        'population' => 800000 + ($regionIndex * 120000),
                        'is_active' => true,
                    ]
                );

                for ($provinceIndex = 1; $provinceIndex <= 2; $provinceIndex++) {
                    $provinceCode = "{$country->code_iso2}-PR-{$regionIndex}{$provinceIndex}";
                    AdminUnit::updateOrCreate(
                        ['code' => $provinceCode],
                        [
                            'country_id' => $country->id,
                            'parent_id' => $region->id,
                            'name' => "Province {$regionIndex}.{$provinceIndex}",
                            'name_en' => "Province {$regionIndex}.{$provinceIndex}",
                            'level' => 'province',
                            'level_order' => 3,
                            'area_km2' => 8500 + ($provinceIndex * 900),
                            'population' => 320000 + ($provinceIndex * 90000),
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        $basins = Basin::all();
        foreach ($basins as $basin) {
            for ($i = 1; $i <= 2; $i++) {
                $subCode = "{$basin->code}-SB-{$i}";
                $subBasin = SubBasin::updateOrCreate(
                    ['code' => $subCode],
                    [
                        'basin_id' => $basin->id,
                        'name' => "Sous-bassin {$i} {$basin->name}",
                        'name_en' => "Sub-basin {$i} {$basin->name_en}",
                        'description' => "Sous-bassin prioritaire de {$basin->name}.",
                        'area_km2' => 35000 + ($i * 4500),
                        'is_active' => true,
                    ]
                );

                for ($j = 1; $j <= 2; $j++) {
                    $segmentCode = "{$subCode}-RS-{$j}";
                    RiverSegment::updateOrCreate(
                        ['code' => $segmentCode],
                        [
                            'sub_basin_id' => $subBasin->id,
                            'basin_id' => $basin->id,
                            'name' => "Troncon {$j} {$subBasin->name}",
                            'name_en' => "Segment {$j} {$subBasin->name_en}",
                            'type' => $j % 2 === 0 ? 'stream' : 'river',
                            'length_km' => 120 + ($j * 25),
                            'strahler_order' => 3 + $j,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        $this->command->info('Géographie seedée: admin_units, sub_basins, river_segments.');
    }
}
