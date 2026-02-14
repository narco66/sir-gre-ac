<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Paramètre mesuré
 */
class Parameter extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'name_en',
        'category',
        'default_unit_id',
        'unit_id',
        'min_value',
        'max_value',
        'alert_threshold_low',
        'alert_threshold_high',
        'description',
        'measurement_method',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_value' => 'decimal:6',
            'max_value' => 'decimal:6',
            'alert_threshold_low' => 'decimal:6',
            'alert_threshold_high' => 'decimal:6',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function defaultUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'default_unit_id');
    }

    public function unit(): BelongsTo
    {
        return $this->defaultUnit();
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeHydrological($query)
    {
        return $query->where('category', 'hydrology');
    }

    public function scopeQuality($query)
    {
        return $query->where('category', 'quality');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayAttribute(): string
    {
        $unit = $this->defaultUnit;
        return $unit ? "{$this->name} ({$unit->symbol})" : $this->name;
    }

    public function isValueInRange(float $value): bool
    {
        if ($this->min_value !== null && $value < $this->min_value) {
            return false;
        }
        if ($this->max_value !== null && $value > $this->max_value) {
            return false;
        }
        return true;
    }

    public function isValueAlert(float $value): bool
    {
        if ($this->alert_threshold_low !== null && $value < $this->alert_threshold_low) {
            return true;
        }
        if ($this->alert_threshold_high !== null && $value > $this->alert_threshold_high) {
            return true;
        }
        return false;
    }

    public function getUnitIdAttribute(): ?int
    {
        $value = $this->attributes['default_unit_id'] ?? null;
        return $value !== null ? (int) $value : null;
    }

    public function setUnitIdAttribute(?int $value): void
    {
        $this->attributes['default_unit_id'] = $value;
    }
}
