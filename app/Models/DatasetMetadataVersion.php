<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Version de métadonnées de dataset
 */
class DatasetMetadataVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'dataset_id',
        'version',
        'producer',
        'collection_method',
        'quality_description',
        'language',
        'character_set',
        'topic_category',
        'keywords',
        'use_constraints',
        'contact_name',
        'contact_email',
        'contact_phone',
        'checksum',
        'created_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'keywords' => 'array',
            'published_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('version');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isPublished(): bool
    {
        return $this->published_at !== null;
    }

    public function getKeywordsListAttribute(): array
    {
        return $this->keywords ?? [];
    }

    public function computeChecksum(): string
    {
        $content = json_encode([
            'producer' => $this->producer,
            'collection_method' => $this->collection_method,
            'quality_description' => $this->quality_description,
            'keywords' => $this->keywords,
            'use_constraints' => $this->use_constraints,
        ]);

        return hash('sha256', $content);
    }
}
