<?php

namespace App\Models;

use App\Enums\StationType;
use App\Traits\Auditable;
use App\Traits\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle Station de mesure
 */
class Station extends Model
{
    use HasFactory, SoftDeletes, Auditable, BelongsToInstitution;

    protected $fillable = [
        'code',
        'name',
        'name_local',
        'type',
        'country_id',
        'admin_unit_id',
        'basin_id',
        'sub_basin_id',
        'river_segment_id',
        'institution_id',
        'longitude',
        'latitude',
        'altitude',
        'srid',
        'start_date',
        'end_date',
        'status',
        'description',
        'metadata',
        // Legacy compatibility for older controllers/forms.
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => StationType::class,
            'longitude' => 'decimal:8',
            'latitude' => 'decimal:8',
            'altitude' => 'decimal:2',
            'srid' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'metadata' => 'array',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function adminUnit(): BelongsTo
    {
        return $this->belongsTo(AdminUnit::class);
    }

    public function basin(): BelongsTo
    {
        return $this->belongsTo(Basin::class);
    }

    public function subBasin(): BelongsTo
    {
        return $this->belongsTo(SubBasin::class);
    }

    public function riverSegment(): BelongsTo
    {
        return $this->belongsTo(RiverSegment::class);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function parameters()
    {
        return $this->belongsToMany(Parameter::class, 'measurements', 'station_id', 'parameter_id')
            ->distinct();
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOfType($query, StationType|string $type)
    {
        $value = $type instanceof StationType ? $type->value : $type;
        return $query->where('type', $value);
    }

    public function scopeForCountry($query, int $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    public function scopeForBasin($query, int $basinId)
    {
        return $query->where('basin_id', $basinId);
    }

    public function scopeWithCoordinates($query)
    {
        return $query->whereNotNull('longitude')->whereNotNull('latitude');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} ({$this->code})";
    }

    public function getCoordinatesAttribute(): ?array
    {
        if ($this->longitude === null || $this->latitude === null) {
            return null;
        }
        return [
            'longitude' => $this->longitude,
            'latitude' => $this->latitude,
            'altitude' => $this->altitude,
        ];
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    public function setIsActiveAttribute(mixed $value): void
    {
        $this->attributes['status'] = filter_var($value, FILTER_VALIDATE_BOOL) ? 'active' : 'inactive';
    }

    public function hasEndDate(): bool
    {
        return $this->end_date !== null;
    }

    public function getLatestMeasurements(int $limit = 10)
    {
        return $this->measurements()
            ->with('parameter', 'unit')
            ->orderByDesc('measured_at')
            ->limit($limit)
            ->get();
    }

    public function getMeasurementsForParameter(int $parameterId, ?string $startDate = null, ?string $endDate = null)
    {
        $query = $this->measurements()
            ->where('parameter_id', $parameterId)
            ->orderBy('measured_at');

        if ($startDate) {
            $query->where('measured_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('measured_at', '<=', $endDate);
        }

        return $query->get();
    }
}
