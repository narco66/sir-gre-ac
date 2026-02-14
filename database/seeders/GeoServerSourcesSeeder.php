<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\GeoServerSource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class GeoServerSourcesSeeder extends Seeder
{
    public function run(): void
    {
        $workspace = (string) config('geoserver.workspace_default', 'sir_gre_ac');
        $templates = [
            [
                'theme' => 'hydrographie',
                'layer_name' => 'hydrographie_rivieres',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'line',
                'srid' => 4326,
                'strategy' => 'FULL_REFRESH',
                'incremental_field' => null,
                'page_size' => 500,
                'enabled' => true,
                'priority' => 10,
            ],
            [
                'theme' => 'hydrographie',
                'layer_name' => 'hydrographie_bassins',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'polygon',
                'srid' => 4326,
                'strategy' => 'FULL_REFRESH',
                'incremental_field' => null,
                'page_size' => 500,
                'enabled' => true,
                'priority' => 20,
            ],
            [
                'theme' => 'stations',
                'layer_name' => 'stations_hydromet',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'point',
                'srid' => 4326,
                'strategy' => 'INCREMENTAL',
                'incremental_field' => 'updated_at',
                'page_size' => 500,
                'enabled' => true,
                'priority' => 30,
            ],
            [
                'theme' => 'qualite',
                'layer_name' => 'qualite_eau_mesures',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'point',
                'srid' => 4326,
                'strategy' => 'INCREMENTAL',
                'incremental_field' => 'last_modified',
                'page_size' => 1000,
                'enabled' => true,
                'priority' => 40,
            ],
            [
                'theme' => 'qualite',
                'layer_name' => 'qualite_eau_mesures_db',
                'service_type' => 'DB_DIRECT',
                'output_format' => 'geojson',
                'geom_type' => 'point',
                'srid' => 4326,
                'strategy' => 'INCREMENTAL',
                'incremental_field' => 'updated_at',
                'page_size' => 1000,
                'enabled' => false,
                'priority' => 41,
            ],
            [
                'theme' => 'infra',
                'layer_name' => 'infrastructures_ouvrages',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'point',
                'srid' => 4326,
                'strategy' => 'INCREMENTAL',
                'incremental_field' => 'updated_at',
                'page_size' => 500,
                'enabled' => true,
                'priority' => 50,
            ],
            [
                'theme' => 'risques',
                'layer_name' => 'risques_inondation',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'polygon',
                'srid' => 4326,
                'strategy' => 'FULL_REFRESH',
                'incremental_field' => null,
                'page_size' => 300,
                'enabled' => true,
                'priority' => 60,
            ],
            [
                'theme' => 'admin',
                'layer_name' => 'admin_limites_provinces',
                'service_type' => 'WFS',
                'output_format' => 'geojson',
                'geom_type' => 'polygon',
                'srid' => 4326,
                'strategy' => 'FULL_REFRESH',
                'incremental_field' => null,
                'page_size' => 300,
                'enabled' => true,
                'priority' => 70,
            ],
        ];

        $countryCodes = ['GA', 'AO'];
        if (Schema::hasTable('countries')) {
            $countryCodes = Country::query()
                ->where('is_active', true)
                ->where('is_ceeac_member', true)
                ->pluck('code_iso2')
                ->filter()
                ->map(fn (string $code): string => strtoupper($code))
                ->unique()
                ->values()
                ->all();
        }

        foreach ($countryCodes as $countryCode) {
            foreach ($templates as $template) {
                $row = array_merge($template, [
                    'country_code' => $countryCode,
                    'workspace' => $workspace,
                ]);

                GeoServerSource::query()->updateOrCreate(
                    [
                        'country_code' => $row['country_code'],
                        'workspace' => $row['workspace'],
                        'layer_name' => $row['layer_name'],
                    ],
                    $row
                );
            }
        }
    }
}
