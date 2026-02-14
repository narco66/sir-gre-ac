<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SigImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'source_name',
        'data_type',
        'collected_at',
        'file_path',
        'status',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'collected_at' => 'date',
            'metadata' => 'array',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
