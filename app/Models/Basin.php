<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Modèle Bassin hydrographique
 */
class Basin extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'name_en',
        'description',
        'area_km2',
        'is_transboundary',
        'countries',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'area_km2' => 'decimal:2',
            'is_transboundary' => 'boolean',
            'countries' => 'array',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function subBasins(): HasMany
    {
        return $this->hasMany(SubBasin::class);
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

    public function getCountriesModelsAttribute(): Collection
    {
        $codes = $this->countries ?? [];
        if (empty($codes)) {
            return collect();
        }

        return Country::whereIn('code_iso2', $codes)
            ->orderBy('name')
            ->get();
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTransboundary($query)
    {
        return $query->where('is_transboundary', true);
    }

    public function scopeForCountry($query, string $countryCode)
    {
        return $query->whereJsonContains('countries', $countryCode);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getCountryListAttribute(): array
    {
        return $this->countries ?? [];
    }

    public function involvesCountry(string $countryCode): bool
    {
        return in_array($countryCode, $this->countries ?? []);
    }

    public function getCountryCount(): int
    {
        return count($this->countries ?? []);
    }
}
