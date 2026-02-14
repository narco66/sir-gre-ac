<?php

namespace Tests\Feature\Admin;

use App\Models\GisStyle;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GisStyleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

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

    public function test_can_create_style_and_initial_version(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.styles.store'), [
            'code' => 'test_style_station',
            'name' => 'Test Style Station',
            'description' => 'Style test',
            'geometry_type' => 'POINT',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            'is_default' => 0,
            'is_active' => 1,
        ]);

        $response->assertRedirect();

        $style = GisStyle::where('code', 'test_style_station')->first();
        $this->assertNotNull($style);
        $this->assertDatabaseHas('gis_style_versions', [
            'gis_style_id' => $style->id,
            'version' => 1,
        ]);
    }

    public function test_update_creates_new_version_on_sld_change(): void
    {
        $style = GisStyle::create([
            'code' => 'test_style_risk',
            'name' => 'Risk',
            'geometry_type' => 'POLYGON',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"></StyledLayerDescriptor>',
            'is_active' => true,
        ]);
        $style->createVersion($this->user->id, ['action' => 'seed']);

        $response = $this->actingAs($this->user)->put(route('admin.styles.update', $style), [
            'code' => 'test_style_risk',
            'name' => 'Risk Updated',
            'description' => 'updated',
            'geometry_type' => 'POLYGON',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>risk</Name></NamedLayer></StyledLayerDescriptor>',
            'is_default' => 0,
            'is_active' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('gis_style_versions', [
            'gis_style_id' => $style->id,
            'version' => 2,
        ]);
    }

    public function test_can_rollback_style_version(): void
    {
        $style = GisStyle::create([
            'code' => 'test_style_hydro',
            'name' => 'Hydro',
            'geometry_type' => 'LINESTRING',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>v1</Name></NamedLayer></StyledLayerDescriptor>',
            'is_active' => true,
        ]);
        $v1 = $style->createVersion($this->user->id, ['action' => 'create']);

        $style->update([
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>v2</Name></NamedLayer></StyledLayerDescriptor>',
        ]);
        $style->createVersion($this->user->id, ['action' => 'update']);

        $response = $this->actingAs($this->user)->post(route('admin.styles.rollback', [$style, $v1]));
        $response->assertRedirect();

        $style->refresh();
        $this->assertStringContainsString('<Name>v1</Name>', $style->sld_content);
        $this->assertDatabaseHas('gis_style_versions', [
            'gis_style_id' => $style->id,
            'version' => 3,
        ]);
    }

    public function test_show_supports_before_after_diff_preview(): void
    {
        $style = GisStyle::create([
            'code' => 'test_style_compare',
            'name' => 'Compare',
            'geometry_type' => 'POINT',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>v2</Name></NamedLayer></StyledLayerDescriptor>',
            'is_active' => true,
        ]);

        $v1 = $style->createVersion($this->user->id, ['action' => 'create']);

        $style->update([
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>v3</Name></NamedLayer></StyledLayerDescriptor>',
        ]);
        $style->createVersion($this->user->id, ['action' => 'update']);

        $response = $this->actingAs($this->user)->get(route('admin.styles.show', [
            'style' => $style->id,
            'before_version_id' => $v1->id,
            'after_version_id' => 'current',
        ]));

        $response->assertOk();
        $response->assertSee('Diff XML lisible');
        $response->assertSee('SLD avant');
        $response->assertSee('SLD apres');
        $response->assertSee('Vue côte-à-côte');
    }

    public function test_can_export_diff_file(): void
    {
        $style = GisStyle::create([
            'code' => 'test_style_export_diff',
            'name' => 'Export Diff',
            'geometry_type' => 'POINT',
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>v2</Name></NamedLayer></StyledLayerDescriptor>',
            'is_active' => true,
        ]);

        $v1 = $style->createVersion($this->user->id, ['action' => 'create']);
        $style->update([
            'sld_content' => '<StyledLayerDescriptor version="1.0.0"><NamedLayer><Name>v3</Name></NamedLayer></StyledLayerDescriptor>',
        ]);
        $style->createVersion($this->user->id, ['action' => 'update']);

        $response = $this->actingAs($this->user)->get(route('admin.styles.diff-export', [
            'style' => $style->id,
            'before_version_id' => $v1->id,
            'after_version_id' => 'current',
        ]));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertStringContainsString('.diff', (string) $response->headers->get('content-disposition'));
        $response->assertSee('-', false);
        $response->assertSee('+', false);
    }
}
