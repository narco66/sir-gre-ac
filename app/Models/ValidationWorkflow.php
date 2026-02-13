<?php

namespace App\Models;

use App\Enums\WorkflowAction;
use App\Enums\WorkflowState;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Workflow de validation
 */
class ValidationWorkflow extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'dataset_id',
        'import_batch_id',
        'state',
        'notes',
        'metadata',
        'submitted_at',
        'reviewed_at',
        'validated_at',
        'published_at',
        'rejected_at',
        'retired_at',
        'submitted_by',
        'reviewed_by',
        'validated_by',
        'published_by',
    ];

    protected function casts(): array
    {
        return [
            'state' => WorkflowState::class,
            'metadata' => 'array',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'validated_at' => 'datetime',
            'published_at' => 'datetime',
            'rejected_at' => 'datetime',
            'retired_at' => 'datetime',
        ];
    }

    // ========================================================================
    // RELATIONS
    // ========================================================================

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(\App\Models\WorkflowAction::class, 'workflow_id');
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    public function scopeInState($query, WorkflowState $state)
    {
        return $query->where('state', $state);
    }

    public function scopePending($query)
    {
        return $query->whereIn('state', [
            WorkflowState::PROPOSED,
            WorkflowState::IN_REVIEW,
        ]);
    }

    public function scopePublished($query)
    {
        return $query->where('state', WorkflowState::PUBLISHED);
    }

    public function scopeForDataset($query, int $datasetId)
    {
        return $query->where('dataset_id', $datasetId);
    }

    // ========================================================================
    // HELPERS
    // ========================================================================

    public function canTransitionTo(WorkflowState $newState): bool
    {
        return $this->state->canTransitionTo($newState);
    }

    public function transition(WorkflowAction $action, User $user, ?string $comment = null): bool
    {
        $newState = $action->resultingState();

        if (!$this->canTransitionTo($newState)) {
            return false;
        }

        $fromState = $this->state;

        // Update state
        $this->state = $newState;

        // Update relevant timestamp and user
        match ($action) {
            WorkflowAction::SUBMIT => $this->fill(['submitted_at' => now(), 'submitted_by' => $user->id]),
            WorkflowAction::REVIEW => $this->fill(['reviewed_at' => now(), 'reviewed_by' => $user->id]),
            WorkflowAction::VALIDATE => $this->fill(['validated_at' => now(), 'validated_by' => $user->id]),
            WorkflowAction::PUBLISH => $this->fill(['published_at' => now(), 'published_by' => $user->id]),
            WorkflowAction::REJECT => $this->fill(['rejected_at' => now()]),
            WorkflowAction::RETIRE => $this->fill(['retired_at' => now()]),
            default => null,
        };

        $this->save();

        // Log the action
        $this->actions()->create([
            'user_id' => $user->id,
            'action' => $action->value,
            'from_state' => $fromState->value,
            'to_state' => $newState->value,
            'comment' => $comment,
            'ip_address' => request()->ip(),
            'performed_at' => now(),
        ]);

        // Update dataset status
        $this->dataset->update(['status' => $newState]);

        return true;
    }

    public function isPublished(): bool
    {
        return $this->state === WorkflowState::PUBLISHED;
    }

    public function isPending(): bool
    {
        return in_array($this->state, [WorkflowState::PROPOSED, WorkflowState::IN_REVIEW]);
    }

    public function getLastAction()
    {
        return $this->actions()->orderByDesc('performed_at')->first();
    }
}
