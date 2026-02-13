<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'altitude' => $this->altitude,
                'srid' => $this->srid,
            ],
            'waterbody' => $this->waterbody,
            'operator' => $this->operator,
            'is_active' => $this->is_active,
            'installation_date' => $this->installation_date?->toDateString(),
            'country' => $this->whenLoaded('country', fn() => [
                'id' => $this->country->id,
                'name' => $this->country->name,
                'iso_code' => $this->country->iso_code,
            ]),
            'basin' => $this->whenLoaded('basin', fn() => [
                'id' => $this->basin->id,
                'name' => $this->basin->name,
            ]),
            'institution' => $this->whenLoaded('institution', fn() => [
                'id' => $this->institution->id,
                'name' => $this->institution->name,
            ]),
            'dataset' => $this->whenLoaded('dataset', fn() => [
                'id' => $this->dataset->id,
                'code' => $this->dataset->code,
                'title' => $this->dataset->title,
            ]),
            'measurements_count' => $this->measurements_count ?? null,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
