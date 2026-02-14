<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MapLayer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'category',
        'geoserver_layer_name',
        'service_type',
        'style',
        'is_active',
        'min_zoom',
        'max_zoom',
        'country_scope',
        'country_filter_field',
        'opacity',
        'display_order',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'min_zoom' => 'integer',
            'max_zoom' => 'integer',
            'opacity' => 'float',
            'display_order' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'country_layers')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
