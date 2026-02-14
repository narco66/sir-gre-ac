<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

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
        'slug',
        'name_en',
        'capital',
        'summary',
        'bbox',
        'geoserver_workspace',
        'geoserver_layer_prefix',
        'is_ceeac_member',
        'is_active',
        // Legacy aliases kept for compatibility with existing resources/tests.
        'iso_code',
        'iso_code_3',
    ];

    protected function casts(): array
    {
        return [
            'is_ceeac_member' => 'boolean',
            'is_active' => 'boolean',
            'bbox' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Country $country): void {
            if (empty($country->slug) && !empty($country->name)) {
                $country->slug = Str::slug($country->name);
            }
        });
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

    public function mapLayers(): BelongsToMany
    {
        return $this->belongsToMany(MapLayer::class, 'country_layers')
            ->withTimestamps();
    }

    public function sigImports(): HasMany
    {
        return $this->hasMany(SigImport::class);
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

    public function getIsoCodeAttribute(): ?string
    {
        return $this->attributes['code_iso2'] ?? null;
    }

    public function setIsoCodeAttribute(?string $value): void
    {
        $this->attributes['code_iso2'] = $value;
    }

    public function getIsoCode3Attribute(): ?string
    {
        return $this->attributes['code_iso3'] ?? null;
    }

    public function setIsoCode3Attribute(?string $value): void
    {
        $this->attributes['code_iso3'] = $value;
    }

    public function getFlagEmojiAttribute(): string
    {
        $iso2 = strtoupper((string) $this->code_iso2);
        if (strlen($iso2) !== 2) {
            return '';
        }

        $offset = 127397;
        $first = '&#' . (ord($iso2[0]) + $offset) . ';';
        $second = '&#' . (ord($iso2[1]) + $offset) . ';';

        return html_entity_decode($first . $second, ENT_NOQUOTES, 'UTF-8');
    }
}
