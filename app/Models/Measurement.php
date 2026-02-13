<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Mesure (séries temporelles)
 */
class Measurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'dataset_id',
        'station_id',
        'parameter_id',
        'unit_id',
        'measured_at',
        'value',
        'original_value',
        'validation_status',
        'quality_flag',
        'quality_comment',
        'measurement_method',
        'import_batch_id',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'measured_at' => 'datetime',
            'value' => 'decimal:6',
            'original_value' => 'decimal:6',
            'metadata' => 'array',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function parameter(): BelongsTo
    {
        return $this->belongsTo(Parameter::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class);
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(MeasurementCorrection::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeValidated($query)
    {
        return $query->where('validation_status', 'validated');
    }

    public function scopeProposed($query)
    {
        return $query->where('validation_status', 'proposed');
    }

    public function scopeForStation($query, int $stationId)
    {
        return $query->where('station_id', $stationId);
    }

    public function scopeForParameter($query, int $parameterId)
    {
        return $query->where('parameter_id', $parameterId);
    }

    public function scopeForDataset($query, int $datasetId)
    {
        return $query->where('dataset_id', $datasetId);
    }

    public function scopeBetweenDates($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('measured_at', [$startDate, $endDate]);
    }

    public function scopeForPeriod($query, string $period, string $date)
    {
        return match ($period) {
            'daily' => $query->whereDate('measured_at', $date),
            'monthly' => $query->whereMonth('measured_at', date('m', strtotime($date)))
                              ->whereYear('measured_at', date('Y', strtotime($date))),
            'yearly' => $query->whereYear('measured_at', date('Y', strtotime($date))),
            default => $query,
        };
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isValidated(): bool
    {
        return $this->validation_status === 'validated';
    }

    public function isOutOfRange(): bool
    {
        $param = $this->parameter;
        if (!$param) return false;

        return !$param->isValueInRange($this->value);
    }

    public function hasBeenCorrected(): bool
    {
        return $this->original_value !== null && $this->original_value != $this->value;
    }

    public function correct(float $newValue, User $user, string $reason): void
    {
        $this->corrections()->create([
            'old_value' => $this->value,
            'new_value' => $newValue,
            'old_validation_status' => $this->validation_status,
            'new_validation_status' => $this->validation_status,
            'reason' => $reason,
            'corrected_by' => $user->id,
            'corrected_at' => now(),
        ]);

        if ($this->original_value === null) {
            $this->original_value = $this->value;
        }

        $this->value = $newValue;
        $this->save();
    }

    public function getDisplayValueAttribute(): string
    {
        $unit = $this->unit;
        return number_format($this->value, 2) . ($unit ? ' ' . $unit->symbol : '');
    }

    public function getQualityFlagLabel(): string
    {
        return match ($this->quality_flag) {
            'G' => 'Bon',
            'S' => 'Suspect',
            'B' => 'Mauvais',
            'M' => 'Manquant',
            default => 'Inconnu',
        };
    }
}
