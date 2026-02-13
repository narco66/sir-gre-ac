<?php

namespace App\Models;

use App\Enums\WorkflowAction as WorkflowActionEnum;
use App\Enums\WorkflowState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Action de workflow (journal des transitions)
 */
class WorkflowAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'workflow_id',
        'user_id',
        'action',
        'from_state',
        'to_state',
        'comment',
        'metadata',
        'ip_address',
        'performed_at',
    ];

    protected function casts(): array
    {
        return [
            'action' => WorkflowActionEnum::class,
            'from_state' => WorkflowState::class,
            'to_state' => WorkflowState::class,
            'metadata' => 'array',
            'performed_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(ValidationWorkflow::class, 'workflow_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeForWorkflow($query, int $workflowId)
    {
        return $query->where('workflow_id', $workflowId);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeOfAction($query, WorkflowActionEnum $action)
    {
        return $query->where('action', $action);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('performed_at', '>=', now()->subDays($days));
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function getActionLabel(): string
    {
        return $this->action->label();
    }

    public function getFromStateLabel(): string
    {
        return $this->from_state->label();
    }

    public function getToStateLabel(): string
    {
        return $this->to_state->label();
    }

    public function getDisplayAttribute(): string
    {
        $user = $this->user?->name ?? 'Système';
        $action = $this->getActionLabel();
        $time = $this->performed_at->format('d/m/Y H:i');

        return "{$user} a effectué l'action \"{$action}\" le {$time}";
    }
}
