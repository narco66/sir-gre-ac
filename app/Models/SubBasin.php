<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Sous-bassin
 */
class SubBasin extends Model
{
    use HasFactory;

    protected $fillable = [
        'basin_id',
        'code',
        'name',
        'name_en',
        'description',
        'area_km2',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'area_km2' => 'decimal:2',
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

    public function riverSegments(): HasMany
    {
        return $this->hasMany(RiverSegment::class);
    }

    public function stations(): HasMany
    {
        return $this->hasMany(Station::class);
    }

    public function infrastructures(): HasMany
    {
        return $this->hasMany(Infrastructure::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForBasin($query, int $basinId)
    {
        return $query->where('basin_id', $basinId);
    }
}
