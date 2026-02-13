<?php

namespace Database\Seeders;

use App\Models\Dataset;
use App\Models\ImportBatch;
use App\Models\Measurement;
use App\Models\MeasurementAggregate;
use App\Models\MeasurementCorrection;
use App\Models\Parameter;
use App\Models\Station;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class MeasurementsSeeder extends Seeder
{
    public function run(): void
    {
        $stations = Station::query()->take(5)->get();
        $parameters = Parameter::query()->take(3)->get();
        $datasets = Dataset::query()->take(3)->get();
        $user = User::first();

        foreach ($stations as $stationIndex => $station) {
            foreach ($parameters as $parameterIndex => $parameter) {
                $dataset = $datasets->get(($stationIndex + $parameterIndex) % $datasets->count());
                $unit = Unit::find($parameter->default_unit_id) ?? Unit::query()->first();
                $batch = ImportBatch::where('dataset_id', $dataset->id)->first();

                $values = [];
                for ($day = 0; $day < 10; $day++) {
                    $value = rand(10, 120) / 1.5;
                    $values[] = $value;

                    $measurement = Measurement::create([
                        'dataset_id' => $dataset->id,
                        'station_id' => $station->id,
                        'parameter_id' => $parameter->id,
                        'unit_id' => $unit?->id,
                        'measured_at' => now()->subDays($day),
                        'value' => $value,
                        'validation_status' => $day % 3 === 0 ? 'validated' : 'proposed',
                        'quality_flag' => $day % 4 === 0 ? 'G' : null,
                        'quality_comment' => $day % 4 === 0 ? 'Contrôle OK' : null,
                        'measurement_method' => 'manual',
                        'import_batch_id' => $batch?->id,
                        'metadata' => ['operator' => 'CEEAC'],
                    ]);

                    if ($day === 2 && $user) {
                        MeasurementCorrection::create([
                            'measurement_id' => $measurement->id,
                            'old_value' => $value,
                            'new_value' => $value + 2,
                            'old_validation_status' => $measurement->validation_status,
                            'new_validation_status' => $measurement->validation_status,
                            'reason' => 'Correction mineure sur la valeur brute.',
                            'corrected_by' => $user->id,
                            'corrected_at' => now()->subDays(1),
                        ]);
                    }
                }

                if ($values) {
                    $min = min($values);
                    $max = max($values);
                    $avg = array_sum($values) / count($values);
                    MeasurementAggregate::create([
                        'station_id' => $station->id,
                        'parameter_id' => $parameter->id,
                        'period' => 'daily',
                        'period_start' => now()->subDays(9)->toDateString(),
                        'period_end' => now()->toDateString(),
                        'value_min' => $min,
                        'value_max' => $max,
                        'value_avg' => $avg,
                        'value_sum' => array_sum($values),
                        'value_stddev' => null,
                        'count_total' => count($values),
                        'count_valid' => count($values),
                        'count_missing' => 0,
                        'completeness_rate' => 100,
                    ]);
                }
            }
        }

        $this->command->info('Measurements, corrections and aggregates seeded.');
    }
}
