<?php

namespace Tests\Feature\Api;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OgcServicesApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();
        $this->user = User::factory()->create(['institution_id' => $institution->id]);
        $this->user->assignRole('admin_functional');
    }

    public function test_can_list_ogc_services_endpoints(): void
    {
        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/ogc/services');

        $response->assertOk()
            ->assertJsonPath('data.wms.enabled', true)
            ->assertJsonStructure([
                'data' => ['wms', 'wfs', 'wmts', 'wcs'],
            ]);
    }

    public function test_healthcheck_returns_ok_when_capabilities_are_available(): void
    {
        Http::fake([
            '*' => Http::response($this->fakeCapabilitiesXml(), 200, ['Content-Type' => 'text/xml']),
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/ogc/health');

        $response->assertOk()
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('data.ogc.services_up', 3)
            ->assertJsonPath('data.database.ok', true)
            ->assertJsonPath('data.queue.ok', true);
    }

    public function test_capabilities_returns_validation_error_on_failure(): void
    {
        Http::fake([
            '*' => Http::response('error', 500),
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/ogc/capabilities/wms');

        $response->assertStatus(422)
            ->assertJsonPath('data.ok', false);
    }

    private function fakeCapabilitiesXml(): string
    {
        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<WMS_Capabilities version="1.3.0">
  <Capability>
    <Layer>
      <Layer><Name>sir:stations</Name></Layer>
      <Layer><Name>sir:basins</Name></Layer>
    </Layer>
  </Capability>
</WMS_Capabilities>
XML;
    }
}
