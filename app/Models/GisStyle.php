<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function versions(): HasMany
    {
        return $this->hasMany(GisStyleVersion::class, 'gis_style_id');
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

    public function currentHash(): string
    {
        return hash('sha256', (string) $this->sld_content);
    }

    public function nextVersionNumber(): int
    {
        return ((int) $this->versions()->max('version')) + 1;
    }

    public function createVersion(?int $userId = null, array $metadata = []): GisStyleVersion
    {
        return $this->versions()->create([
            'version' => $this->nextVersionNumber(),
            'hash' => $this->currentHash(),
            'sld_content' => $this->sld_content,
            'metadata' => $metadata,
            'created_by' => $userId,
        ]);
    }
}
