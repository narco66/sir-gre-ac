<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * Modèle Utilisateur - SIR-GRE-AC
 *
 * @property int $id
 * @property string $uuid
 * @property int|null $institution_id
 * @property string $name
 * @property string $email
 * @property \Carbon\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $phone
 * @property string|null $position
 * @property string $account_type
 * @property string $locale
 * @property bool $is_active
 * @property \Carbon\Carbon|null $last_login_at
 * @property string|null $last_login_ip
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * @property-read Institution|null $institution
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens, HasRoles, Auditable;

    protected $fillable = [
        'institution_id',
        'name',
        'email',
        'password',
        'phone',
        'position',
        'account_type',
        'locale',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function importBatches(): HasMany
    {
        return $this->hasMany(ImportBatch::class, 'triggered_by_user_id');
    }

    public function workflowActions(): HasMany
    {
        return $this->hasMany(WorkflowAction::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    public function scopeHuman($query)
    {
        return $query->where('account_type', 'human');
    }

    public function scopeService($query)
    {
        return $query->where('account_type', 'service');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getDisplayNameAttribute(): string
    {
        return $this->name . ($this->institution ? ' (' . $this->institution->short_name . ')' : '');
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isServiceAccount(): bool
    {
        return $this->account_type === 'service';
    }

    public function belongsToCommission(): bool
    {
        return $this->institution?->type === 'commission';
    }

    public function recordLogin(string $ip): void
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);
    }
}
