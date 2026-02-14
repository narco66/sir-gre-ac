<?php

namespace Tests\Feature\Admin;

use App\Models\Country;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StationCreationFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_station_creation_shows_confirmation_message(): void
    {
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $country = Country::factory()->create([
            'is_ceeac_member' => true,
            'is_active' => true,
        ]);

        $institution = Institution::factory()->create([
            'country_code' => $country->code_iso2,
        ]);

        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('expert');

        $response = $this->actingAs($user)->post(route('admin.stations.store'), [
            'name' => 'Station Test Feedback',
            'code' => 'ST-FEED-001',
            'type' => 'hydrometric',
            'country_id' => $country->id,
            'institution_id' => $institution->id,
            'latitude' => 2.123456,
            'longitude' => 15.654321,
            // Legacy form uses is_active, not explicit status.
            'is_active' => 1,
        ]);

        $response->assertRedirect();

        $follow = $this->get($response->headers->get('Location'));
        $follow->assertOk();
        $follow->assertSee('Station créée avec succès.', false);
    }
}
