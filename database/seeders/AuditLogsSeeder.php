<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Dataset;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AuditLogsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $dataset = Dataset::first();
        $station = Station::first();

        if (! $user) {
            return;
        }

        AuditLog::create([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'institution_id' => $user->institution_id,
            'action' => 'login',
            'action_category' => 'auth',
            'auditable_type' => null,
            'auditable_id' => null,
            'metadata' => ['source' => 'seeder'],
            'request_id' => Str::uuid()->toString(),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Seeder',
            'url' => '/login',
            'method' => 'POST',
            'performed_at' => now()->subDays(3),
        ]);

        if ($dataset) {
            AuditLog::create([
                'user_id' => $user->id,
                'user_email' => $user->email,
                'institution_id' => $user->institution_id,
                'action' => 'publish',
                'action_category' => 'workflow',
                'auditable_type' => Dataset::class,
                'auditable_id' => $dataset->id,
                'before' => ['status' => 'validated'],
                'after' => ['status' => 'published'],
                'metadata' => ['dataset_code' => $dataset->code],
                'request_id' => Str::uuid()->toString(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'url' => "/admin/datasets/{$dataset->id}/publish",
                'method' => 'POST',
                'performed_at' => now()->subDays(2),
            ]);
        }

        if ($station) {
            AuditLog::create([
                'user_id' => $user->id,
                'user_email' => $user->email,
                'institution_id' => $user->institution_id,
                'action' => 'update',
                'action_category' => 'data',
                'auditable_type' => Station::class,
                'auditable_id' => $station->id,
                'before' => ['status' => 'inactive'],
                'after' => ['status' => 'active'],
                'metadata' => ['station_code' => $station->code],
                'request_id' => Str::uuid()->toString(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'url' => "/admin/stations/{$station->id}",
                'method' => 'PATCH',
                'performed_at' => now()->subDays(1),
            ]);
        }

        $this->command->info('Audit logs seeded.');
    }
}
