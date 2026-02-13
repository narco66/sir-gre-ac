<?php

namespace Database\Seeders;

use App\Models\DataSource;
use App\Models\Institution;
use Illuminate\Database\Seeder;

class DataSourcesSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::all();
        $types = ['api', 'file', 'sftp', 'manual', 'portal'];

        foreach ($institutions as $index => $institution) {
            DataSource::updateOrCreate(
                ['name' => "Source {$institution->short_name}"],
                [
                    'institution_id' => $institution->id,
                    'type' => $types[$index % count($types)],
                    'endpoint' => "https://data.{$institution->code}.org/api",
                    'auth_type' => $index % 2 === 0 ? 'api_key' : 'none',
                    'config' => [
                        'format' => $index % 2 === 0 ? 'json' : 'csv',
                        'frequency' => 'monthly',
                    ],
                    'description' => 'Source de données institutionnelle.',
                    'status' => 'active',
                    'last_sync_at' => now()->subDays(rand(1, 20)),
                ]
            );
        }

        $this->command->info('Data sources seeded.');
    }
}
