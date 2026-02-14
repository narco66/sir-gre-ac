<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DatasetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status?->value ?? $this->status,
            'status_label' => method_exists($this->status, 'label') ? $this->status->label() : (string) ($this->status ?? ''),
            'classification' => $this->classification?->value ?? $this->classification,
            'classification_label' => method_exists($this->classification, 'label') ? $this->classification->label() : (string) ($this->classification ?? ''),
            'license' => $this->license,
            'source' => $this->institution?->name,
            'keywords' => $this->currentMetadata?->keywords ?? [],
            'temporal_coverage' => [
                'start' => $this->temporal_coverage_start?->toDateString(),
                'end' => $this->temporal_coverage_end?->toDateString(),
            ],
            'quality' => [
                'score' => $this->quality_score,
                'checked_at' => $this->quality_assessed_at?->toIso8601String(),
            ],
            'version' => $this->version ?? 1,
            'institution' => $this->whenLoaded('institution', fn() => [
                'id' => $this->institution->id,
                'name' => $this->institution->name,
                'short_name' => $this->institution->short_name,
            ]),
            'counts' => [
                'measurements' => $this->measurements_count ?? null,
                'stations' => $this->stations_count ?? null,
            ],
            'published_at' => $this->published_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
