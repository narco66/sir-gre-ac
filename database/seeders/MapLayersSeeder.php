<?php

namespace Database\Seeders;

use App\Models\MapLayer;
use Illuminate\Database\Seeder;

class MapLayersSeeder extends Seeder
{
    public function run(): void
    {
        $layers = [
            ['code' => 'hydro_rivers', 'title' => 'Cours d eau', 'category' => 'Hydrographie', 'layer' => 'sir_gre_ac:rivers', 'filter' => 'country_iso3'],
            ['code' => 'hydro_lakes', 'title' => 'Lacs', 'category' => 'Hydrographie', 'layer' => 'sir_gre_ac:lakes', 'filter' => 'country_iso3'],
            ['code' => 'hydro_basins', 'title' => 'Bassins versants', 'category' => 'Hydrographie', 'layer' => 'sir_gre_ac:basins', 'filter' => 'country_iso3'],
            ['code' => 'water_points', 'title' => 'Points d eau', 'category' => 'Ressources en eau', 'layer' => 'sir_gre_ac:water_points', 'filter' => 'country_iso3'],
            ['code' => 'water_stations', 'title' => 'Stations hydrologiques', 'category' => 'Ressources en eau', 'layer' => 'sir_gre_ac:stations', 'filter' => 'country_iso3'],
            ['code' => 'water_quality', 'title' => 'Qualite de l eau', 'category' => 'Qualite de l eau', 'layer' => 'sir_gre_ac:water_quality', 'filter' => 'country_iso3'],
            ['code' => 'risk_flood', 'title' => 'Zones inondables', 'category' => 'Risques et aleas', 'layer' => 'sir_gre_ac:flood_zones', 'filter' => 'country_iso3'],
            ['code' => 'risk_drought', 'title' => 'Secheresse', 'category' => 'Risques et aleas', 'layer' => 'sir_gre_ac:drought_zones', 'filter' => 'country_iso3'],
            ['code' => 'infra_dams', 'title' => 'Barrages', 'category' => 'Infrastructures hydrauliques', 'layer' => 'sir_gre_ac:dams', 'filter' => 'country_iso3'],
            ['code' => 'infra_treatment', 'title' => 'Stations de traitement', 'category' => 'Infrastructures hydrauliques', 'layer' => 'sir_gre_ac:treatment_plants', 'filter' => 'country_iso3'],
            ['code' => 'admin_country', 'title' => 'Limite nationale', 'category' => 'Administration', 'layer' => 'sir_gre_ac:countries', 'filter' => 'iso3'],
            ['code' => 'admin_units', 'title' => 'Decoupage administratif', 'category' => 'Administration', 'layer' => 'sir_gre_ac:admin_units', 'filter' => 'country_iso3'],
            ['code' => 'env_landcover', 'title' => 'Occupation du sol', 'category' => 'Occupation du sol / environnement', 'layer' => 'sir_gre_ac:landcover', 'filter' => 'country_iso3'],
            ['code' => 'env_wetlands', 'title' => 'Zones humides', 'category' => 'Occupation du sol / environnement', 'layer' => 'sir_gre_ac:wetlands', 'filter' => 'country_iso3'],
        ];

        foreach ($layers as $i => $layer) {
            MapLayer::updateOrCreate(
                ['code' => $layer['code']],
                [
                    'title' => $layer['title'],
                    'category' => $layer['category'],
                    'geoserver_layer_name' => $layer['layer'],
                    'service_type' => 'WMS',
                    'is_active' => true,
                    'min_zoom' => 4,
                    'max_zoom' => 18,
                    'country_scope' => 'global',
                    'country_filter_field' => $layer['filter'],
                    'opacity' => 0.85,
                    'display_order' => 10 + $i,
                    'metadata' => [
                        'legend_enabled' => true,
                    ],
                ]
            );
        }

        $this->command->info('Couches thematiques de base seedes.');
    }
}
