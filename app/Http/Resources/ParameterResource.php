<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParameterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'unit' => $this->whenLoaded('unit', fn() => [
                'id' => $this->unit->id,
                'symbol' => $this->unit->symbol,
                'name' => $this->unit->name,
            ]),
            'constraints' => [
                'min_value' => $this->min_value,
                'max_value' => $this->max_value,
            ],
        ];
    }
}
