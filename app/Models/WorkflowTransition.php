<?php

namespace App\Models;

use App\Enums\WorkflowAction;
use App\Enums\WorkflowState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowTransition extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'dataset_id',
        'user_id',
        'action',
        'from_state',
        'to_state',
        'comment',
        'transitioned_at',
    ];

    protected $casts = [
        'action' => WorkflowAction::class,
        'from_state' => WorkflowState::class,
        'to_state' => WorkflowState::class,
        'transitioned_at' => 'datetime',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
