<?php

namespace Database\Seeders;

use App\Models\DataSource;
use App\Models\Dataset;
use App\Models\ImportBatch;
use App\Models\ImportStaging;
use App\Models\QualityResult;
use App\Models\QualityRule;
use App\Models\User;
use App\Models\ValidationWorkflow;
use App\Models\WorkflowAction;
use Illuminate\Database\Seeder;

class ImportsSeeder extends Seeder
{
    public function run(): void
    {
        $datasets = Dataset::all();
        $sources = DataSource::all();
        $users = User::all();
        $rules = QualityRule::all();

        foreach ($datasets as $dataset) {
            $source = $sources->random();
            $user = $users->random();

            $batch = ImportBatch::create([
                'data_source_id' => $source->id,
                'dataset_id' => $dataset->id,
                'triggered_by_user_id' => $user->id,
                'original_filename' => strtolower(str_replace(' ', '_', $dataset->title)) . '.csv',
                'file_path' => "imports/{$dataset->code}/batch.csv",
                'file_type' => 'csv',
                'file_size' => rand(20000, 800000),
                'file_checksum' => hash('sha256', $dataset->code),
                'field_mapping' => ['value' => 'value', 'date' => 'measured_at'],
                'import_config' => ['timezone' => 'UTC', 'delimiter' => ';'],
                'status' => 'success',
                'started_at' => now()->subDays(rand(3, 20)),
                'completed_at' => now()->subDays(rand(1, 2)),
                'rows_total' => 120,
                'rows_processed' => 120,
                'rows_inserted' => 110,
                'rows_updated' => 5,
                'rows_skipped' => 3,
                'rows_error' => 2,
                'log_file_path' => "logs/imports/{$dataset->code}.log",
                'error_summary' => ['missing_values' => 2],
                'notes' => 'Import automatique planifié.',
            ]);

            for ($i = 1; $i <= 3; $i++) {
                ImportStaging::create([
                    'import_batch_id' => $batch->id,
                    'row_number' => $i,
                    'raw_data' => [
                        'station' => "ST-{$i}",
                        'value' => rand(10, 90),
                        'measured_at' => now()->subDays($i)->toDateString(),
                    ],
                    'validated_data' => [
                        'value' => rand(10, 90),
                        'measured_at' => now()->subDays($i)->toDateString(),
                    ],
                    'status' => $i === 3 ? 'invalid' : 'valid',
                    'validation_errors' => $i === 3 ? ['value' => 'Out of range'] : null,
                ]);
            }

            if ($rules->isNotEmpty()) {
                $rule = $rules->random();
                QualityResult::create([
                    'import_batch_id' => $batch->id,
                    'dataset_id' => $dataset->id,
                    'quality_rule_id' => $rule->id,
                    'passed' => true,
                    'score' => 88.5,
                    'details' => ['note' => 'Contrôle ok'],
                    'affected_records' => 0,
                    'executed_by' => $user->id,
                    'executed_at' => now()->subDays(1),
                ]);
            }

            $workflowState = $dataset->status->value ?? 'proposed';
            $workflow = ValidationWorkflow::create([
                'dataset_id' => $dataset->id,
                'import_batch_id' => $batch->id,
                'state' => $workflowState,
                'notes' => 'Workflow initial de validation.',
                'submitted_at' => now()->subDays(15),
                'reviewed_at' => now()->subDays(10),
                'validated_at' => now()->subDays(6),
                'published_at' => $workflowState === 'published' ? now()->subDays(4) : null,
                'submitted_by' => $user->id,
                'reviewed_by' => $user->id,
                'validated_by' => $user->id,
                'published_by' => $workflowState === 'published' ? $user->id : null,
            ]);

            WorkflowAction::create([
                'workflow_id' => $workflow->id,
                'user_id' => $user->id,
                'action' => 'submit',
                'from_state' => 'draft',
                'to_state' => 'proposed',
                'comment' => 'Soumission initiale.',
                'ip_address' => '127.0.0.1',
                'performed_at' => now()->subDays(15),
            ]);

            WorkflowAction::create([
                'workflow_id' => $workflow->id,
                'user_id' => $user->id,
                'action' => 'review',
                'from_state' => 'proposed',
                'to_state' => 'in_review',
                'comment' => 'Revue rapide.',
                'ip_address' => '127.0.0.1',
                'performed_at' => now()->subDays(10),
            ]);
        }

        $this->command->info('Imports, staging, quality results and workflows seeded.');
    }
}
