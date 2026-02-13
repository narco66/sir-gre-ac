<?php

namespace App\Models;

use App\Enums\DataClassification;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle Couche SIG
 */
class GisLayer extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'dataset_id',
        'code',
        'name',
        'name_en',
        'description',
        'geometry_type',
        'source_table',
        'geometry_column',
        'srid',
        'source_filter',
        'geoserver_workspace',
        'geoserver_store',
        'geoserver_layer_name',
        'style_config',
        'wms_url',
        'wfs_url',
        'wcs_url',
        'wms_enabled',
        'wfs_enabled',
        'wcs_enabled',
        'min_zoom',
        'max_zoom',
        'display_order',
        'legend_config',
        'category',
        'attribute_config',
        'classification',
        'status',
        'metadata',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'classification' => DataClassification::class,
            'srid' => 'integer',
            'style_config' => 'array',
            'legend_config' => 'array',
            'attribute_config' => 'array',
            'metadata' => 'array',
            'wms_enabled' => 'boolean',
            'wfs_enabled' => 'boolean',
            'wcs_enabled' => 'boolean',
            'min_zoom' => 'integer',
            'max_zoom' => 'integer',
            'display_order' => 'integer',
            'last_synced_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function styles(): BelongsToMany
    {
        return $this->belongsToMany(GisStyle::class, 'gis_layer_style')
            ->withPivot('is_default')
            ->withTimestamps();
    }

    public function defaultStyle()
    {
        return $this->styles()->wherePivot('is_default', true)->first();
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopePublic($query)
    {
        return $query->where('classification', DataClassification::PUBLIC);
    }

    public function scopeWithWms($query)
    {
        return $query->where('wms_enabled', true);
    }

    public function scopeWithWfs($query)
    {
        return $query->where('wfs_enabled', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order');
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getWmsUrlAttribute(): ?string
    {
        if (!$this->wms_enabled) return null;

        $baseUrl = config('geoserver.url');
        $workspace = $this->geoserver_workspace ?? config('geoserver.workspace');

        return "{$baseUrl}/{$workspace}/wms";
    }

    public function getWfsUrlAttribute(): ?string
    {
        if (!$this->wfs_enabled) return null;

        $baseUrl = config('geoserver.url');
        $workspace = $this->geoserver_workspace ?? config('geoserver.workspace');

        return "{$baseUrl}/{$workspace}/wfs";
    }

    public function getFullLayerNameAttribute(): string
    {
        $workspace = $this->geoserver_workspace ?? config('geoserver.workspace');
        $layerName = $this->geoserver_layer_name ?? $this->code;

        return "{$workspace}:{$layerName}";
    }

    public function needsSync(): bool
    {
        if (!$this->last_synced_at) return true;

        return $this->updated_at > $this->last_synced_at;
    }

    public function markAsSynced(): void
    {
        $this->update(['last_synced_at' => now()]);
    }
}
