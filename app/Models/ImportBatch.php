<?php

namespace App\Models;

use App\Enums\ImportStatus;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle Lot d'import
 */
class ImportBatch extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'data_source_id',
        'dataset_id',
        'triggered_by_user_id',
        'original_filename',
        'file_path',
        'file_type',
        'file_size',
        'file_checksum',
        'field_mapping',
        'import_config',
        'status',
        'started_at',
        'completed_at',
        'rows_total',
        'rows_processed',
        'rows_inserted',
        'rows_updated',
        'rows_skipped',
        'rows_error',
        'log_file_path',
        'error_summary',
        'notes',
        // Legacy compatibility with previous import contract.
        'file_name',
        'file_format',
        'config',
        'rows_success',
        'rows_failed',
        'errors',
    ];

    protected function casts(): array
    {
        return [
            'status' => ImportStatus::class,
            'field_mapping' => 'array',
            'import_config' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'rows_total' => 'integer',
            'rows_processed' => 'integer',
            'rows_inserted' => 'integer',
            'rows_updated' => 'integer',
            'rows_skipped' => 'integer',
            'rows_error' => 'integer',
            'file_size' => 'integer',
            'error_summary' => 'array',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function dataSource(): BelongsTo
    {
        return $this->belongsTo(DataSource::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function triggeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by_user_id');
    }

    public function stagingRecords(): HasMany
    {
        return $this->hasMany(ImportStaging::class);
    }

    public function qualityResults(): HasMany
    {
        return $this->hasMany(QualityResult::class);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function validationWorkflows(): HasMany
    {
        return $this->hasMany(ValidationWorkflow::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeSuccessful($query)
    {
        return $query->where('status', ImportStatus::SUCCESS);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', ImportStatus::FAILED);
    }

    public function scopePending($query)
    {
        return $query->where('status', ImportStatus::PENDING);
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', ImportStatus::PROCESSING);
    }

    public function scopeForDataset($query, int $datasetId)
    {
        return $query->where('dataset_id', $datasetId);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isComplete(): bool
    {
        return $this->status->isTerminal();
    }

    public function isSuccessful(): bool
    {
        return $this->status === ImportStatus::SUCCESS;
    }

    public function hasErrors(): bool
    {
        return $this->rows_error > 0;
    }

    public function getProgressPercentAttribute(): float
    {
        if ($this->rows_total === 0) {
            return 0;
        }
        return round(($this->rows_processed / $this->rows_total) * 100, 2);
    }

    public function getSuccessRateAttribute(): float
    {
        if ($this->rows_processed === 0) {
            return 0;
        }
        return round((($this->rows_inserted + $this->rows_updated) / $this->rows_processed) * 100, 2);
    }

    public function getDurationAttribute(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }
        return $this->completed_at->diffInSeconds($this->started_at);
    }

    public function getFileSizeHumanAttribute(): ?string
    {
        if (!$this->file_size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $i = 0;

        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2) . ' ' . $units[$i];
    }

    public function markAsProcessing(): void
    {
        $this->update([
            'status' => ImportStatus::PROCESSING,
            'started_at' => now(),
        ]);
    }

    public function markAsCompleted(ImportStatus $status): void
    {
        $this->update([
            'status' => $status,
            'completed_at' => now(),
        ]);
    }

    public function getFileNameAttribute(): ?string
    {
        return $this->original_filename;
    }

    public function setFileNameAttribute(mixed $value): void
    {
        $this->attributes['original_filename'] = $value;
    }

    public function getFileFormatAttribute(): ?string
    {
        return $this->file_type;
    }

    public function setFileFormatAttribute(mixed $value): void
    {
        $this->attributes['file_type'] = $value;
    }

    public function getConfigAttribute(): ?array
    {
        return $this->import_config;
    }

    public function setConfigAttribute(mixed $value): void
    {
        $this->attributes['import_config'] = json_encode($value ?? [], JSON_UNESCAPED_UNICODE);
    }

    public function getRowsSuccessAttribute(): int
    {
        return (int) ($this->rows_inserted + $this->rows_updated);
    }

    public function setRowsSuccessAttribute(mixed $value): void
    {
        $this->attributes['rows_inserted'] = (int) $value;
    }

    public function getRowsFailedAttribute(): int
    {
        return (int) $this->rows_error;
    }

    public function setRowsFailedAttribute(mixed $value): void
    {
        $this->attributes['rows_error'] = (int) $value;
    }

    public function getErrorsAttribute(): ?array
    {
        return $this->error_summary;
    }

    public function setErrorsAttribute(mixed $value): void
    {
        $this->attributes['error_summary'] = json_encode($value ?? [], JSON_UNESCAPED_UNICODE);
    }
}
