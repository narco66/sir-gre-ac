<?php

namespace Tests\Feature;

use App\Enums\WorkflowAction;
use App\Enums\WorkflowState;
use App\Models\Dataset;
use App\Models\Institution;
use App\Models\User;
use App\Services\WorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected WorkflowService $workflowService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        $this->workflowService = app(WorkflowService::class);
    }

    public function test_dataset_starts_as_draft(): void
    {
        $institution = Institution::factory()->create();
        $dataset = Dataset::factory()->create(['institution_id' => $institution->id]);

        $this->assertEquals(WorkflowState::DRAFT, $dataset->status);
    }

    public function test_can_submit_draft_dataset(): void
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole('expert');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $this->actingAs($user);

        $result = $this->workflowService->submit($dataset, $user);

        $this->assertTrue($result);
        $dataset->refresh();
        $this->assertEquals(WorkflowState::PROPOSED, $dataset->status);
    }

    public function test_cannot_submit_published_dataset(): void
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole('expert');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::PUBLISHED,
        ]);

        $this->actingAs($user);

        $this->expectException(\Exception::class);
        $this->workflowService->submit($dataset, $user);
    }

    public function test_can_validate_in_review_dataset(): void
    {
        $institution = Institution::factory()->create();
        $validator = User::factory()->create(['institution_id' => $institution->id]);
        $validator->assignRole('validator');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::IN_REVIEW,
        ]);

        $this->actingAs($validator);

        $result = $this->workflowService->validate($dataset, $validator);

        $this->assertTrue($result);
        $dataset->refresh();
        $this->assertEquals(WorkflowState::VALIDATED, $dataset->status);
    }

    public function test_can_reject_with_comment(): void
    {
        $institution = Institution::factory()->create();
        $validator = User::factory()->create(['institution_id' => $institution->id]);
        $validator->assignRole('validator');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::IN_REVIEW,
        ]);

        $this->actingAs($validator);

        $result = $this->workflowService->reject($dataset, $validator, 'Données incomplètes');

        $this->assertTrue($result);
        $dataset->refresh();
        $this->assertEquals(WorkflowState::REJECTED, $dataset->status);
    }

    public function test_cannot_reject_without_comment(): void
    {
        $institution = Institution::factory()->create();
        $validator = User::factory()->create(['institution_id' => $institution->id]);
        $validator->assignRole('validator');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::IN_REVIEW,
        ]);

        $this->actingAs($validator);

        $this->expectException(\InvalidArgumentException::class);
        $this->workflowService->reject($dataset, $validator, '');
    }

    public function test_publish_sets_published_at_and_increments_version(): void
    {
        $institution = Institution::factory()->create();
        $adminTech = User::factory()->create(['institution_id' => $institution->id]);
        $adminTech->assignRole('admin_technical');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::VALIDATED,
            'version' => 1,
            'quality_score' => 80,
        ]);

        $this->actingAs($adminTech);

        $result = $this->workflowService->publish($dataset, $adminTech);

        $this->assertTrue($result);
        $dataset->refresh();
        $this->assertEquals(WorkflowState::PUBLISHED, $dataset->status);
        $this->assertNotNull($dataset->published_at);
        $this->assertEquals(2, $dataset->version);
    }

    public function test_cannot_publish_with_low_quality_score(): void
    {
        $institution = Institution::factory()->create();
        $adminTech = User::factory()->create(['institution_id' => $institution->id]);
        $adminTech->assignRole('admin_technical');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::VALIDATED,
            'quality_score' => 30,
        ]);

        $this->actingAs($adminTech);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Score de qualité insuffisant');
        $this->workflowService->publish($dataset, $adminTech);
    }

    public function test_workflow_transition_is_recorded(): void
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole('expert');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $this->actingAs($user);

        $this->workflowService->submit($dataset, $user);

        $this->assertDatabaseHas('workflow_transitions', [
            'dataset_id' => $dataset->id,
            'user_id' => $user->id,
            'action' => WorkflowAction::SUBMIT->value,
            'from_state' => WorkflowState::DRAFT->value,
            'to_state' => WorkflowState::PROPOSED->value,
        ]);
    }
}
