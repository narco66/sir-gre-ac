<?php

namespace App\Jobs;

use App\Enums\ImportStatus;
use App\Models\ImportBatch;
use App\Models\Measurement;
use App\Models\Parameter;
use App\Models\Station;
use App\Models\Unit;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;

class ProcessImportBatch implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 3600; // 1 heure

    public function __construct(
        public ImportBatch $batch
    ) {}

    public function handle(): void
    {
        try {
            $this->batch->update([
                'status' => ImportStatus::PROCESSING,
                'started_at' => now(),
            ]);

            $filePath = Storage::disk('local')->path($this->batch->file_path);

            if (!file_exists($filePath)) {
                $message = "Fichier introuvable: {$this->batch->file_path}";
                $this->batch->update([
                    'status' => ImportStatus::FAILED,
                    'completed_at' => now(),
                    'errors' => array_merge($this->batch->errors ?? [], [
                        ['message' => $message, 'row' => null],
                    ]),
                ]);

                Log::warning("Import batch {$this->batch->id} aborted: {$message}");
                return;
            }

            $config = $this->batch->config ?? [];
            $format = $this->batch->file_format;

            if ($format === 'csv') {
                $this->processCsv($filePath, $config);
            } elseif (in_array($format, ['excel', 'xlsx', 'xls'])) {
                $this->processExcel($filePath, $config);
            } else {
                throw new \Exception("Format non supporté: {$format}");
            }

            // Déterminer le statut final
            $finalStatus = ImportStatus::SUCCESS;
            if ($this->batch->rows_failed > 0 && $this->batch->rows_success > 0) {
                $finalStatus = ImportStatus::PARTIAL;
            } elseif ($this->batch->rows_failed > 0 && $this->batch->rows_success === 0) {
                $finalStatus = ImportStatus::FAILED;
            }

            $this->batch->update([
                'status' => $finalStatus,
                'completed_at' => now(),
            ]);

            Log::info("Import batch {$this->batch->id} completed", [
                'status' => $finalStatus->value,
                'rows_total' => $this->batch->rows_total,
                'rows_success' => $this->batch->rows_success,
                'rows_failed' => $this->batch->rows_failed,
            ]);

        } catch (\Exception $e) {
            Log::error("Import batch {$this->batch->id} failed: {$e->getMessage()}");

            $this->batch->update([
                'status' => ImportStatus::FAILED,
                'completed_at' => now(),
                'errors' => array_merge($this->batch->errors ?? [], [
                    ['message' => $e->getMessage(), 'row' => null],
                ]),
            ]);

            throw $e;
        }
    }

    protected function processCsv(string $filePath, array $config): void
    {
        $csv = Reader::createFromPath($filePath, 'r');
        $csv->setHeaderOffset($config['skip_header'] ?? true ? 0 : null);

        $records = $csv->getRecords();
        $total = iterator_count($csv->getRecords());

        $this->batch->update(['rows_total' => $total]);

        $mapping = $config['mapping'] ?? $this->getDefaultMapping();
        $dateFormat = $config['date_format'] ?? 'Y-m-d H:i:s';
        $errors = [];
        $processed = 0;
        $success = 0;
        $failed = 0;

        // Cache pour les lookups
        $stationsCache = [];
        $parametersCache = [];
        $unitsCache = [];

        DB::beginTransaction();

        try {
            foreach ($records as $offset => $record) {
                $rowNumber = $offset + 2; // +1 pour 0-indexed, +1 pour header

                try {
                    $data = $this->mapRecord($record, $mapping);

                    // Résoudre la station
                    $stationKey = $data['station_code'] ?? $data['station_id'] ?? null;
                    if (!$stationKey) {
                        throw new \Exception("Station non spécifiée");
                    }

                    if (!isset($stationsCache[$stationKey])) {
                        $station = is_numeric($stationKey)
                            ? Station::find($stationKey)
                            : Station::where('code', $stationKey)->first();

                        if (!$station) {
                            throw new \Exception("Station introuvable: {$stationKey}");
                        }
                        $stationsCache[$stationKey] = $station->id;
                    }

                    // Résoudre le paramètre
                    $paramKey = $data['parameter_code'] ?? $data['parameter_id'] ?? null;
                    if (!$paramKey) {
                        throw new \Exception("Paramètre non spécifié");
                    }

                    if (!isset($parametersCache[$paramKey])) {
                        $param = is_numeric($paramKey)
                            ? Parameter::find($paramKey)
                            : Parameter::where('code', $paramKey)->first();

                        if (!$param) {
                            throw new \Exception("Paramètre introuvable: {$paramKey}");
                        }
                        $parametersCache[$paramKey] = $param->id;
                    }

                    // Résoudre l'unité
                    $unitKey = $data['unit_symbol'] ?? $data['unit_id'] ?? null;
                    if ($unitKey && !isset($unitsCache[$unitKey])) {
                        $unit = is_numeric($unitKey)
                            ? Unit::find($unitKey)
                            : Unit::where('symbol', $unitKey)->first();

                        if ($unit) {
                            $unitsCache[$unitKey] = $unit->id;
                        }
                    }

                    // Parser la date
                    $measuredAt = \DateTime::createFromFormat($dateFormat, $data['measured_at'] ?? '');
                    if (!$measuredAt) {
                        $measuredAt = new \DateTime($data['measured_at']);
                    }

                    // Créer la mesure
                    Measurement::create([
                        'station_id' => $stationsCache[$stationKey],
                        'dataset_id' => $this->batch->dataset_id,
                        'parameter_id' => $parametersCache[$paramKey],
                        'unit_id' => $unitsCache[$unitKey] ?? null,
                        'measured_at' => $measuredAt,
                        'value' => (float) $data['value'],
                        'quality_flag' => $data['quality_flag'] ?? null,
                        'validation_status' => 'proposed',
                        'remarks' => $data['remarks'] ?? null,
                        'import_batch_id' => $this->batch->id,
                    ]);

                    $success++;

                } catch (\Exception $e) {
                    $failed++;
                    $errors[] = [
                        'row' => $rowNumber,
                        'message' => $e->getMessage(),
                        'value' => json_encode($record),
                    ];
                }

                $processed++;

                // Mettre à jour la progression tous les 100 enregistrements
                if ($processed % 100 === 0) {
                    $this->batch->update([
                        'rows_processed' => $processed,
                        'rows_success' => $success,
                        'rows_failed' => $failed,
                    ]);
                }
            }

            DB::commit();

            $this->batch->update([
                'rows_processed' => $processed,
                'rows_success' => $success,
                'rows_failed' => $failed,
                'errors' => $errors,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function processExcel(string $filePath, array $config): void
    {
        // Utiliser Maatwebsite Excel
        // Pour l'instant, convertir en CSV et traiter
        throw new \Exception("Import Excel non encore implémenté. Veuillez utiliser le format CSV.");
    }

    protected function mapRecord(array $record, array $mapping): array
    {
        $result = [];

        foreach ($mapping as $field => $column) {
            if (isset($record[$column])) {
                $result[$field] = trim($record[$column]);
            } elseif (isset($record[$field])) {
                $result[$field] = trim($record[$field]);
            }
        }

        return $result;
    }

    protected function getDefaultMapping(): array
    {
        return [
            'station_code' => 'station_code',
            'parameter_code' => 'parameter_code',
            'unit_symbol' => 'unit',
            'measured_at' => 'date',
            'value' => 'value',
            'quality_flag' => 'quality',
            'remarks' => 'remarks',
        ];
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Import batch job failed: {$exception->getMessage()}");

        $this->batch->update([
            'status' => ImportStatus::FAILED,
            'completed_at' => now(),
            'errors' => array_merge($this->batch->errors ?? [], [
                ['message' => "Job failed: {$exception->getMessage()}", 'row' => null],
            ]),
        ]);
    }
}
