<?php

namespace Tests\Feature;

use App\Enums\DataClassification;
use App\Enums\WorkflowState;
use App\Models\Dataset;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_admin_technical_can_view_all_datasets(): void
    {
        $institution = Institution::factory()->create();
        $adminTech = User::factory()->create(['institution_id' => $institution->id]);
        $adminTech->assignRole('admin_technical');

        $otherInstitution = Institution::factory()->create();
        $dataset = Dataset::factory()->create([
            'institution_id' => $otherInstitution->id,
            'classification' => DataClassification::RESTRICTED,
        ]);

        $this->actingAs($adminTech);

        $this->assertTrue($adminTech->can('view', $dataset));
    }

    public function test_reader_cannot_view_restricted_dataset_from_other_institution(): void
    {
        $institution1 = Institution::factory()->create();
        $institution2 = Institution::factory()->create();

        $reader = User::factory()->create(['institution_id' => $institution1->id]);
        $reader->assignRole('reader');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution2->id,
            'classification' => DataClassification::RESTRICTED,
            'status' => WorkflowState::PUBLISHED,
        ]);

        $this->actingAs($reader);

        $this->assertFalse($reader->can('view', $dataset));
    }

    public function test_reader_can_view_public_dataset(): void
    {
        $institution1 = Institution::factory()->create();
        $institution2 = Institution::factory()->create();

        $reader = User::factory()->create(['institution_id' => $institution1->id]);
        $reader->assignRole('reader');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution2->id,
            'classification' => DataClassification::PUBLIC,
            'status' => WorkflowState::PUBLISHED,
        ]);

        $this->actingAs($reader);

        $this->assertTrue($reader->can('view', $dataset));
    }

    public function test_admin_functional_can_update_own_institution_dataset(): void
    {
        $institution = Institution::factory()->create();

        $adminFunc = User::factory()->create(['institution_id' => $institution->id]);
        $adminFunc->assignRole('admin_functional');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $this->actingAs($adminFunc);

        $this->assertTrue($adminFunc->can('update', $dataset));
    }

    public function test_admin_functional_cannot_update_other_institution_dataset(): void
    {
        $institution1 = Institution::factory()->create();
        $institution2 = Institution::factory()->create();

        $adminFunc = User::factory()->create(['institution_id' => $institution1->id]);
        $adminFunc->assignRole('admin_functional');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution2->id,
            'status' => WorkflowState::DRAFT,
        ]);

        $this->actingAs($adminFunc);

        $this->assertFalse($adminFunc->can('update', $dataset));
    }

    public function test_validator_can_validate_proposed_dataset(): void
    {
        $institution = Institution::factory()->create();

        $validator = User::factory()->create(['institution_id' => $institution->id]);
        $validator->assignRole('validator');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::IN_REVIEW,
        ]);

        $this->actingAs($validator);

        $this->assertTrue($validator->can('validate', $dataset));
    }

    public function test_expert_cannot_validate_dataset(): void
    {
        $institution = Institution::factory()->create();

        $expert = User::factory()->create(['institution_id' => $institution->id]);
        $expert->assignRole('expert');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::IN_REVIEW,
        ]);

        $this->actingAs($expert);

        $this->assertFalse($expert->can('validate', $dataset));
    }

    public function test_only_admin_technical_can_publish_dataset(): void
    {
        $institution = Institution::factory()->create();

        $adminTech = User::factory()->create(['institution_id' => $institution->id]);
        $adminTech->assignRole('admin_technical');

        $adminFunc = User::factory()->create(['institution_id' => $institution->id]);
        $adminFunc->assignRole('admin_functional');

        $dataset = Dataset::factory()->create([
            'institution_id' => $institution->id,
            'status' => WorkflowState::VALIDATED,
        ]);

        $this->actingAs($adminTech);
        $this->assertTrue($adminTech->can('publish', $dataset));

        $this->actingAs($adminFunc);
        $this->assertFalse($adminFunc->can('publish', $dataset));
    }
}
