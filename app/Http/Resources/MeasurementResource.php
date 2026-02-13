<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeasurementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'measured_at' => $this->measured_at->toIso8601String(),
            'value' => $this->value,
            'quality_flag' => $this->quality_flag,
            'validation_status' => $this->validation_status,
            'remarks' => $this->remarks,
            'station' => $this->whenLoaded('station', fn() => [
                'id' => $this->station->id,
                'code' => $this->station->code,
                'name' => $this->station->name,
            ]),
            'dataset' => $this->whenLoaded('dataset', fn() => [
                'id' => $this->dataset->id,
                'code' => $this->dataset->code,
                'title' => $this->dataset->title,
            ]),
            'parameter' => $this->whenLoaded('parameter', fn() => [
                'id' => $this->parameter->id,
                'code' => $this->parameter->code,
                'name' => $this->parameter->name,
            ]),
            'unit' => $this->whenLoaded('unit', fn() => [
                'id' => $this->unit->id,
                'symbol' => $this->unit->symbol,
                'name' => $this->unit->name,
            ]),
            'validated_at' => $this->validated_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
