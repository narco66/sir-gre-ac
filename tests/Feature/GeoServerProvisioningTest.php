<?php

namespace Tests\Feature;

use App\Enums\DataClassification;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\GisStyle;
use App\Models\Institution;
use App\Services\GeoServerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeoServerProvisioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_dataset_layers_provisions_styles_and_layers(): void
    {
        $institution = Institution::factory()->create();
        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'classification' => DataClassification::PUBLIC,
        ]);

        $style = GisStyle::create([
            'code' => 'sirgre_station',
            'name' => 'Station style',
            'geometry_type' => 'POINT',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            'is_active' => true,
        ]);

        $layer = GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_STATIONS',
            'name' => 'Stations',
            'geometry_type' => 'POINT',
            'source_table' => 'stations',
            'geoserver_workspace' => 'sir_gre_ac',
            'geoserver_store' => 'postgis_sir_gre_ac',
            'geoserver_layer_name' => 'stations',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
        ]);
        $layer->styles()->attach($style->id, ['is_default' => true]);

        Http::fake(function ($request) {
            $url = $request->url();
            $method = $request->method();

            if (str_contains($url, '/rest/workspaces/sir_gre_ac/styles/sirgre_station') && $method === 'GET') {
                return Http::response('', 404);
            }

            if (str_contains($url, '/rest/workspaces/sir_gre_ac/datastores/postgis_sir_gre_ac/featuretypes/stations') && $method === 'GET') {
                return Http::response('', 404);
            }

            if ($method === 'POST' || $method === 'PUT' || $method === 'DELETE') {
                return Http::response('', 201);
            }

            return Http::response('', 200);
        });

        $service = app(GeoServerService::class);
        $report = $service->publishDatasetLayers($dataset);

        $this->assertSame(1, $report['published']);
        $this->assertSame(0, $report['failed']);
        $this->assertDatabaseHas('gis_layers', [
            'id' => $layer->id,
        ]);
        $this->assertNotNull($layer->fresh()->last_synced_at);
    }
}
