<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QualityIssueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $severityRaw = $this->severity ?? data_get($this->details, 'severity', 'warning');
        $severity = is_object($severityRaw) && isset($severityRaw->value)
            ? $severityRaw->value
            : (string) $severityRaw;

        $message = $this->message ?? data_get($this->details, 'message');

        return [
            'id' => $this->id,
            'severity' => $severity,
            'message' => $message,
            'entity_type' => $this->entity_type ?? $this->target_type,
            'entity_id' => $this->entity_id ?? $this->target_id,
            'details' => $this->details,
            'is_resolved' => $this->is_resolved ?? false,
            'resolved_at' => $this->resolved_at?->toIso8601String(),
            'rule' => $this->whenLoaded('rule', fn() => [
                'id' => $this->rule->id,
                'code' => $this->rule->code,
                'name' => $this->rule->name,
                'category' => $this->rule->category,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
