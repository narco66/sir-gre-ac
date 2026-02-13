<?php

namespace App\Enums;

use App\Enums\WorkflowAction;

/**
 * États du workflow de validation/publication des datasets
 */
enum WorkflowState: string
{
    case DRAFT = 'draft';
    case PROPOSED = 'proposed';
    case IN_REVIEW = 'in_review';
    case VALIDATED = 'validated';
    case PUBLISHED = 'published';
    case REJECTED = 'rejected';
    case RETIRED = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Brouillon',
            self::PROPOSED => 'Proposé',
            self::IN_REVIEW => 'En revue',
            self::VALIDATED => 'Validé',
            self::PUBLISHED => 'Publié',
            self::REJECTED => 'Rejeté',
            self::RETIRED => 'Retiré',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::PROPOSED => 'yellow',
            self::IN_REVIEW => 'blue',
            self::VALIDATED => 'indigo',
            self::PUBLISHED => 'green',
            self::REJECTED => 'red',
            self::RETIRED => 'gray',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::DRAFT => 'pencil',
            self::PROPOSED => 'clock',
            self::IN_REVIEW => 'eye',
            self::VALIDATED => 'check',
            self::PUBLISHED => 'globe',
            self::REJECTED => 'x-circle',
            self::RETIRED => 'archive',
        };
    }

    /**
     * Transitions autorisées depuis cet état
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::DRAFT => [self::PROPOSED],
            self::PROPOSED => [self::IN_REVIEW, self::REJECTED],
            self::IN_REVIEW => [self::VALIDATED, self::REJECTED],
            self::VALIDATED => [self::PUBLISHED, self::IN_REVIEW],
            self::PUBLISHED => [self::RETIRED],
            self::REJECTED => [self::DRAFT],
            self::RETIRED => [self::DRAFT],
        };
    }

    /**
     * Actions autorisées depuis cet état
     */
    public function allowedActions(): array
    {
        return match ($this) {
            self::DRAFT => [WorkflowAction::SUBMIT],
            self::PROPOSED => [WorkflowAction::REVIEW, WorkflowAction::REJECT],
            self::IN_REVIEW => [WorkflowAction::VALIDATE, WorkflowAction::REJECT],
            self::VALIDATED => [WorkflowAction::PUBLISH, WorkflowAction::REJECT],
            self::PUBLISHED => [WorkflowAction::RETIRE],
            self::REJECTED => [WorkflowAction::RESTORE],
            self::RETIRED => [WorkflowAction::RESTORE],
        };
    }

    public function canTransitionTo(self $newState): bool
    {
        return in_array($newState, $this->allowedTransitions(), true);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
