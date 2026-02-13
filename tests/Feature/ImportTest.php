<?php

namespace Tests\Feature;

use App\Enums\ImportStatus;
use App\Jobs\ProcessImportBatch;
use App\Models\Dataset;
use App\Models\ImportBatch;
use App\Models\Institution;
use App\Models\Parameter;
use App\Models\Station;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
        Storage::fake('local');
    }

    public function test_import_batch_is_created(): void
    {
        Queue::fake();

        $institution = Institution::factory()->create();
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole('expert');
        $dataset = Dataset::factory()->create(['institution_id' => $institution->id]);

        $file = UploadedFile::fake()->create('data.csv', 100);

        $response = $this->actingAs($user)
            ->post('/admin/imports', [
                'dataset_id' => $dataset->id,
                'file' => $file,
                'file_format' => 'csv',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('import_batches', [
            'dataset_id' => $dataset->id,
            'triggered_by_user_id' => $user->id,
            'status' => ImportStatus::PENDING->value,
        ]);

        Queue::assertPushed(ProcessImportBatch::class);
    }

    public function test_import_job_processes_csv(): void
    {
        $institution = Institution::factory()->create();
        $dataset = Dataset::factory()->create(['institution_id' => $institution->id]);
        $user = User::factory()->create(['institution_id' => $institution->id]);

        // Create required reference data
        $country = \App\Models\Country::factory()->create();
        $station = Station::factory()->create([
            'code' => 'ST-001',
            'country_id' => $country->id,
        ]);
        $unit = Unit::factory()->create(['symbol' => 'm3/s']);
        $parameter = Parameter::factory()->create([
            'code' => 'Q',
            'unit_id' => $unit->id,
        ]);

        // Create CSV content
        $csvContent = "station_code,parameter_code,unit,date,value,quality\n";
        $csvContent .= "ST-001,Q,m3/s,2024-01-15 10:00:00,125.5,G\n";
        $csvContent .= "ST-001,Q,m3/s,2024-01-15 11:00:00,130.2,G\n";

        Storage::disk('local')->put('imports/test.csv', $csvContent);

        $batch = ImportBatch::create([
            'dataset_id' => $dataset->id,
            'triggered_by_user_id' => $user->id,
            'file_path' => 'imports/test.csv',
            'file_name' => 'test.csv',
            'file_format' => 'csv',
            'status' => ImportStatus::PENDING,
            'config' => [
                'skip_header' => true,
                'date_format' => 'Y-m-d H:i:s',
            ],
            'rows_total' => 0,
            'rows_processed' => 0,
            'rows_success' => 0,
            'rows_failed' => 0,
        ]);

        // Process the job synchronously
        $job = new ProcessImportBatch($batch);
        $job->handle();

        $batch->refresh();

        $this->assertEquals(ImportStatus::SUCCESS, $batch->status);
        $this->assertEquals(2, $batch->rows_success);
        $this->assertEquals(0, $batch->rows_failed);

        $this->assertDatabaseHas('measurements', [
            'dataset_id' => $dataset->id,
            'station_id' => $station->id,
            'parameter_id' => $parameter->id,
            'value' => 125.5,
        ]);
    }

    public function test_import_records_errors(): void
    {
        $institution = Institution::factory()->create();
        $dataset = Dataset::factory()->create(['institution_id' => $institution->id]);
        $user = User::factory()->create(['institution_id' => $institution->id]);

        // CSV with invalid station code
        $csvContent = "station_code,parameter_code,unit,date,value,quality\n";
        $csvContent .= "INVALID-STATION,Q,m3/s,2024-01-15 10:00:00,125.5,G\n";

        Storage::disk('local')->put('imports/invalid.csv', $csvContent);

        $batch = ImportBatch::create([
            'dataset_id' => $dataset->id,
            'triggered_by_user_id' => $user->id,
            'file_path' => 'imports/invalid.csv',
            'file_name' => 'invalid.csv',
            'file_format' => 'csv',
            'status' => ImportStatus::PENDING,
            'config' => ['skip_header' => true],
            'rows_total' => 0,
            'rows_processed' => 0,
            'rows_success' => 0,
            'rows_failed' => 0,
        ]);

        $job = new ProcessImportBatch($batch);
        $job->handle();

        $batch->refresh();

        $this->assertEquals(ImportStatus::FAILED, $batch->status);
        $this->assertEquals(1, $batch->rows_failed);
        $this->assertNotEmpty($batch->errors);
    }
}
