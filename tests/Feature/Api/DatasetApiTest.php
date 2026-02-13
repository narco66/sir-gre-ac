<?php

namespace Tests\Feature\Api;

use App\Enums\DataClassification;
use App\Enums\WorkflowState;
use App\Models\Dataset;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatasetApiTest extends TestCase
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

    public function test_can_list_datasets(): void
    {
        Dataset::factory()->count(5)->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::PUBLISHED,
            'classification' => DataClassification::PUBLIC,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/datasets');

        $response->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_can_filter_datasets_by_status(): void
    {
        Dataset::factory()->count(3)->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::DRAFT,
        ]);
        Dataset::factory()->count(2)->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::PUBLISHED,
            'classification' => DataClassification::PUBLIC,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/datasets?status=published');

        $response->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_can_create_dataset(): void
    {
        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/v1/datasets', [
                'title' => 'Test Dataset',
                'code' => 'DS-TEST-001',
                'institution_id' => $this->institution->id,
                'classification' => 'public',
                'description' => 'A test dataset',
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Test Dataset')
            ->assertJsonPath('data.code', 'DS-TEST-001')
            ->assertJsonPath('data.status', 'draft');

        $this->assertDatabaseHas('datasets', [
            'code' => 'DS-TEST-001',
        ]);
    }

    public function test_can_view_dataset(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::PUBLISHED,
            'classification' => DataClassification::PUBLIC,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/v1/datasets/{$dataset->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $dataset->id)
            ->assertJsonPath('data.title', $dataset->title);
    }

    public function test_can_update_own_dataset(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/v1/datasets/{$dataset->id}", [
                'title' => 'Updated Title',
            ]);

        $response->assertOk()
            ->assertJsonPath('data.title', 'Updated Title');
    }

    public function test_cannot_update_other_institution_dataset(): void
    {
        $otherInstitution = Institution::factory()->create();
        $dataset = Dataset::factory()->create([
            'institution_id' => $otherInstitution->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/v1/datasets/{$dataset->id}", [
                'title' => 'Updated Title',
            ]);

        $response->assertForbidden();
    }

    public function test_can_submit_draft_dataset_via_api(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson("/api/v1/datasets/{$dataset->id}/submit");

        $response->assertOk()
            ->assertJsonPath('data.status', 'proposed');
    }

    public function test_can_get_dataset_measurements(): void
    {
        $dataset = Dataset::factory()->create([
            'institution_id' => $this->institution->id,
            'status' => WorkflowState::PUBLISHED,
            'classification' => DataClassification::PUBLIC,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/v1/datasets/{$dataset->id}/measurements");

        $response->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }
}
