<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Score qualité agrégé par dataset
 */
class DatasetQualityScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'dataset_id',
        'assessed_date',
        'validity_score',
        'completeness_score',
        'consistency_score',
        'uniqueness_score',
        'timeliness_score',
        'spatial_score',
        'overall_score',
        'rules_passed',
        'rules_failed',
        'critical_issues',
        'warnings',
        'summary',
    ];

    protected function casts(): array
    {
        return [
            'assessed_date' => 'date',
            'validity_score' => 'decimal:2',
            'completeness_score' => 'decimal:2',
            'consistency_score' => 'decimal:2',
            'uniqueness_score' => 'decimal:2',
            'timeliness_score' => 'decimal:2',
            'spatial_score' => 'decimal:2',
            'overall_score' => 'decimal:2',
            'rules_passed' => 'integer',
            'rules_failed' => 'integer',
            'critical_issues' => 'integer',
            'warnings' => 'integer',
            'summary' => 'array',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeForDataset($query, int $datasetId)
    {
        return $query->where('dataset_id', $datasetId);
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('assessed_date');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getScoresByCategory(): array
    {
        return [
            'validity' => $this->validity_score,
            'completeness' => $this->completeness_score,
            'consistency' => $this->consistency_score,
            'uniqueness' => $this->uniqueness_score,
            'timeliness' => $this->timeliness_score,
            'spatial' => $this->spatial_score,
        ];
    }

    public function getQualityLevel(): string
    {
        $score = $this->overall_score ?? 0;

        if ($score >= 90) return 'excellent';
        if ($score >= 75) return 'good';
        if ($score >= 50) return 'acceptable';
        if ($score >= 25) return 'poor';
        return 'critical';
    }

    public function hasCriticalIssues(): bool
    {
        return $this->critical_issues > 0;
    }
}
