<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Tronçon hydrographique
 */
class RiverSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_basin_id',
        'basin_id',
        'code',
        'name',
        'name_en',
        'type',
        'length_km',
        'strahler_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'length_km' => 'decimal:2',
            'strahler_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function basin(): BelongsTo
    {
        return $this->belongsTo(Basin::class);
    }

    public function subBasin(): BelongsTo
    {
        return $this->belongsTo(SubBasin::class);
    }

    public function stations(): HasMany
    {
        return $this->hasMany(Station::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForBasin($query, int $basinId)
    {
        return $query->where('basin_id', $basinId);
    }
}
