<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GisLayerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'layer_name' => $this->layer_name,
            'layer_type' => $this->layer_type,
            'description' => $this->description,
            'classification' => $this->classification?->value ?? $this->classification,
            'geometry_type' => $this->geometry_type,
            'srid' => $this->srid,
            'is_active' => $this->is_active,
            'is_queryable' => $this->is_queryable,
            'zoom_range' => [
                'min' => $this->min_zoom,
                'max' => $this->max_zoom,
            ],
            'style_name' => $this->style_name,
            'dataset' => $this->whenLoaded('dataset', fn() => [
                'id' => $this->dataset->id,
                'code' => $this->dataset->code,
                'title' => $this->dataset->title,
            ]),
            'geoserver' => [
                'published' => $this->geoserver_published,
                'synced_at' => $this->geoserver_synced_at?->toIso8601String(),
            ],
        ];
    }
}
