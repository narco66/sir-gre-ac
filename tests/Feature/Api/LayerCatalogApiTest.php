<?php

namespace Tests\Feature\Api;

use App\Enums\DataClassification;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayerCatalogApiTest extends TestCase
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

    public function test_can_list_active_layers_catalog(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'classification' => DataClassification::PUBLIC,
        ]);

        GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_STATIONS',
            'name' => 'Stations hydrometriques',
            'geometry_type' => 'POINT',
            'source_table' => 'stations',
            'geoserver_workspace' => 'sir_gre_ac',
            'geoserver_store' => 'postgis_sir_gre_ac',
            'geoserver_layer_name' => 'stations',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
            'metadata' => [
                'visibility' => true,
                'opacity' => 0.75,
                'attribution' => 'SIR-GRE-AC',
            ],
        ]);

        GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_INACTIVE',
            'name' => 'Inactive layer',
            'geometry_type' => 'POINT',
            'source_table' => 'stations',
            'classification' => DataClassification::PUBLIC,
            'status' => 'inactive',
            'wms_enabled' => true,
            'wfs_enabled' => false,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/layer-catalog?per_page=10');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.code', 'LAYER_STATIONS')
            ->assertJsonPath('data.0.opacity', 0.75)
            ->assertJsonPath('data.0.services.wms', config('geoserver.url') . '/sir_gre_ac/wms')
            ->assertJsonPath('data.0.wfs_constraints.default_count', (int) config('geoserver.performance.wfs_default_page_size', 100))
            ->assertJsonPath('data.0.wfs_constraints.max_count', (int) config('geoserver.performance.wfs_max_page_size', 1000));
    }
}
