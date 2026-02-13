<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

/**
 * Modèle Source de données
 */
class DataSource extends Model
{
    use HasFactory, SoftDeletes, Auditable, BelongsToInstitution;

    protected $fillable = [
        'institution_id',
        'name',
        'type',
        'endpoint',
        'auth_type',
        'auth_config_encrypted',
        'config',
        'description',
        'status',
        'last_sync_at',
    ];

    protected $hidden = [
        'auth_config_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
            'last_sync_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function importBatches(): HasMany
    {
        return $this->hasMany(ImportBatch::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // ========================================================================
    // ACCESSORS / MUTATORS
    // ========================================================================

    public function getAuthConfigAttribute(): ?array
    {
        if ($this->auth_config_encrypted) {
            try {
                return json_decode(Crypt::decryptString($this->auth_config_encrypted), true);
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    public function setAuthConfigAttribute(?array $value): void
    {
        if ($value) {
            $this->attributes['auth_config_encrypted'] = Crypt::encryptString(json_encode($value));
        } else {
            $this->attributes['auth_config_encrypted'] = null;
        }
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function requiresAuth(): bool
    {
        return $this->auth_type !== null && $this->auth_type !== 'none';
    }

    public function getLastImportBatch()
    {
        return $this->importBatches()->orderByDesc('created_at')->first();
    }
}
