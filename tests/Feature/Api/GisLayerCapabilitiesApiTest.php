<?php

namespace Tests\Feature\Api;

use App\Enums\DataClassification;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GisLayerCapabilitiesApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Institution $institution;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $this->institution = Institution::factory()->create();
        $this->user = User::factory()->create(['institution_id' => $this->institution->id]);
        $this->user->assignRole('expert');
    }

    public function test_wfs_capabilities_clamp_pagination_count(): void
    {
        config([
            'geoserver.performance.wfs_default_page_size' => 100,
            'geoserver.performance.wfs_max_page_size' => 500,
        ]);

        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'classification' => DataClassification::PUBLIC,
        ]);

        $layer = GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_CAPA',
            'name' => 'Layer Capa',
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

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/v1/gis-layers/{$layer->id}/capabilities?start_index=20&count=99999");

        $response->assertOk()
            ->assertJsonPath('wfs.pagination.start_index', 20)
            ->assertJsonPath('wfs.pagination.count', 500)
            ->assertJsonPath('wfs.pagination.default_count', 100)
            ->assertJsonPath('wfs.pagination.max_count', 500);

        $url = (string) $response->json('wfs.get_feature_url');
        $this->assertStringContainsString('startIndex=20', $url);
        $this->assertStringContainsString('count=500', $url);
    }
}
