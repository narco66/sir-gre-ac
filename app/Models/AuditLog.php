<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Modèle Journal d'audit (immuable)
 */
class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_email',
        'institution_id',
        'action',
        'action_category',
        'auditable_type',
        'auditable_id',
        'before',
        'after',
        'metadata',
        'request_id',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'checksum',
        'performed_at',
    ];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'metadata' => 'array',
            'performed_at' => 'datetime',
        ];
    }

    /**
     * Disable updates and deletes (immutable)
     */
    public static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            return false; // Prevent updates
        });

        static::deleting(function ($model) {
            return false; // Prevent deletes
        });

        static::creating(function ($model) {
            // Auto-compute checksum for integrity
            $model->checksum = $model->computeChecksum();
        });
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeForCategory($query, string $category)
    {
        return $query->where('action_category', $category);
    }

    public function scopeForModel($query, string $modelClass, ?int $modelId = null)
    {
        $query->where('auditable_type', $modelClass);

        if ($modelId !== null) {
            $query->where('auditable_id', $modelId);
        }

        return $query;
    }

    public function scopeForRequest($query, string $requestId)
    {
        return $query->where('request_id', $requestId);
    }

    public function scopeBetweenDates($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('performed_at', [$startDate, $endDate]);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('performed_at', '>=', now()->subDays($days));
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function computeChecksum(): string
    {
        $content = json_encode([
            'user_id' => $this->user_id,
            'action' => $this->action,
            'auditable_type' => $this->auditable_type,
            'auditable_id' => $this->auditable_id,
            'before' => $this->before,
            'after' => $this->after,
            'performed_at' => $this->performed_at?->toIso8601String(),
        ]);

        return hash('sha256', $content);
    }

    public function verifyChecksum(): bool
    {
        return $this->checksum === $this->computeChecksum();
    }

    public function getActorDisplayAttribute(): string
    {
        return $this->user?->name ?? $this->user_email ?? 'Système';
    }

    public function getActionDisplayAttribute(): string
    {
        return match ($this->action) {
            'create' => 'Création',
            'update' => 'Modification',
            'delete' => 'Suppression',
            'login' => 'Connexion',
            'logout' => 'Déconnexion',
            'import' => 'Import',
            'export' => 'Export',
            'validate' => 'Validation',
            'publish' => 'Publication',
            default => ucfirst($this->action),
        };
    }

    public function getChangesAttribute(): array
    {
        if (!$this->before || !$this->after) {
            return [];
        }

        $changes = [];
        foreach ($this->after as $key => $newValue) {
            $oldValue = $this->before[$key] ?? null;
            if ($oldValue !== $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return $changes;
    }

    /**
     * Create a custom audit log entry
     */
    public static function log(
        string $action,
        ?Model $model = null,
        ?array $metadata = null,
        ?string $category = null
    ): self {
        return self::create([
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'institution_id' => auth()->user()?->institution_id,
            'action' => $action,
            'action_category' => $category ?? 'general',
            'auditable_type' => $model ? get_class($model) : null,
            'auditable_id' => $model?->getKey(),
            'metadata' => $metadata,
            'request_id' => request()->header('X-Request-ID'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'performed_at' => now(),
        ]);
    }
}
