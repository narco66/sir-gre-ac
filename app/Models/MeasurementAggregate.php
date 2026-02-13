<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Agrégation de mesures (pré-calculées)
 */
class MeasurementAggregate extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'parameter_id',
        'period',
        'period_start',
        'period_end',
        'value_min',
        'value_max',
        'value_avg',
        'value_sum',
        'value_stddev',
        'count_total',
        'count_valid',
        'count_missing',
        'completeness_rate',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'value_min' => 'decimal:6',
            'value_max' => 'decimal:6',
            'value_avg' => 'decimal:6',
            'value_sum' => 'decimal:6',
            'value_stddev' => 'decimal:6',
            'count_total' => 'integer',
            'count_valid' => 'integer',
            'count_missing' => 'integer',
            'completeness_rate' => 'decimal:2',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function parameter(): BelongsTo
    {
        return $this->belongsTo(Parameter::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeForStation($query, int $stationId)
    {
        return $query->where('station_id', $stationId);
    }

    public function scopeForParameter($query, int $parameterId)
    {
        return $query->where('parameter_id', $parameterId);
    }

    public function scopeForPeriod($query, string $period)
    {
        return $query->where('period', $period);
    }

    public function scopeDaily($query)
    {
        return $query->where('period', 'daily');
    }

    public function scopeMonthly($query)
    {
        return $query->where('period', 'monthly');
    }

    public function scopeYearly($query)
    {
        return $query->where('period', 'yearly');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isComplete(): bool
    {
        return $this->completeness_rate >= 95;
    }

    public function getAmplitudeAttribute(): ?float
    {
        if ($this->value_min === null || $this->value_max === null) {
            return null;
        }
        return $this->value_max - $this->value_min;
    }
}
