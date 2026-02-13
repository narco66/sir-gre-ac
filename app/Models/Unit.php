<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Unité de mesure
 */
class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'dimension',
        'conversion_factor',
        'base_unit_code',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'conversion_factor' => 'decimal:10',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function parameters(): HasMany
    {
        return $this->hasMany(Parameter::class, 'default_unit_id');
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function baseUnit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_code', 'code');
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForDimension($query, string $dimension)
    {
        return $query->where('dimension', $dimension);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayAttribute(): string
    {
        return "{$this->name} ({$this->symbol})";
    }

    public function convertTo(float $value, Unit $targetUnit): ?float
    {
        if ($this->dimension !== $targetUnit->dimension) {
            return null;
        }

        // Convert to base unit, then to target
        $baseValue = $value * $this->conversion_factor;
        return $baseValue / $targetUnit->conversion_factor;
    }
}
