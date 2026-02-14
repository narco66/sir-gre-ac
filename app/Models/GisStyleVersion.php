<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GisStyleVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'gis_style_id',
        'version',
        'hash',
        'sld_content',
        'metadata',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function style(): BelongsTo
    {
        return $this->belongsTo(GisStyle::class, 'gis_style_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
