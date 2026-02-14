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

class ProcessImportBatch implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 3600;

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
                $this->failBatch("Fichier introuvable: {$this->batch->file_path}");
                return;
            }

            $config = $this->batch->import_config ?? [];
            $format = $this->batch->file_type;

            if ($format === 'csv') {
                $this->processCsv($filePath, $config);
            } elseif (in_array($format, ['excel', 'xlsx', 'xls'], true)) {
                $this->processExcel($filePath, $config);
            } else {
                throw new \RuntimeException("Format non supporte: {$format}");
            }

            $finalStatus = ImportStatus::SUCCESS;
            $successCount = $this->batch->rows_inserted + $this->batch->rows_updated;

            if ($this->batch->rows_error > 0 && $successCount > 0) {
                $finalStatus = ImportStatus::PARTIAL;
            } elseif ($this->batch->rows_error > 0 && $successCount === 0) {
                $finalStatus = ImportStatus::FAILED;
            }

            $this->batch->update([
                'status' => $finalStatus,
                'completed_at' => now(),
            ]);

            Log::info("Import batch {$this->batch->id} completed", [
                'status' => $finalStatus->value,
                'rows_total' => $this->batch->rows_total,
                'rows_inserted' => $this->batch->rows_inserted,
                'rows_updated' => $this->batch->rows_updated,
                'rows_error' => $this->batch->rows_error,
            ]);
        } catch (\Throwable $e) {
            Log::error("Import batch {$this->batch->id} failed: {$e->getMessage()}");
            $this->failBatch($e->getMessage());
            throw $e;
        }
    }

    protected function processCsv(string $filePath, array $config): void
    {
        $records = $this->readCsvRecords($filePath, (bool) ($config['skip_header'] ?? true));
        $this->batch->update(['rows_total' => count($records)]);
        $mapping = $config['mapping'] ?? $this->getDefaultMapping();
        $dateFormat = $config['date_format'] ?? 'Y-m-d H:i:s';

        $processed = 0;
        $inserted = 0;
        $errorsCount = 0;
        $errors = [];

        $stationsCache = [];
        $parametersCache = [];
        $unitsCache = [];

        DB::beginTransaction();
        try {
            foreach ($records as $offset => $record) {
                $rowNumber = $offset + 2;

                try {
                    $data = $this->mapRecord($record, $mapping);
                    $stationId = $this->resolveStationId($data, $stationsCache);
                    $parameterId = $this->resolveParameterId($data, $parametersCache);
                    $unitId = $this->resolveUnitId($data, $unitsCache);
                    $measuredAt = $this->parseMeasuredAt($data['measured_at'] ?? '', $dateFormat);

                    Measurement::create([
                        'station_id' => $stationId,
                        'dataset_id' => $this->batch->dataset_id,
                        'parameter_id' => $parameterId,
                        'unit_id' => $unitId,
                        'measured_at' => $measuredAt,
                        'value' => (float) $data['value'],
                        'quality_flag' => $data['quality_flag'] ?? null,
                        'validation_status' => 'proposed',
                        'quality_comment' => $data['remarks'] ?? null,
                        'import_batch_id' => $this->batch->id,
                    ]);

                    $inserted++;
                } catch (\Throwable $e) {
                    $errorsCount++;
                    $errors[] = [
                        'row' => $rowNumber,
                        'message' => $e->getMessage(),
                        'value' => json_encode($record, JSON_UNESCAPED_UNICODE),
                    ];
                }

                $processed++;
                if ($processed % 100 === 0) {
                    $this->batch->update([
                        'rows_processed' => $processed,
                        'rows_inserted' => $inserted,
                        'rows_error' => $errorsCount,
                    ]);
                }
            }

            DB::commit();

            $this->batch->update([
                'rows_processed' => $processed,
                'rows_inserted' => $inserted,
                'rows_updated' => 0,
                'rows_skipped' => 0,
                'rows_error' => $errorsCount,
                'error_summary' => $errors,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function processExcel(string $filePath, array $config): void
    {
        throw new \RuntimeException('Import Excel non implemente. Utiliser CSV.');
    }

    /**
     * Read CSV with optional League\Csv support and a native fallback.
     */
    protected function readCsvRecords(string $filePath, bool $skipHeader = true): array
    {
        if (class_exists(\League\Csv\Reader::class)) {
            /** @var \League\Csv\Reader $csv */
            $csv = \League\Csv\Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset($skipHeader ? 0 : null);
            return iterator_to_array($csv->getRecords(), false);
        }

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            throw new \RuntimeException("Impossible de lire le fichier CSV: {$filePath}");
        }

        $records = [];
        $header = null;

        if ($skipHeader) {
            $header = fgetcsv($handle) ?: null;
        }

        while (($row = fgetcsv($handle)) !== false) {
            if ($header && count($header) === count($row)) {
                $records[] = array_combine($header, $row) ?: $row;
            } else {
                $records[] = $row;
            }
        }

        fclose($handle);

        return $records;
    }

    protected function mapRecord(array $record, array $mapping): array
    {
        $result = [];

        foreach ($mapping as $field => $column) {
            if (isset($record[$column])) {
                $result[$field] = trim((string) $record[$column]);
            } elseif (isset($record[$field])) {
                $result[$field] = trim((string) $record[$field]);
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

    private function resolveStationId(array $data, array &$cache): int
    {
        $stationKey = $data['station_code'] ?? $data['station_id'] ?? null;
        if (!$stationKey) {
            throw new \RuntimeException('Station non specifiee');
        }

        if (!isset($cache[$stationKey])) {
            $station = is_numeric($stationKey)
                ? Station::find($stationKey)
                : Station::where('code', $stationKey)->first();

            if (!$station) {
                throw new \RuntimeException("Station introuvable: {$stationKey}");
            }
            $cache[$stationKey] = $station->id;
        }

        return $cache[$stationKey];
    }

    private function resolveParameterId(array $data, array &$cache): int
    {
        $paramKey = $data['parameter_code'] ?? $data['parameter_id'] ?? null;
        if (!$paramKey) {
            throw new \RuntimeException('Parametre non specifie');
        }

        if (!isset($cache[$paramKey])) {
            $param = is_numeric($paramKey)
                ? Parameter::find($paramKey)
                : Parameter::where('code', $paramKey)->first();

            if (!$param) {
                throw new \RuntimeException("Parametre introuvable: {$paramKey}");
            }
            $cache[$paramKey] = $param->id;
        }

        return $cache[$paramKey];
    }

    private function resolveUnitId(array $data, array &$cache): ?int
    {
        $unitKey = $data['unit_symbol'] ?? $data['unit_id'] ?? null;
        if (!$unitKey) {
            return null;
        }

        if (!isset($cache[$unitKey])) {
            $unit = is_numeric($unitKey)
                ? Unit::find($unitKey)
                : Unit::where('symbol', $unitKey)->first();

            if ($unit) {
                $cache[$unitKey] = $unit->id;
            }
        }

        return $cache[$unitKey] ?? null;
    }

    private function parseMeasuredAt(string $value, string $dateFormat): \DateTime
    {
        $measuredAt = \DateTime::createFromFormat($dateFormat, $value);
        if ($measuredAt === false) {
            $measuredAt = new \DateTime($value);
        }

        return $measuredAt;
    }

    private function failBatch(string $message): void
    {
        $errors = $this->batch->error_summary ?? [];
        $errors[] = ['message' => $message, 'row' => null];

        $this->batch->update([
            'status' => ImportStatus::FAILED,
            'completed_at' => now(),
            'error_summary' => $errors,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Import batch job failed: {$exception->getMessage()}");
        $this->failBatch("Job failed: {$exception->getMessage()}");
    }
}
