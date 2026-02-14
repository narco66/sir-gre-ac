<?php

namespace Database\Seeders;

use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\GisStyle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GisSeeder extends Seeder
{
    public function run(): void
    {
        $datasets = Dataset::all();

        $styles = [
            [
                'code' => 'STATIONS_BASE',
                'name' => 'Stations - Base',
                'geometry_type' => 'POINT',
                'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            ],
            [
                'code' => 'BASINS_BASE',
                'name' => 'Bassins - Base',
                'geometry_type' => 'POLYGON',
                'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            ],
            [
                'code' => 'INFRA_BASE',
                'name' => 'Infrastructures - Base',
                'geometry_type' => 'POINT',
                'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            ],
        ];

        $styleModels = [];
        foreach ($styles as $style) {
            $styleModels[] = GisStyle::updateOrCreate(
                ['code' => $style['code']],
                [
                    'name' => $style['name'],
                    'description' => 'Style par défaut.',
                    'geometry_type' => $style['geometry_type'],
                    'sld_content' => $style['sld_content'],
                    'preview_config' => ['color' => '#016BB3'],
                    'is_default' => true,
                    'is_active' => true,
                ]
            );
        }

        $layers = [
            [
                'code' => 'LAYER_STATIONS',
                'name' => 'Stations hydrométriques',
                'geometry_type' => 'POINT',
                'source_table' => 'stations',
                'category' => 'stations',
            ],
            [
                'code' => 'LAYER_BASINS',
                'name' => 'Bassins hydrographiques',
                'geometry_type' => 'MULTIPOLYGON',
                'source_table' => 'basins',
                'category' => 'basins',
            ],
            [
                'code' => 'LAYER_INFRA',
                'name' => 'Infrastructures hydrauliques',
                'geometry_type' => 'POINT',
                'source_table' => 'infrastructures',
                'category' => 'infrastructure',
            ],
        ];

        foreach ($layers as $index => $layer) {
            $dataset = $datasets->get($index % max($datasets->count(), 1));
            $gisLayer = GisLayer::updateOrCreate(
                ['code' => $layer['code']],
                [
                    'dataset_id' => $dataset?->id,
                    'name' => $layer['name'],
                    'description' => "Couche SIG {$layer['name']}",
                    'geometry_type' => $layer['geometry_type'],
                    'source_table' => $layer['source_table'],
                    'geometry_column' => 'geom',
                    'srid' => 4326,
                    'geoserver_workspace' => 'sir_gre_ac',
                    'geoserver_store' => 'postgis_sir_gre_ac',
                    'geoserver_layer_name' => strtolower($layer['code']),
                    'wms_url' => 'http://localhost:8080/geoserver/wms',
                    'wfs_url' => 'http://localhost:8080/geoserver/wfs',
                    'wms_enabled' => true,
                    'wfs_enabled' => true,
                    'wcs_enabled' => false,
                    'min_zoom' => 4,
                    'max_zoom' => 16,
                    'display_order' => 10 + $index,
                    'category' => $layer['category'],
                    'classification' => 'public',
                    'status' => 'active',
                    'metadata' => ['scale' => '1:250000'],
                    'last_synced_at' => now()->subDays(2),
                ]
            );

            foreach ($styleModels as $styleModel) {
                DB::table('gis_layer_style')->updateOrInsert(
                    [
                        'gis_layer_id' => $gisLayer->id,
                        'gis_style_id' => $styleModel->id,
                    ],
                    [
                        'is_default' => $styleModel->code === 'STATIONS_BASE',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        $this->command->info('GIS layers and styles seeded.');
    }
}
