<?php

namespace Tests\Feature\Admin;

use App\Models\Institution;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InstitutionPartnerManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();
        $this->admin = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $this->admin->assignRole('admin_technical');
    }

    public function test_admin_can_open_partnerships_screen(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.settings.institution-partners.index'))
            ->assertOk();
    }

    public function test_can_create_partnership_and_canonicalize_pair(): void
    {
        $institutionA = Institution::factory()->create();
        $institutionB = Institution::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.settings.institution-partners.store'), [
                'institution_id' => $institutionB->id,
                'partner_institution_id' => $institutionA->id,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.settings.institution-partners.index'));

        $left = min($institutionA->id, $institutionB->id);
        $right = max($institutionA->id, $institutionB->id);

        $this->assertDatabaseHas('institution_partners', [
            'institution_id' => $left,
            'partner_institution_id' => $right,
            'is_active' => true,
        ]);
    }

    public function test_cannot_create_self_partnership(): void
    {
        $institution = Institution::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.settings.institution-partners.store'), [
                'institution_id' => $institution->id,
                'partner_institution_id' => $institution->id,
            ])
            ->assertSessionHasErrors(['institution_id']);
    }

    public function test_can_toggle_and_delete_partnership(): void
    {
        $institutionA = Institution::factory()->create();
        $institutionB = Institution::factory()->create();

        $partnershipId = DB::table('institution_partners')->insertGetId([
            'institution_id' => min($institutionA->id, $institutionB->id),
            'partner_institution_id' => max($institutionA->id, $institutionB->id),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.settings.institution-partners.toggle', $partnershipId))
            ->assertRedirect(route('admin.settings.institution-partners.index'));

        $this->assertDatabaseHas('institution_partners', [
            'id' => $partnershipId,
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.settings.institution-partners.destroy', $partnershipId))
            ->assertRedirect(route('admin.settings.institution-partners.index'));

        $this->assertDatabaseMissing('institution_partners', [
            'id' => $partnershipId,
        ]);
    }
}
