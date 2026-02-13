<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle Infrastructure hydraulique
 */
class Infrastructure extends Model
{
    use HasFactory, SoftDeletes, Auditable, BelongsToInstitution;

    protected $fillable = [
        'code',
        'name',
        'type',
        'country_id',
        'admin_unit_id',
        'basin_id',
        'sub_basin_id',
        'institution_id',
        'longitude',
        'latitude',
        'altitude',
        'geometry_type',
        'capacity',
        'capacity_unit',
        'year_built',
        'year_commissioned',
        'status',
        'owner',
        'operator',
        'description',
        'technical_specs',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'longitude' => 'decimal:8',
            'latitude' => 'decimal:8',
            'altitude' => 'decimal:2',
            'capacity' => 'decimal:2',
            'year_built' => 'integer',
            'year_commissioned' => 'integer',
            'technical_specs' => 'array',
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

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeOperational($query)
    {
        return $query->where('status', 'operational');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForCountry($query, int $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    public function scopeForBasin($query, int $basinId)
    {
        return $query->where('basin_id', $basinId);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} ({$this->code})";
    }

    public function isOperational(): bool
    {
        return $this->status === 'operational';
    }

    public function getCapacityDisplayAttribute(): ?string
    {
        if ($this->capacity === null) {
            return null;
        }
        return number_format($this->capacity, 2) . ' ' . ($this->capacity_unit ?? '');
    }
}
