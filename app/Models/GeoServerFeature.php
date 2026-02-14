<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeoServerFeature extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'geoserver_features';

    protected $fillable = [
        'country_code',
        'geoserver_source_id',
        'layer_name',
        'external_id',
        'properties_json',
        'name',
        'code',
        'feature_updated_at',
        'geometry_json',
        'geometry_wkt',
    ];

    protected function casts(): array
    {
        return [
            'properties_json' => 'array',
            'geometry_json' => 'array',
            'feature_updated_at' => 'datetime',
        ];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(GeoServerSource::class, 'geoserver_source_id');
    }
}
