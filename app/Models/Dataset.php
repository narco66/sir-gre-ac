<?php

namespace App\Models;

use App\Enums\DataClassification;
use App\Enums\WorkflowState;
use App\Traits\Auditable;
use App\Traits\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle Dataset (Jeu de données)
 */
class Dataset extends Model
{
    use HasFactory, SoftDeletes, Auditable, BelongsToInstitution;

    protected $fillable = [
        'code',
        'title',
        'description',
        'institution_id',
        'classification',
        'license',
        'access_constraints',
        'spatial_coverage',
        'temporal_coverage_start',
        'temporal_coverage_end',
        'update_frequency',
        'last_updated_at',
        'status',
        'quality_score',
        'quality_assessed_at',
        'record_count',
        'download_count',
        'view_count',
        'version',
        'published_at',
        'retired_at',
    ];

    protected function casts(): array
    {
        return [
            'classification' => DataClassification::class,
            'status' => WorkflowState::class,
            'spatial_coverage' => 'array',
            'temporal_coverage_start' => 'date',
            'temporal_coverage_end' => 'date',
            'last_updated_at' => 'datetime',
            'quality_score' => 'decimal:2',
            'quality_assessed_at' => 'datetime',
            'record_count' => 'integer',
            'download_count' => 'integer',
            'view_count' => 'integer',
            'version' => 'integer',
            'published_at' => 'datetime',
            'retired_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function metadataVersions(): HasMany
    {
        return $this->hasMany(DatasetMetadataVersion::class);
    }

    public function currentMetadata(): HasOne
    {
        return $this->hasOne(DatasetMetadataVersion::class)
            ->orderByDesc('version')
            ->limit(1);
    }

    public function importBatches(): HasMany
    {
        return $this->hasMany(ImportBatch::class);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class, 'measurements', 'dataset_id', 'station_id')
            ->distinct();
    }

    public function qualityResults(): HasMany
    {
        return $this->hasMany(QualityResult::class);
    }

    public function qualityIssues(): HasMany
    {
        return $this->qualityResults()->where('passed', false);
    }

    public function qualityScores(): HasMany
    {
        return $this->hasMany(DatasetQualityScore::class);
    }

    public function validationWorkflows(): HasMany
    {
        return $this->hasMany(ValidationWorkflow::class);
    }

    public function currentWorkflow(): HasOne
    {
        return $this->hasOne(ValidationWorkflow::class)
            ->orderByDesc('created_at')
            ->limit(1);
    }

    public function gisLayers(): HasMany
    {
        return $this->hasMany(GisLayer::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopePublished($query)
    {
        return $query->where('status', WorkflowState::PUBLISHED);
    }

    public function scopePublic($query)
    {
        return $query->where('classification', DataClassification::PUBLIC);
    }

    public function scopeForClassification($query, DataClassification|string $classification)
    {
        $value = $classification instanceof DataClassification ? $classification->value : $classification;
        return $query->where('classification', $value);
    }

    public function scopeWithQuality($query, float $minScore)
    {
        return $query->where('quality_score', '>=', $minScore);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'ILIKE', "%{$term}%")
              ->orWhere('description', 'ILIKE', "%{$term}%")
              ->orWhere('code', 'ILIKE', "%{$term}%");
        });
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayNameAttribute(): string
    {
        return $this->title;
    }

    public function isPublished(): bool
    {
        return $this->status === WorkflowState::PUBLISHED;
    }

    public function isPublic(): bool
    {
        return $this->classification === DataClassification::PUBLIC;
    }

    public function canBeExported(): bool
    {
        return $this->classification->canExport();
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function incrementDownloadCount(): void
    {
        $this->increment('download_count');
    }

    public function getNextMetadataVersion(): int
    {
        return ($this->metadataVersions()->max('version') ?? 0) + 1;
    }

    public function getTemporalCoverageAttribute(): ?string
    {
        if (!$this->temporal_coverage_start && !$this->temporal_coverage_end) {
            return null;
        }

        $start = $this->temporal_coverage_start?->format('Y-m-d') ?? '...';
        $end = $this->temporal_coverage_end?->format('Y-m-d') ?? '...';

        return "{$start} - {$end}";
    }
}
