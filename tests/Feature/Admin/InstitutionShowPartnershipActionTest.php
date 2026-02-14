<?php

namespace Tests\Feature\Admin;

use App\Models\Institution;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionShowPartnershipActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_show_has_manage_partnership_action(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();
        $admin = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin_technical');

        $response = $this->actingAs($admin)
            ->get(route('admin.settings.institutions.show', $institution));

        $response->assertOk();
        $response->assertSee(route('admin.settings.institution-partners.index', ['institution_id' => $institution->id]), false);
    }

    public function test_partnership_screen_preselects_institution_from_context(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $institution = Institution::factory()->create();
        $other = Institution::factory()->create();

        $admin = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin_technical');

        $response = $this->actingAs($admin)
            ->get(route('admin.settings.institution-partners.index', ['institution_id' => $other->id]));

        $response->assertOk();
        $response->assertSee('name="institution_id"', false);
        $response->assertSee('option value="'.$other->id.'" selected', false);
    }
}
