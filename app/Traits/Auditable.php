<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Trait pour ajouter l'audit automatique aux modèles
 */
trait Auditable
{
    /**
     * Boot the trait
     */
    public static function bootAuditable(): void
    {
        if (!config('sirgre.audit.enabled', true)) {
            return;
        }

        static::created(function (Model $model) {
            static::logAudit($model, 'create');
        });

        static::updated(function (Model $model) {
            static::logAudit($model, 'update');
        });

        static::deleted(function (Model $model) {
            static::logAudit($model, 'delete');
        });
    }

    /**
     * Log an audit entry
     */
    protected static function logAudit(Model $model, string $action): void
    {
        $before = null;
        $after = null;

        if ($action === 'update') {
            $before = static::normalizeAuditData($model->getOriginal());
            $after = static::normalizeAuditData($model->getAttributes());

            // Remove unchanged attributes
            $beforeCompare = static::prepareForComparison($before);
            $afterCompare = static::prepareForComparison($after);
            $afterDiff = array_diff_assoc($afterCompare, $beforeCompare);
            $after = array_intersect_key($after, $afterDiff);
            $before = array_intersect_key($before, $afterDiff);
        } elseif ($action === 'create') {
            $after = static::normalizeAuditData($model->getAttributes());
        } elseif ($action === 'delete') {
            $before = static::normalizeAuditData($model->getOriginal());
        }

        // Remove sensitive fields
        $sensitiveFields = ['password', 'remember_token', 'api_token'];
        $before = $before ? array_diff_key($before, array_flip($sensitiveFields)) : null;
        $after = $after ? array_diff_key($after, array_flip($sensitiveFields)) : null;

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'before' => $before,
            'after' => $after,
            'request_id' => Request::header('X-Request-ID'),
        ]);
    }

    protected static function prepareForComparison(?array $data): array
    {
        if (!$data) {
            return [];
        }

        $normalized = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $normalized[$key] = json_encode($value, JSON_UNESCAPED_UNICODE);
            } else {
                $normalized[$key] = $value;
            }
        }

        return $normalized;
    }

    protected static function normalizeAuditData(?array $data): ?array
    {
        if (!$data) {
            return $data;
        }

        $normalized = [];
        foreach ($data as $key => $value) {
            $normalized[$key] = static::normalizeAuditValue($value);
        }

        return $normalized;
    }

    protected static function normalizeAuditValue(mixed $value): mixed
    {
        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('c');
        }

        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $out[$k] = static::normalizeAuditValue($v);
            }
            return $out;
        }

        return $value;
    }

    /**
     * Get all audit logs for this model
     */
    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }

    /**
     * Log a custom audit action
     */
    public function logCustomAudit(string $action, ?array $metadata = null): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => get_class($this),
            'auditable_id' => $this->getKey(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'after' => $metadata,
            'request_id' => Request::header('X-Request-ID'),
        ]);
    }
}
