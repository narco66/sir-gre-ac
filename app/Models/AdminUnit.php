<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Unité Administrative
 */
class AdminUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'parent_id',
        'code',
        'name',
        'name_en',
        'level',
        'level_order',
        'area_km2',
        'population',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'area_km2' => 'decimal:2',
            'population' => 'integer',
            'level_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(AdminUnit::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(AdminUnit::class, 'parent_id');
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

    public function scopeForCountry($query, int $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    public function scopeOfLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getFullPathAttribute(): string
    {
        $path = [$this->name];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }

        return implode(' > ', $path);
    }
}
