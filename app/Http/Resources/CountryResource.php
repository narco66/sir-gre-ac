<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'iso_code' => $this->iso_code,
            'iso_code_3' => $this->iso_code_3,
            'is_ceeac_member' => $this->is_ceeac_member,
            'counts' => [
                'stations' => $this->stations_count ?? null,
                'basins' => $this->basins_count ?? null,
                'institutions' => $this->institutions_count ?? null,
            ],
        ];
    }
}
