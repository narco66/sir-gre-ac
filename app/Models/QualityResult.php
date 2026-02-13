<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Modèle Résultat de contrôle qualité
 */
class QualityResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_batch_id',
        'dataset_id',
        'quality_rule_id',
        'target_type',
        'target_id',
        'passed',
        'score',
        'details',
        'affected_records',
        'executed_by',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'passed' => 'boolean',
            'score' => 'decimal:2',
            'details' => 'array',
            'affected_records' => 'integer',
            'executed_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function qualityRule(): BelongsTo
    {
        return $this->belongsTo(QualityRule::class);
    }

    public function rule(): BelongsTo
    {
        return $this->qualityRule();
    }

    public function target(): MorphTo
    {
        return $this->morphTo();
    }

    public function executor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function getSeverityAttribute(): string
    {
        $severity = $this->qualityRule?->severity;
        return $severity?->value ?? 'info';
    }

    public function getMessageAttribute(): string
    {
        if ($this->qualityRule?->error_message) {
            return $this->qualityRule->error_message;
        }

        if (is_array($this->details) && isset($this->details['message'])) {
            return (string) $this->details['message'];
        }

        return $this->qualityRule?->name ?? 'Probleme de qualite';
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopePassed($query)
    {
        return $query->where('passed', true);
    }

    public function scopeFailed($query)
    {
        return $query->where('passed', false);
    }

    public function scopeForDataset($query, int $datasetId)
    {
        return $query->where('dataset_id', $datasetId);
    }

    public function scopeForBatch($query, int $batchId)
    {
        return $query->where('import_batch_id', $batchId);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function hasPassed(): bool
    {
        return $this->passed;
    }

    public function getSeverityLabel(): string
    {
        return $this->qualityRule?->severity?->label() ?? 'Inconnu';
    }
}
