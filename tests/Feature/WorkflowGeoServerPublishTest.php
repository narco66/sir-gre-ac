<?php

namespace Tests\Feature;

use App\Enums\WorkflowState;
use App\Models\Dataset;
use App\Models\Institution;
use App\Models\User;
use App\Services\GeoServerService;
use App\Services\WorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowGeoServerPublishTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_publish_triggers_geoserver_provisioning(): void
    {
        $institution = Institution::factory()->create();
        $adminTech = User::factory()->create(['institution_id' => $institution->id]);
        $adminTech->assignRole('admin_technical');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::VALIDATED,
            'quality_score' => 80,
        ]);

        $mock = $this->mock(GeoServerService::class);
        $mock->shouldReceive('publishDatasetLayers')
            ->once()
            ->withArgs(fn (Dataset $d) => $d->id === $dataset->id)
            ->andReturn([
                'dataset_id' => $dataset->id,
                'published' => 1,
                'failed' => 0,
                'errors' => [],
            ]);

        $this->actingAs($adminTech);

        $service = app(WorkflowService::class);
        $result = $service->publish($dataset, $adminTech);

        $this->assertTrue($result);
        $dataset->refresh();
        $this->assertEquals(WorkflowState::PUBLISHED, $dataset->status);
        $this->assertNotNull($dataset->published_at);
    }

    public function test_publish_rolls_back_when_geoserver_fails(): void
    {
        $institution = Institution::factory()->create();
        $adminTech = User::factory()->create(['institution_id' => $institution->id]);
        $adminTech->assignRole('admin_technical');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::VALIDATED,
            'quality_score' => 80,
        ]);

        $mock = $this->mock(GeoServerService::class);
        $mock->shouldReceive('publishDatasetLayers')
            ->once()
            ->andReturn([
                'dataset_id' => $dataset->id,
                'published' => 0,
                'failed' => 1,
                'errors' => [['layer' => 'sir_gre_ac:stations', 'message' => 'error']],
            ]);

        $this->actingAs($adminTech);

        $service = app(WorkflowService::class);

        $this->expectException(\RuntimeException::class);
        $service->publish($dataset, $adminTech);

        $dataset->refresh();
        $this->assertEquals(WorkflowState::VALIDATED, $dataset->status);
        $this->assertNull($dataset->published_at);
    }
}
