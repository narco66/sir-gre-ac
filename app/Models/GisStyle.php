<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Modèle Style SLD pour couches SIG
 */
class GisStyle extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'geometry_type',
        'sld_content',
        'preview_config',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'preview_config' => 'array',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function layers(): BelongsToMany
    {
        return $this->belongsToMany(GisLayer::class, 'gis_layer_style')
            ->withPivot('is_default')
            ->withTimestamps();
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForGeometryType($query, string $geometryType)
    {
        return $query->where('geometry_type', $geometryType);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isDefault(): bool
    {
        return $this->is_default;
    }

    public function getSldDocument(): ?\DOMDocument
    {
        if (!$this->sld_content) return null;

        $doc = new \DOMDocument();
        if ($doc->loadXML($this->sld_content)) {
            return $doc;
        }

        return null;
    }
}
