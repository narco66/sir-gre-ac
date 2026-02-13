<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Staging d'import (données brutes)
 */
class ImportStaging extends Model
{
    use HasFactory;

    protected $table = 'import_staging';

    protected $fillable = [
        'import_batch_id',
        'row_number',
        'raw_data',
        'validated_data',
        'status',
        'validation_errors',
    ];

    protected function casts(): array
    {
        return [
            'row_number' => 'integer',
            'raw_data' => 'array',
            'validated_data' => 'array',
            'validation_errors' => 'array',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeValid($query)
    {
        return $query->where('status', 'valid');
    }

    public function scopeInvalid($query)
    {
        return $query->where('status', 'invalid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isValid(): bool
    {
        return $this->status === 'valid';
    }

    public function hasErrors(): bool
    {
        return !empty($this->validation_errors);
    }

    public function markAsValid(array $validatedData): void
    {
        $this->update([
            'validated_data' => $validatedData,
            'status' => 'valid',
            'validation_errors' => null,
        ]);
    }

    public function markAsInvalid(array $errors): void
    {
        $this->update([
            'status' => 'invalid',
            'validation_errors' => $errors,
        ]);
    }

    public function markAsProcessed(): void
    {
        $this->update(['status' => 'processed']);
    }
}
