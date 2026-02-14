<?php

namespace Tests\Feature;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacSigRolesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_sig_roles_are_seeded(): void
    {
        $this->assertNotNull(Role::where('name', 'admin_sig')->first());
        $this->assertNotNull(Role::where('name', 'editeur_sig')->first());
        $this->assertNotNull(Role::where('name', 'validateur_sig')->first());
        $this->assertNotNull(Role::where('name', 'analyste')->first());
        $this->assertNotNull(Role::where('name', 'public')->first());
    }

    public function test_admin_sig_can_access_admin_geoserver_health(): void
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin_sig');

        $response = $this->actingAs($user)
            ->get(route('admin.geoserver.health'));

        $this->assertContains($response->getStatusCode(), [200, 503]);
    }

    public function test_analyste_cannot_access_admin_geoserver_health(): void
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('analyste');

        $this->actingAs($user)
            ->get(route('admin.geoserver.health'))
            ->assertForbidden();
    }
}
