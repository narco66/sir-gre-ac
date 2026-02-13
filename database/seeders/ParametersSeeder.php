<?php

namespace Database\Seeders;

use App\Models\Parameter;
use App\Models\Unit;
use Illuminate\Database\Seeder;

/**
 * Seeder pour les paramètres mesurés
 */
class ParametersSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les IDs des unités
        $units = Unit::pluck('id', 'code')->toArray();

        $parameters = [
            // ================================================================
            // HYDROLOGIE
            // ================================================================
            [
                'code' => 'Q',
                'name' => 'Débit',
                'name_en' => 'Discharge',
                'category' => 'hydrology',
                'default_unit_code' => 'm3_s',
                'min_value' => 0,
                'description' => 'Débit volumique du cours d\'eau',
            ],
            [
                'code' => 'H',
                'name' => 'Hauteur d\'eau',
                'name_en' => 'Water level',
                'category' => 'hydrology',
                'default_unit_code' => 'm',
                'description' => 'Niveau d\'eau par rapport à une échelle de référence',
            ],
            [
                'code' => 'V',
                'name' => 'Vitesse d\'écoulement',
                'name_en' => 'Flow velocity',
                'category' => 'hydrology',
                'default_unit_code' => 'm',
                'min_value' => 0,
                'description' => 'Vitesse de l\'écoulement (m/s)',
            ],

            // ================================================================
            // QUALITÉ DE L'EAU
            // ================================================================
            [
                'code' => 'T_EAU',
                'name' => 'Température de l\'eau',
                'name_en' => 'Water temperature',
                'category' => 'quality',
                'default_unit_code' => 'degC',
                'min_value' => 0,
                'max_value' => 50,
                'description' => 'Température de l\'eau',
            ],
            [
                'code' => 'PH',
                'name' => 'pH',
                'name_en' => 'pH',
                'category' => 'quality',
                'default_unit_code' => 'pH',
                'min_value' => 0,
                'max_value' => 14,
                'alert_threshold_low' => 6.5,
                'alert_threshold_high' => 8.5,
                'description' => 'Potentiel hydrogène',
            ],
            [
                'code' => 'COND',
                'name' => 'Conductivité électrique',
                'name_en' => 'Electrical conductivity',
                'category' => 'quality',
                'default_unit_code' => 'uS_cm',
                'min_value' => 0,
                'description' => 'Conductivité électrique de l\'eau',
            ],
            [
                'code' => 'TURB',
                'name' => 'Turbidité',
                'name_en' => 'Turbidity',
                'category' => 'quality',
                'default_unit_code' => 'NTU',
                'min_value' => 0,
                'alert_threshold_high' => 5,
                'description' => 'Turbidité de l\'eau',
            ],
            [
                'code' => 'O2_DIS',
                'name' => 'Oxygène dissous',
                'name_en' => 'Dissolved oxygen',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'max_value' => 20,
                'alert_threshold_low' => 5,
                'description' => 'Concentration en oxygène dissous',
            ],
            [
                'code' => 'MES',
                'name' => 'Matières en suspension',
                'name_en' => 'Suspended solids',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'description' => 'Concentration en matières en suspension',
            ],
            [
                'code' => 'DBO5',
                'name' => 'Demande biochimique en oxygène',
                'name_en' => 'Biochemical oxygen demand',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'description' => 'DBO5 - indicateur de pollution organique',
            ],
            [
                'code' => 'DCO',
                'name' => 'Demande chimique en oxygène',
                'name_en' => 'Chemical oxygen demand',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'description' => 'DCO - indicateur de matière oxydable',
            ],
            [
                'code' => 'NH4',
                'name' => 'Ammonium',
                'name_en' => 'Ammonium',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'description' => 'Concentration en ions ammonium',
            ],
            [
                'code' => 'NO3',
                'name' => 'Nitrates',
                'name_en' => 'Nitrates',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'alert_threshold_high' => 50,
                'description' => 'Concentration en nitrates',
            ],
            [
                'code' => 'PO4',
                'name' => 'Phosphates',
                'name_en' => 'Phosphates',
                'category' => 'quality',
                'default_unit_code' => 'mg_l',
                'min_value' => 0,
                'description' => 'Concentration en phosphates',
            ],

            // ================================================================
            // CLIMATOLOGIE
            // ================================================================
            [
                'code' => 'PRCP',
                'name' => 'Précipitations',
                'name_en' => 'Precipitation',
                'category' => 'climate',
                'default_unit_code' => 'mm_j',
                'min_value' => 0,
                'description' => 'Hauteur de précipitations',
            ],
            [
                'code' => 'T_AIR',
                'name' => 'Température de l\'air',
                'name_en' => 'Air temperature',
                'category' => 'climate',
                'default_unit_code' => 'degC',
                'min_value' => -20,
                'max_value' => 50,
                'description' => 'Température de l\'air',
            ],
            [
                'code' => 'ETP',
                'name' => 'Évapotranspiration potentielle',
                'name_en' => 'Potential evapotranspiration',
                'category' => 'climate',
                'default_unit_code' => 'mm_j',
                'min_value' => 0,
                'description' => 'ETP journalière',
            ],
            [
                'code' => 'HR',
                'name' => 'Humidité relative',
                'name_en' => 'Relative humidity',
                'category' => 'climate',
                'default_unit_code' => 'percent',
                'min_value' => 0,
                'max_value' => 100,
                'description' => 'Humidité relative de l\'air',
            ],

            // ================================================================
            // EAUX SOUTERRAINES
            // ================================================================
            [
                'code' => 'PIEZO',
                'name' => 'Niveau piézométrique',
                'name_en' => 'Piezometric level',
                'category' => 'groundwater',
                'default_unit_code' => 'm',
                'description' => 'Niveau de la nappe par rapport à une référence',
            ],
            [
                'code' => 'PROF_NAPPE',
                'name' => 'Profondeur de la nappe',
                'name_en' => 'Groundwater depth',
                'category' => 'groundwater',
                'default_unit_code' => 'm',
                'min_value' => 0,
                'description' => 'Profondeur de la nappe par rapport au sol',
            ],
        ];

        foreach ($parameters as $param) {
            $unitCode = $param['default_unit_code'] ?? null;
            unset($param['default_unit_code']);

            $param['default_unit_id'] = $unitCode ? ($units[$unitCode] ?? null) : null;

            Parameter::updateOrCreate(
                ['code' => $param['code']],
                $param
            );
        }

        $this->command->info('Paramètres créés avec succès (' . count($parameters) . ' paramètres).');
    }
}
