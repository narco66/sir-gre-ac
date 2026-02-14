<?php

namespace Tests\Feature\Admin;

use App\Enums\DataClassification;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayerCatalogAdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $authorizedUser;
    protected User $forbiddenUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();

        $this->authorizedUser = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $this->authorizedUser->assignRole('expert');

        $this->forbiddenUser = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $this->forbiddenUser->assignRole('public');
    }

    public function test_authorized_user_can_access_zoom_switch_page(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->authorizedUser->institution_id,
            'classification' => DataClassification::PUBLIC,
        ]);

        GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_ZOOM_ADMIN',
            'name' => 'Layer zoom admin',
            'geometry_type' => 'MULTIPOLYGON',
            'source_table' => 'basins',
            'geometry_column' => 'geom',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
        ]);

        $response = $this->actingAs($this->authorizedUser)
            ->get(route('admin.layers.zoom-switch'));

        $response->assertOk();
        $response->assertSee('Bascule source par zoom');
        $response->assertSee('Tester JSON');
    }

    public function test_forbidden_user_gets_403_on_zoom_switch_page(): void
    {
        $this->actingAs($this->forbiddenUser)
            ->get(route('admin.layers.zoom-switch'))
            ->assertForbidden();
    }
}
