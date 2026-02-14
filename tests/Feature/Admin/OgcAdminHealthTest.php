<?php

namespace Tests\Feature\Admin;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OgcAdminHealthTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $readerUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();

        $this->adminUser = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $this->adminUser->assignRole('admin_functional');

        $this->readerUser = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $this->readerUser->assignRole('reader');
    }

    public function test_admin_can_open_geoserver_page_with_system_health(): void
    {
        Http::fake([
            '*' => Http::response($this->fakeCapabilitiesXml(), 200, ['Content-Type' => 'text/xml']),
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.geoserver.index'));

        $response->assertOk();
        $response->assertSee('Healthcheck plateforme');
        $response->assertSee('Base de donnees');
        $response->assertSee('Queue');
    }

    public function test_admin_can_get_geoserver_health_json(): void
    {
        Http::fake([
            '*' => Http::response($this->fakeCapabilitiesXml(), 200, ['Content-Type' => 'text/xml']),
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(route('admin.geoserver.health'));

        $response->assertOk()
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('data.ogc.services_up', 3)
            ->assertJsonPath('data.database.ok', true)
            ->assertJsonPath('data.queue.ok', true);
    }

    public function test_reader_cannot_access_geoserver_health_admin_endpoints(): void
    {
        Http::fake([
            '*' => Http::response($this->fakeCapabilitiesXml(), 200, ['Content-Type' => 'text/xml']),
        ]);

        $this->actingAs($this->readerUser)
            ->get(route('admin.geoserver.index'))
            ->assertForbidden();

        $this->actingAs($this->readerUser)
            ->getJson(route('admin.geoserver.health'))
            ->assertForbidden();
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
