<?php

namespace Database\Seeders;

use App\Models\QualityRule;
use Illuminate\Database\Seeder;

/**
 * Seeder pour les règles de qualité de base
 */
class QualityRulesSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            // ================================================================
            // VALIDITÉ
            // ================================================================
            [
                'code' => 'VAL_COORD_RANGE',
                'name' => 'Coordonnées dans les limites Afrique Centrale',
                'description' => 'Vérifie que les coordonnées sont dans les limites de l\'Afrique Centrale',
                'category' => 'validity',
                'severity' => 'critical',
                'target_entity' => 'station',
                'rule_expression' => [
                    'type' => 'range',
                    'field' => 'coordinates',
                    'lat_min' => -18,
                    'lat_max' => 15,
                    'lon_min' => 5,
                    'lon_max' => 35,
                ],
                'error_message' => 'Les coordonnées sont en dehors des limites de l\'Afrique Centrale',
                'execution_order' => 10,
            ],
            [
                'code' => 'VAL_MEASURE_POSITIVE',
                'name' => 'Valeur de mesure positive',
                'description' => 'Vérifie que les valeurs de mesure sont positives (pour les paramètres qui l\'exigent)',
                'category' => 'validity',
                'severity' => 'critical',
                'target_entity' => 'measurement',
                'rule_expression' => [
                    'type' => 'comparison',
                    'field' => 'value',
                    'operator' => '>=',
                    'value' => 0,
                ],
                'error_message' => 'La valeur de mesure ne peut pas être négative',
                'execution_order' => 20,
            ],
            [
                'code' => 'VAL_DATE_NOT_FUTURE',
                'name' => 'Date de mesure non future',
                'description' => 'Vérifie que la date de mesure n\'est pas dans le futur',
                'category' => 'validity',
                'severity' => 'critical',
                'target_entity' => 'measurement',
                'rule_expression' => [
                    'type' => 'date_comparison',
                    'field' => 'measured_at',
                    'operator' => '<=',
                    'value' => 'now',
                ],
                'error_message' => 'La date de mesure ne peut pas être dans le futur',
                'execution_order' => 30,
            ],
            [
                'code' => 'VAL_PARAM_RANGE',
                'name' => 'Valeur dans la plage du paramètre',
                'description' => 'Vérifie que la valeur est dans la plage définie pour le paramètre',
                'category' => 'validity',
                'severity' => 'warning',
                'target_entity' => 'measurement',
                'rule_expression' => [
                    'type' => 'parameter_range',
                    'use_parameter_bounds' => true,
                ],
                'error_message' => 'La valeur est en dehors de la plage physiquement possible',
                'execution_order' => 40,
            ],

            // ================================================================
            // COMPLÉTUDE
            // ================================================================
            [
                'code' => 'COMP_STATION_REQUIRED',
                'name' => 'Champs obligatoires station',
                'description' => 'Vérifie que tous les champs obligatoires d\'une station sont remplis',
                'category' => 'completeness',
                'severity' => 'critical',
                'target_entity' => 'station',
                'rule_expression' => [
                    'type' => 'required_fields',
                    'fields' => ['code', 'name', 'type', 'country_id', 'institution_id', 'longitude', 'latitude'],
                ],
                'error_message' => 'Certains champs obligatoires sont manquants',
                'execution_order' => 50,
            ],
            [
                'code' => 'COMP_DATASET_METADATA',
                'name' => 'Métadonnées minimales du dataset',
                'description' => 'Vérifie que le dataset possède les métadonnées minimales',
                'category' => 'completeness',
                'severity' => 'warning',
                'target_entity' => 'dataset',
                'rule_expression' => [
                    'type' => 'required_fields',
                    'fields' => ['title', 'description', 'institution_id', 'classification'],
                ],
                'error_message' => 'Métadonnées incomplètes',
                'execution_order' => 60,
            ],

            // ================================================================
            // COHÉRENCE
            // ================================================================
            [
                'code' => 'COH_STATION_BASIN',
                'name' => 'Cohérence station-bassin',
                'description' => 'Vérifie que la station est géographiquement dans le bassin déclaré',
                'category' => 'consistency',
                'severity' => 'warning',
                'target_entity' => 'station',
                'rule_expression' => [
                    'type' => 'spatial_contains',
                    'point_field' => 'geom',
                    'polygon_table' => 'basins',
                    'polygon_id_field' => 'basin_id',
                ],
                'error_message' => 'La station n\'est pas située dans le bassin déclaré',
                'execution_order' => 70,
            ],
            [
                'code' => 'COH_STATION_COUNTRY',
                'name' => 'Cohérence station-pays',
                'description' => 'Vérifie que la station est géographiquement dans le pays déclaré',
                'category' => 'consistency',
                'severity' => 'critical',
                'target_entity' => 'station',
                'rule_expression' => [
                    'type' => 'spatial_contains',
                    'point_field' => 'geom',
                    'polygon_table' => 'countries',
                    'polygon_id_field' => 'country_id',
                ],
                'error_message' => 'La station n\'est pas située dans le pays déclaré',
                'execution_order' => 80,
            ],

            // ================================================================
            // UNICITÉ
            // ================================================================
            [
                'code' => 'UNI_STATION_CODE',
                'name' => 'Unicité du code station',
                'description' => 'Vérifie que le code de station est unique',
                'category' => 'uniqueness',
                'severity' => 'critical',
                'target_entity' => 'station',
                'rule_expression' => [
                    'type' => 'unique',
                    'field' => 'code',
                    'table' => 'stations',
                ],
                'error_message' => 'Le code station existe déjà',
                'execution_order' => 90,
            ],
            [
                'code' => 'UNI_MEASURE_DUPLICATE',
                'name' => 'Pas de doublon de mesure',
                'description' => 'Vérifie qu\'il n\'y a pas de doublon (station + paramètre + timestamp)',
                'category' => 'uniqueness',
                'severity' => 'critical',
                'target_entity' => 'measurement',
                'rule_expression' => [
                    'type' => 'unique_composite',
                    'fields' => ['station_id', 'parameter_id', 'measured_at'],
                    'table' => 'measurements',
                ],
                'error_message' => 'Une mesure existe déjà pour cette station, ce paramètre et cette date',
                'execution_order' => 100,
            ],

            // ================================================================
            // ACTUALITÉ
            // ================================================================
            [
                'code' => 'TIME_DATASET_UPDATE',
                'name' => 'Dataset mis à jour récemment',
                'description' => 'Vérifie que le dataset a été mis à jour selon sa fréquence déclarée',
                'category' => 'timeliness',
                'severity' => 'info',
                'target_entity' => 'dataset',
                'rule_expression' => [
                    'type' => 'update_frequency',
                    'frequency_field' => 'update_frequency',
                    'last_update_field' => 'last_updated_at',
                ],
                'error_message' => 'Le dataset n\'a pas été mis à jour selon sa fréquence déclarée',
                'execution_order' => 110,
            ],

            // ================================================================
            // SPATIAL
            // ================================================================
            [
                'code' => 'SPAT_VALID_GEOM',
                'name' => 'Géométrie valide',
                'description' => 'Vérifie que la géométrie est valide (ST_IsValid)',
                'category' => 'spatial',
                'severity' => 'critical',
                'target_entity' => 'station',
                'rule_expression' => [
                    'type' => 'postgis_valid',
                    'geom_field' => 'geom',
                ],
                'error_message' => 'La géométrie n\'est pas valide',
                'execution_order' => 120,
            ],
        ];

        foreach ($rules as $rule) {
            QualityRule::updateOrCreate(
                ['code' => $rule['code']],
                $rule
            );
        }

        $this->command->info('Règles de qualité créées avec succès (' . count($rules) . ' règles).');
    }
}
