<?php

namespace Tests\Unit;

use App\Models\Institution;
use App\Models\User;
use App\Traits\BelongsToInstitution;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InstitutionPartnershipAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_has_active_partnership_detects_bidirectional_link(): void
    {
        $institutionA = Institution::factory()->create();
        $institutionB = Institution::factory()->create();

        DB::table('institution_partners')->insert([
            'institution_id' => $institutionA->id,
            'partner_institution_id' => $institutionB->id,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertTrue(Institution::hasActivePartnership($institutionA->id, $institutionB->id));
        $this->assertTrue(Institution::hasActivePartnership($institutionB->id, $institutionA->id));
    }

    public function test_model_access_allows_partner_institution(): void
    {
        $institutionA = Institution::factory()->create();
        $institutionB = Institution::factory()->create();

        $user = User::factory()->create([
            'institution_id' => $institutionA->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('analyste');

        $resource = new class {
            use BelongsToInstitution;

            public int $institution_id;

            public function getTable(): string
            {
                return 'datasets';
            }
        };

        $resource->institution_id = $institutionB->id;

        $this->assertFalse($resource->isAccessibleByUser($user));

        DB::table('institution_partners')->insert([
            'institution_id' => $institutionA->id,
            'partner_institution_id' => $institutionB->id,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertTrue($resource->isAccessibleByUser($user));
    }
}
