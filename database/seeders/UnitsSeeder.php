<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

/**
 * Seeder pour les unités de mesure
 */
class UnitsSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            // Débits
            [
                'code' => 'm3_s',
                'name' => 'Mètre cube par seconde',
                'symbol' => 'm³/s',
                'dimension' => 'flow',
                'conversion_factor' => 1,
                'base_unit_code' => null,
                'description' => 'Unité SI de débit volumique',
            ],
            [
                'code' => 'l_s',
                'name' => 'Litre par seconde',
                'symbol' => 'L/s',
                'dimension' => 'flow',
                'conversion_factor' => 0.001,
                'base_unit_code' => 'm3_s',
            ],
            [
                'code' => 'm3_h',
                'name' => 'Mètre cube par heure',
                'symbol' => 'm³/h',
                'dimension' => 'flow',
                'conversion_factor' => 0.000277778,
                'base_unit_code' => 'm3_s',
            ],
            [
                'code' => 'm3_j',
                'name' => 'Mètre cube par jour',
                'symbol' => 'm³/j',
                'dimension' => 'flow',
                'conversion_factor' => 0.0000115741,
                'base_unit_code' => 'm3_s',
            ],

            // Longueurs / Hauteurs
            [
                'code' => 'm',
                'name' => 'Mètre',
                'symbol' => 'm',
                'dimension' => 'length',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'cm',
                'name' => 'Centimètre',
                'symbol' => 'cm',
                'dimension' => 'length',
                'conversion_factor' => 0.01,
                'base_unit_code' => 'm',
            ],
            [
                'code' => 'mm',
                'name' => 'Millimètre',
                'symbol' => 'mm',
                'dimension' => 'length',
                'conversion_factor' => 0.001,
                'base_unit_code' => 'm',
            ],
            [
                'code' => 'km',
                'name' => 'Kilomètre',
                'symbol' => 'km',
                'dimension' => 'length',
                'conversion_factor' => 1000,
                'base_unit_code' => 'm',
            ],

            // Surfaces
            [
                'code' => 'm2',
                'name' => 'Mètre carré',
                'symbol' => 'm²',
                'dimension' => 'area',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'km2',
                'name' => 'Kilomètre carré',
                'symbol' => 'km²',
                'dimension' => 'area',
                'conversion_factor' => 1000000,
                'base_unit_code' => 'm2',
            ],
            [
                'code' => 'ha',
                'name' => 'Hectare',
                'symbol' => 'ha',
                'dimension' => 'area',
                'conversion_factor' => 10000,
                'base_unit_code' => 'm2',
            ],

            // Volumes
            [
                'code' => 'm3',
                'name' => 'Mètre cube',
                'symbol' => 'm³',
                'dimension' => 'volume',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'l',
                'name' => 'Litre',
                'symbol' => 'L',
                'dimension' => 'volume',
                'conversion_factor' => 0.001,
                'base_unit_code' => 'm3',
            ],
            [
                'code' => 'Mm3',
                'name' => 'Million de mètres cubes',
                'symbol' => 'Mm³',
                'dimension' => 'volume',
                'conversion_factor' => 1000000,
                'base_unit_code' => 'm3',
            ],

            // Températures
            [
                'code' => 'degC',
                'name' => 'Degré Celsius',
                'symbol' => '°C',
                'dimension' => 'temperature',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],

            // Concentrations
            [
                'code' => 'mg_l',
                'name' => 'Milligramme par litre',
                'symbol' => 'mg/L',
                'dimension' => 'concentration',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'g_l',
                'name' => 'Gramme par litre',
                'symbol' => 'g/L',
                'dimension' => 'concentration',
                'conversion_factor' => 1000,
                'base_unit_code' => 'mg_l',
            ],
            [
                'code' => 'ug_l',
                'name' => 'Microgramme par litre',
                'symbol' => 'µg/L',
                'dimension' => 'concentration',
                'conversion_factor' => 0.001,
                'base_unit_code' => 'mg_l',
            ],

            // pH
            [
                'code' => 'pH',
                'name' => 'pH',
                'symbol' => 'pH',
                'dimension' => 'ph',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],

            // Conductivité
            [
                'code' => 'uS_cm',
                'name' => 'Microsiemens par centimètre',
                'symbol' => 'µS/cm',
                'dimension' => 'conductivity',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'mS_cm',
                'name' => 'Millisiemens par centimètre',
                'symbol' => 'mS/cm',
                'dimension' => 'conductivity',
                'conversion_factor' => 1000,
                'base_unit_code' => 'uS_cm',
            ],

            // Turbidité
            [
                'code' => 'NTU',
                'name' => 'Nephelometric Turbidity Unit',
                'symbol' => 'NTU',
                'dimension' => 'turbidity',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],

            // Précipitations
            [
                'code' => 'mm_j',
                'name' => 'Millimètre par jour',
                'symbol' => 'mm/j',
                'dimension' => 'precipitation',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'mm_h',
                'name' => 'Millimètre par heure',
                'symbol' => 'mm/h',
                'dimension' => 'precipitation_intensity',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],

            // Pourcentage
            [
                'code' => 'percent',
                'name' => 'Pourcentage',
                'symbol' => '%',
                'dimension' => 'ratio',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],

            // Puissance
            [
                'code' => 'MW',
                'name' => 'Mégawatt',
                'symbol' => 'MW',
                'dimension' => 'power',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
            [
                'code' => 'GWh',
                'name' => 'Gigawattheure',
                'symbol' => 'GWh',
                'dimension' => 'energy',
                'conversion_factor' => 1,
                'base_unit_code' => null,
            ],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(
                ['code' => $unit['code']],
                $unit
            );
        }

        $this->command->info('Unités de mesure créées avec succès (' . count($units) . ' unités).');
    }
}
