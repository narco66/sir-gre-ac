<?php

namespace Tests\Feature\Api;

use App\Enums\DataClassification;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZoomSourceSwitchApiTest extends TestCase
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

    public function test_returns_materialized_view_for_low_zoom_on_basins(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'classification' => DataClassification::PUBLIC,
        ]);

        $layer = GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_BASINS_SWITCH',
            'name' => 'Basins switch',
            'geometry_type' => 'MULTIPOLYGON',
            'source_table' => 'basins',
            'geoserver_workspace' => 'sir_gre_ac',
            'geoserver_layer_name' => 'basins',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/v1/gis-layers/{$layer->id}/zoom-source?zoom=5");

        $response->assertOk()
            ->assertJsonPath('data.mode', 'materialized_view')
            ->assertJsonPath('data.source_table', 'sirgre_mv.mv_gis_basins_z0_6')
            ->assertJsonPath('data.matched_rule.min_zoom', 0)
            ->assertJsonPath('data.matched_rule.max_zoom', 6);
    }

    public function test_returns_base_table_for_high_zoom_on_basins(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'classification' => DataClassification::PUBLIC,
        ]);

        $layer = GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_BASINS_SWITCH_2',
            'name' => 'Basins switch 2',
            'geometry_type' => 'MULTIPOLYGON',
            'source_table' => 'basins',
            'geoserver_workspace' => 'sir_gre_ac',
            'geoserver_layer_name' => 'basins',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/v1/gis-layers/{$layer->id}/zoom-source?zoom=12");

        $response->assertOk()
            ->assertJsonPath('data.mode', 'table')
            ->assertJsonPath('data.source_table', 'basins')
            ->assertJsonPath('data.matched_rule.min_zoom', 11)
            ->assertJsonPath('data.matched_rule.max_zoom', 22);
    }

    public function test_custom_zoom_sources_override_default_profile(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'classification' => DataClassification::PUBLIC,
        ]);

        $layer = GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_CUSTOM_SWITCH',
            'name' => 'Custom switch',
            'geometry_type' => 'MULTIPOLYGON',
            'source_table' => 'basins',
            'geoserver_workspace' => 'sir_gre_ac',
            'geoserver_layer_name' => 'basins',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
            'metadata' => [
                'zoom_sources' => [
                    ['min_zoom' => 0, 'max_zoom' => 8, 'source_table' => 'sirgre_mv.mv_custom_basins_z0_8'],
                    ['min_zoom' => 9, 'max_zoom' => 22, 'source_table' => 'basins'],
                ],
            ],
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/v1/gis-layers/{$layer->id}/zoom-source?zoom=3");

        $response->assertOk()
            ->assertJsonPath('data.strategy', 'custom_metadata')
            ->assertJsonPath('data.source_table', 'sirgre_mv.mv_custom_basins_z0_8');
    }
}
