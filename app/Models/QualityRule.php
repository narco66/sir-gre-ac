<?php

namespace App\Models;

use App\Enums\QualitySeverity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Règle de qualité
 */
class QualityRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'category',
        'severity',
        'target_entity',
        'rule_expression',
        'error_message',
        'execution_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'severity' => QualitySeverity::class,
            'rule_expression' => 'array',
            'execution_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function results(): HasMany
    {
        return $this->hasMany(QualityResult::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeForEntity($query, string $entity)
    {
        return $query->where('target_entity', $entity);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('execution_order');
    }

    public function scopeCritical($query)
    {
        return $query->where('severity', QualitySeverity::CRITICAL);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isCritical(): bool
    {
        return $this->severity === QualitySeverity::CRITICAL;
    }

    public function getWeight(): int
    {
        return $this->severity->weight();
    }

    public function getErrorMessageForValue($value): string
    {
        $message = $this->error_message ?? "Violation de la règle {$this->name}";
        return str_replace('{value}', $value, $message);
    }
}
