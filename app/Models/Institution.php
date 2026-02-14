<?php

namespace App\Models;

use App\Enums\InstitutionType;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Modèle Institution
 *
 * @property int $id
 * @property string $uuid
 * @property string $code
 * @property string $name
 * @property string|null $short_name
 * @property string $type
 * @property string|null $country_code
 * @property string|null $description
 * @property string|null $address
 * @property string|null $city
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $website
 * @property string|null $logo_path
 * @property bool $is_active
 */
class Institution extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'code',
        'name',
        'short_name',
        'type',
        'country_code',
        'description',
        'address',
        'city',
        'email',
        'phone',
        'website',
        'logo_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => InstitutionType::class,
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    public function stations(): HasMany
    {
        return $this->hasMany(Station::class);
    }

    public function infrastructures(): HasMany
    {
        return $this->hasMany(Infrastructure::class);
    }

    public function dataSources(): HasMany
    {
        return $this->hasMany(DataSource::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_code', 'code_iso2');
    }

    /**
     * Partenaires explicitement autorisés pour cette institution.
     */
    public function partnerInstitutions(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'institution_partners',
            'institution_id',
            'partner_institution_id'
        )
            ->withPivot('is_active')
            ->withTimestamps()
            ->wherePivot('is_active', true);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, InstitutionType|string $type)
    {
        $value = $type instanceof InstitutionType ? $type->value : $type;

        return $query->where('type', $value);
    }

    public function scopeForCountry($query, string $countryCode)
    {
        return $query->where('country_code', $countryCode);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayNameAttribute(): string
    {
        return $this->short_name ?? $this->name;
    }

    public function isCommission(): bool
    {
        return $this->type === InstitutionType::COMMISSION;
    }

    public function isBasinOrganization(): bool
    {
        return $this->type === InstitutionType::BASIN_ORG;
    }

    public static function hasActivePartnership(?int $institutionId, ?int $partnerInstitutionId): bool
    {
        if (!$institutionId || !$partnerInstitutionId) {
            return false;
        }

        if ($institutionId === $partnerInstitutionId) {
            return true;
        }

        if (!Schema::hasTable('institution_partners')) {
            return false;
        }

        return DB::table('institution_partners')
            ->where('is_active', true)
            ->where(function ($query) use ($institutionId, $partnerInstitutionId) {
                $query
                    ->where(function ($forward) use ($institutionId, $partnerInstitutionId) {
                        $forward
                            ->where('institution_id', $institutionId)
                            ->where('partner_institution_id', $partnerInstitutionId);
                    })
                    ->orWhere(function ($reverse) use ($institutionId, $partnerInstitutionId) {
                        $reverse
                            ->where('institution_id', $partnerInstitutionId)
                            ->where('partner_institution_id', $institutionId);
                    });
            })
            ->exists();
    }
}
