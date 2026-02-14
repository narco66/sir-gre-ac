<?php

namespace App\Services;

use App\Enums\WorkflowAction;
use App\Enums\WorkflowState;
use App\Models\Dataset;
use App\Models\User;
use App\Models\WorkflowTransition;
use App\Jobs\RunQualityCheck;
use App\Notifications\DatasetStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class WorkflowService
{
    public function __construct(
        private readonly GeoServerService $geoServerService
    ) {}

    public function canTransition(Dataset $dataset, WorkflowAction $action, User $user): bool
    {
        // Vérifier si la transition est permise pour l'état actuel
        $allowedActions = $dataset->status->allowedActions();

        if (!in_array($action, $allowedActions)) {
            return false;
        }

        // Vérifier les permissions utilisateur via la policy
        return match ($action) {
            WorkflowAction::SUBMIT => $user->can('submit', $dataset),
            WorkflowAction::REVIEW => $user->can('review', $dataset),
            WorkflowAction::VALIDATE => $user->can('validate', $dataset),
            WorkflowAction::REJECT => $user->can('validate', $dataset),
            WorkflowAction::PUBLISH => $user->can('publish', $dataset),
            WorkflowAction::RETIRE => $user->can('retire', $dataset),
            WorkflowAction::RESTORE => $user->can('update', $dataset),
        };
    }

    public function transition(Dataset $dataset, WorkflowAction $action, User $user, ?string $comment = null): bool
    {
        if (!$this->canTransition($dataset, $action, $user)) {
            throw new \Exception("Transition non autorisée: {$action->value}");
        }

        $fromState = $dataset->status;
        $toState = $this->getTargetState($fromState, $action);

        if (!$toState) {
            throw new \Exception("État cible invalide pour l'action {$action->value}");
        }

        DB::beginTransaction();

        try {
            // Enregistrer la transition
            WorkflowTransition::create([
                'dataset_id' => $dataset->id,
                'user_id' => $user->id,
                'action' => $action,
                'from_state' => $fromState,
                'to_state' => $toState,
                'comment' => $comment,
                'transitioned_at' => now(),
            ]);

            // Mettre à jour le dataset
            $updateData = ['status' => $toState];

            // Actions spécifiques selon le nouvel état
            if ($toState === WorkflowState::PUBLISHED) {
                $updateData['published_at'] = now();
                $dataset->increment('version');
            }

            if ($toState === WorkflowState::RETIRED) {
                $updateData['retired_at'] = now();
            }

            $dataset->update($updateData);

            // Actions post-transition
            $this->afterTransition($dataset, $action, $fromState, $toState, $comment);

            DB::commit();

            Log::info("Workflow transition completed", [
                'dataset_id' => $dataset->id,
                'action' => $action->value,
                'from' => $fromState->value,
                'to' => $toState->value,
                'user_id' => $user->id,
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Workflow transition failed: {$e->getMessage()}");
            throw $e;
        }
    }

    protected function getTargetState(WorkflowState $from, WorkflowAction $action): ?WorkflowState
    {
        return match ([$from, $action]) {
            [WorkflowState::DRAFT, WorkflowAction::SUBMIT] => WorkflowState::PROPOSED,
            [WorkflowState::PROPOSED, WorkflowAction::REVIEW] => WorkflowState::IN_REVIEW,
            [WorkflowState::PROPOSED, WorkflowAction::REJECT] => WorkflowState::REJECTED,
            [WorkflowState::IN_REVIEW, WorkflowAction::VALIDATE] => WorkflowState::VALIDATED,
            [WorkflowState::IN_REVIEW, WorkflowAction::REJECT] => WorkflowState::REJECTED,
            [WorkflowState::VALIDATED, WorkflowAction::PUBLISH] => WorkflowState::PUBLISHED,
            [WorkflowState::VALIDATED, WorkflowAction::REJECT] => WorkflowState::REJECTED,
            [WorkflowState::PUBLISHED, WorkflowAction::RETIRE] => WorkflowState::RETIRED,
            [WorkflowState::REJECTED, WorkflowAction::RESTORE] => WorkflowState::DRAFT,
            [WorkflowState::RETIRED, WorkflowAction::RESTORE] => WorkflowState::DRAFT,
            default => null,
        };
    }

    protected function afterTransition(Dataset $dataset, WorkflowAction $action, WorkflowState $fromState, WorkflowState $newState, ?string $comment = null): void
    {
        // Lancer un contrôle qualité avant publication
        if ($action === WorkflowAction::VALIDATE) {
            RunQualityCheck::dispatch($dataset);
        }

        if ($action === WorkflowAction::PUBLISH) {
            $report = $this->geoServerService->publishDatasetLayers($dataset);

            if ($report['failed'] > 0) {
                throw new \RuntimeException('Publication GeoServer incomplète pour ce dataset.');
            }

            $dataset->logCustomAudit('publish_geoserver', [
                'published_layers' => $report['published'],
                'failed_layers' => $report['failed'],
                'errors' => $report['errors'],
            ]);
        }

        // Notifier les parties prenantes
        $this->sendNotifications($dataset, $action, $fromState, $newState, $comment);
    }

    protected function sendNotifications(Dataset $dataset, WorkflowAction $action, WorkflowState $fromState, WorkflowState $newState, ?string $comment = null): void
    {
        $dataset->load('institution');

        // Déterminer les destinataires selon l'action
        $recipients = collect();

        switch ($action) {
            case WorkflowAction::SUBMIT:
                // Notifier les validateurs et admins fonctionnels
                $recipients = User::role(['validator', 'admin_functional', 'admin_technical'])
                    ->where(function ($q) use ($dataset) {
                        $q->where('institution_id', $dataset->institution_id)
                          ->orWhereHas('roles', fn($r) => $r->where('name', 'admin_technical'));
                    })
                    ->get();
                break;

            case WorkflowAction::VALIDATE:
            case WorkflowAction::PUBLISH:
                // Notifier les experts de l'institution (créateurs potentiels)
                $recipients = User::where('institution_id', $dataset->institution_id)
                    ->role(['expert', 'admin_functional'])
                    ->get();
                break;

            case WorkflowAction::REJECT:
                // Notifier les experts de l'institution
                $recipients = User::where('institution_id', $dataset->institution_id)
                    ->role(['expert', 'admin_functional'])
                    ->get();
                break;

            case WorkflowAction::RETIRE:
                // Notifier les admins fonctionnels
                $recipients = User::role(['admin_functional', 'admin_technical'])->get();
                break;
        }

        if ($recipients->isNotEmpty()) {
            try {
                Notification::send(
                    $recipients,
                    new DatasetStatusChanged($dataset, $action, $fromState, $newState, $comment)
                );
            } catch (\Exception $e) {
                Log::warning("Failed to send workflow notifications: {$e->getMessage()}");
            }
        }
    }

    public function getHistory(Dataset $dataset): \Illuminate\Database\Eloquent\Collection
    {
        return WorkflowTransition::where('dataset_id', $dataset->id)
            ->with('user')
            ->orderBy('transitioned_at', 'desc')
            ->get();
    }

    public function getAvailableActions(Dataset $dataset, User $user): array
    {
        $actions = [];

        foreach ($dataset->status->allowedActions() as $action) {
            if ($this->canTransition($dataset, $action, $user)) {
                $actions[] = [
                    'action' => $action->value,
                    'label' => $action->label(),
                    'requires_comment' => in_array($action, [WorkflowAction::REJECT]),
                ];
            }
        }

        return $actions;
    }

    public function submit(Dataset $dataset, User $user, ?string $comment = null): bool
    {
        return $this->transition($dataset, WorkflowAction::SUBMIT, $user, $comment);
    }

    public function review(Dataset $dataset, User $user, ?string $comment = null): bool
    {
        return $this->transition($dataset, WorkflowAction::REVIEW, $user, $comment);
    }

    public function validate(Dataset $dataset, User $user, ?string $comment = null): bool
    {
        return $this->transition($dataset, WorkflowAction::VALIDATE, $user, $comment);
    }

    public function reject(Dataset $dataset, User $user, string $comment): bool
    {
        if (empty($comment)) {
            throw new \InvalidArgumentException("Un commentaire est requis pour le rejet");
        }

        return $this->transition($dataset, WorkflowAction::REJECT, $user, $comment);
    }

    public function publish(Dataset $dataset, User $user, ?string $comment = null): bool
    {
        // Vérifier le score de qualité minimum
        $minQualityScore = config('sirgre.quality.min_publish_score', 50);

        if ($dataset->quality_score !== null && $dataset->quality_score < $minQualityScore) {
            throw new \Exception("Score de qualité insuffisant ({$dataset->quality_score}% < {$minQualityScore}%)");
        }

        return $this->transition($dataset, WorkflowAction::PUBLISH, $user, $comment);
    }

    public function retire(Dataset $dataset, User $user, ?string $comment = null): bool
    {
        return $this->transition($dataset, WorkflowAction::RETIRE, $user, $comment);
    }

    public function restore(Dataset $dataset, User $user, ?string $comment = null): bool
    {
        return $this->transition($dataset, WorkflowAction::RESTORE, $user, $comment);
    }
}
