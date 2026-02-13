<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Correction de mesure
 */
class MeasurementCorrection extends Model
{
    use HasFactory;

    protected $fillable = [
        'measurement_id',
        'old_value',
        'new_value',
        'old_validation_status',
        'new_validation_status',
        'reason',
        'corrected_by',
        'corrected_at',
    ];

    protected function casts(): array
    {
        return [
            'old_value' => 'decimal:6',
            'new_value' => 'decimal:6',
            'corrected_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function measurement(): BelongsTo
    {
        return $this->belongsTo(Measurement::class);
    }

    public function corrector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corrected_by');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDifferenceAttribute(): float
    {
        return $this->new_value - $this->old_value;
    }

    public function getDifferencePercentAttribute(): float
    {
        if ($this->old_value == 0) return 0;
        return round((($this->new_value - $this->old_value) / $this->old_value) * 100, 2);
    }
}
