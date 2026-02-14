<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeoServerSource extends Model
{
    use HasFactory;

    protected $table = 'geoserver_sources';

    protected $fillable = [
        'country_code',
        'theme',
        'workspace',
        'layer_name',
        'service_type',
        'output_format',
        'geom_type',
        'srid',
        'strategy',
        'incremental_field',
        'page_size',
        'enabled',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'page_size' => 'integer',
            'priority' => 'integer',
            'srid' => 'integer',
        ];
    }

    public function runItems(): HasMany
    {
        return $this->hasMany(SyncRunItem::class);
    }

    public function cursors(): HasMany
    {
        return $this->hasMany(SyncCursor::class);
    }

    public function features(): HasMany
    {
        return $this->hasMany(GeoServerFeature::class);
    }

    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }

    public function qualifiedLayerName(): string
    {
        $workspace = $this->workspace ?: config('geoserver.workspace_default');

        return sprintf('%s:%s', $workspace, $this->layer_name);
    }
}
