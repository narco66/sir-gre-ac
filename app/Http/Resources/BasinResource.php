<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BasinResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'area_km2' => $this->area_km2,
            'countries' => $this->whenLoaded('countries', fn() =>
                $this->countries->map(fn($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'iso_code' => $c->iso_code,
                ])
            ),
            'stations_count' => $this->stations_count ?? null,
        ];
    }
}
