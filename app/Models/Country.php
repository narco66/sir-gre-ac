<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Pays
 *
 * @property int $id
 * @property string $code_iso2
 * @property string $code_iso3
 * @property string|null $code_numeric
 * @property string $name
 * @property string|null $name_en
 * @property string|null $capital
 * @property bool $is_ceeac_member
 * @property bool $is_active
 */
class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_iso2',
        'code_iso3',
        'code_numeric',
        'name',
        'name_en',
        'capital',
        'is_ceeac_member',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_ceeac_member' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function adminUnits(): HasMany
    {
        return $this->hasMany(AdminUnit::class);
    }

    public function stations(): HasMany
    {
        return $this->hasMany(Station::class);
    }

    public function infrastructures(): HasMany
    {
        return $this->hasMany(Infrastructure::class);
    }

    public function basins(): HasMany
    {
        return $this->hasMany(Basin::class);
    }

    public function institutions(): HasMany
    {
        return $this->hasMany(Institution::class, 'country_code', 'code_iso2');
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCeeacMembers($query)
    {
        return $query->where('is_ceeac_member', true);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    public function isCeeacMember(): bool
    {
        return $this->is_ceeac_member;
    }
}
