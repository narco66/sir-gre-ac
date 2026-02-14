<?php

namespace Tests\Feature\Admin;

use App\Enums\DataClassification;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\GisStyle;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StyleBindingWizardTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();
        $this->user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $this->user->assignRole('admin_functional');
    }

    public function test_wizard_page_is_accessible_for_authorized_user(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.styles-wizard.index'));
        $response->assertOk();
        $response->assertSee('Wizard de liaison style/couche');
    }

    public function test_wizard_can_bind_style_to_layer_and_set_default(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->user->institution_id,
            'classification' => DataClassification::PUBLIC,
        ]);

        $layer = GisLayer::create([
            'dataset_id' => $dataset->id,
            'code' => 'LAYER_WIZARD_TEST',
            'name' => 'Layer Wizard Test',
            'geometry_type' => 'POINT',
            'source_table' => 'stations',
            'geoserver_workspace' => 'sir_gre_ac',
            'geoserver_store' => 'postgis_sir_gre_ac',
            'geoserver_layer_name' => 'layer_wizard_test',
            'classification' => DataClassification::PUBLIC,
            'status' => 'active',
            'wms_enabled' => true,
            'wfs_enabled' => true,
        ]);

        $style = GisStyle::create([
            'code' => 'wizard_style',
            'name' => 'Wizard Style',
            'geometry_type' => 'POINT',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->post(route('admin.styles-wizard.apply'), [
            'layer_id' => $layer->id,
            'style_id' => $style->id,
            'is_default' => 1,
            'publish_now' => 0,
        ]);

        $response->assertRedirect(route('admin.gis-layers.show', $layer));

        $this->assertDatabaseHas('gis_layer_style', [
            'gis_layer_id' => $layer->id,
            'gis_style_id' => $style->id,
            'is_default' => 1,
        ]);

        $layer->refresh();
        $this->assertEquals('wizard_style', $layer->style_name);
    }
}
