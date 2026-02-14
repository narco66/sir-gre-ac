<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LayerCatalogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $legend = $this->legend_config ?? [];
        $style = $this->style_config ?? [];
        $metadata = $this->metadata ?? [];

        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'workspace' => $this->geoserver_workspace,
            'layer_name' => $this->geoserver_layer_name,
            'full_layer_name' => $this->full_layer_name,
            'visibility' => $metadata['visibility'] ?? true,
            'opacity' => $metadata['opacity'] ?? 1,
            'legend' => [
                'title' => $legend['title'] ?? $this->name,
                'url' => $legend['url'] ?? null,
            ],
            'style' => [
                'default' => $style['default_style'] ?? null,
            ],
            'attribution' => $metadata['attribution'] ?? null,
            'extent' => $metadata['extent'] ?? null,
            'services' => [
                'wms' => $this->wms_enabled ? $this->wms_url : null,
                'wfs' => $this->wfs_enabled ? $this->wfs_url : null,
                'wcs' => $this->wcs_enabled ? $this->wcs_url : null,
            ],
            'wfs_constraints' => [
                'default_count' => (int) config('geoserver.performance.wfs_default_page_size', 100),
                'max_count' => (int) config('geoserver.performance.wfs_max_page_size', 1000),
            ],
            'zoom' => [
                'min' => $this->min_zoom,
                'max' => $this->max_zoom,
            ],
            'dataset' => $this->whenLoaded('dataset', fn () => [
                'id' => $this->dataset?->id,
                'code' => $this->dataset?->code,
                'title' => $this->dataset?->title,
            ]),
        ];
    }
}
