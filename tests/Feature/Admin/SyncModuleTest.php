<?php

namespace Tests\Feature\Admin;

use App\Jobs\SyncCountryJob;
use App\Models\Country;
use App\Models\Institution;
use App\Models\SyncRun;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class SyncModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_post_run_creates_sync_run_and_dispatches_job(): void
    {
        Bus::fake();

        $country = Country::factory()->create([
            'code_iso2' => 'GA',
            'code_iso3' => 'GAB',
            'is_active' => true,
            'is_ceeac_member' => true,
        ]);

        $institution = Institution::factory()->create();
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin_technical');

        $response = $this->actingAs($user)
            ->post(route('admin.sync.run.start', ['country' => strtolower($country->code_iso2)]));

        $response->assertRedirect();

        $this->assertDatabaseHas('sync_runs', [
            'country_code' => 'GA',
            'status' => 'PENDING',
            'requested_by' => $user->id,
        ]);

        Bus::assertDispatched(SyncCountryJob::class);
    }

    public function test_run_status_endpoint_returns_json(): void
    {
        $country = Country::factory()->create([
            'code_iso2' => 'GA',
            'code_iso3' => 'GAB',
            'is_active' => true,
            'is_ceeac_member' => true,
        ]);

        $institution = Institution::factory()->create();
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin_technical');

        $run = SyncRun::query()->create([
            'id' => (string) str()->uuid(),
            'country_code' => $country->code_iso2,
            'status' => SyncRun::STATUS_RUNNING,
            'requested_by' => $user->id,
            'total_layers' => 3,
            'done_layers' => 1,
        ]);

        $response = $this->actingAs($user)
            ->get(route('api.sync.runs.status', ['run' => $run->id]));

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $run->id,
                'country_code' => 'GA',
                'status' => 'RUNNING',
            ]);
    }
}
