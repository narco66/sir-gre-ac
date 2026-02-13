<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QualityIssueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'severity' => $this->severity->value,
            'message' => $this->message,
            'entity_type' => $this->entity_type,
            'entity_id' => $this->entity_id,
            'details' => $this->details,
            'is_resolved' => $this->is_resolved,
            'resolved_at' => $this->resolved_at?->toIso8601String(),
            'rule' => $this->whenLoaded('rule', fn() => [
                'id' => $this->rule->id,
                'code' => $this->rule->code,
                'name' => $this->rule->name,
                'category' => $this->rule->category,
            ]),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
