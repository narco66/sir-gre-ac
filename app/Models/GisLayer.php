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
        // Legacy compatibility (old admin/API payloads).
        'layer_name',
        'layer_type',
        'style_name',
        'is_active',
        'is_queryable',
        'geoserver_published',
        'geoserver_synced_at',
        'table_name',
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

    public function getLayerNameAttribute(): string
    {
        return $this->geoserver_layer_name ?? $this->code;
    }

    public function setLayerNameAttribute(mixed $value): void
    {
        $layerName = is_string($value) ? trim($value) : (string) $value;
        $this->attributes['geoserver_layer_name'] = $layerName;
    }

    public function getLayerTypeAttribute(): string
    {
        return $this->metadata['layer_type'] ?? ($this->wfs_enabled ? 'vector' : 'wms');
    }

    public function setLayerTypeAttribute(mixed $value): void
    {
        $layerType = is_string($value) ? trim($value) : (string) $value;
        $metadata = $this->metadata ?? [];
        $metadata['layer_type'] = $layerType;
        $this->attributes['metadata'] = json_encode($metadata, JSON_UNESCAPED_UNICODE);
    }

    public function getStyleNameAttribute(): ?string
    {
        return $this->style_config['default_style'] ?? null;
    }

    public function setStyleNameAttribute(mixed $value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $styleConfig = $this->style_config ?? [];
        $styleConfig['default_style'] = $value;
        $this->attributes['style_config'] = json_encode($styleConfig, JSON_UNESCAPED_UNICODE);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    public function setIsActiveAttribute(mixed $value): void
    {
        $this->attributes['status'] = filter_var($value, FILTER_VALIDATE_BOOL) ? 'active' : 'inactive';
    }

    public function getGeoserverPublishedAttribute(): bool
    {
        return $this->last_synced_at !== null;
    }

    public function setGeoserverPublishedAttribute(mixed $value): void
    {
        if (filter_var($value, FILTER_VALIDATE_BOOL) && $this->last_synced_at === null) {
            $this->attributes['last_synced_at'] = now();
        }
    }

    public function getGeoserverSyncedAtAttribute(): mixed
    {
        return $this->last_synced_at;
    }

    public function setGeoserverSyncedAtAttribute(mixed $value): void
    {
        $this->attributes['last_synced_at'] = $value;
    }

    public function getTableNameAttribute(): string
    {
        return $this->source_table;
    }

    public function setTableNameAttribute(mixed $value): void
    {
        $this->attributes['source_table'] = is_string($value) ? trim($value) : (string) $value;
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
