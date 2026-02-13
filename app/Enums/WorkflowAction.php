<?php

namespace App\Enums;

/**
 * Actions possibles dans le workflow de validation
 */
enum WorkflowAction: string
{
    case SUBMIT = 'submit';
    case REVIEW = 'review';
    case VALIDATE = 'validate';
    case REJECT = 'reject';
    case PUBLISH = 'publish';
    case RETIRE = 'retire';
    case RESTORE = 'restore';

    public function label(): string
    {
        return match ($this) {
            self::SUBMIT => 'Soumettre',
            self::REVIEW => 'Mettre en revue',
            self::VALIDATE => 'Valider',
            self::REJECT => 'Rejeter',
            self::PUBLISH => 'Publier',
            self::RETIRE => 'Retirer',
            self::RESTORE => 'Restaurer',
        };
    }

    public function resultingState(): WorkflowState
    {
        return match ($this) {
            self::SUBMIT => WorkflowState::PROPOSED,
            self::REVIEW => WorkflowState::IN_REVIEW,
            self::VALIDATE => WorkflowState::VALIDATED,
            self::REJECT => WorkflowState::REJECTED,
            self::PUBLISH => WorkflowState::PUBLISHED,
            self::RETIRE => WorkflowState::RETIRED,
            self::RESTORE => WorkflowState::DRAFT,
        };
    }

    /**
     * Rôles autorisés à effectuer cette action
     */
    public function requiredRoles(): array
    {
        return match ($this) {
            self::SUBMIT => ['expert', 'admin_functional', 'admin_technical'],
            self::REVIEW => ['validator', 'admin_functional', 'admin_technical'],
            self::VALIDATE => ['validator', 'admin_functional', 'admin_technical'],
            self::REJECT => ['validator', 'admin_functional', 'admin_technical'],
            self::PUBLISH => ['admin_functional', 'admin_technical'],
            self::RETIRE => ['admin_functional', 'admin_technical'],
            self::RESTORE => ['admin_functional', 'admin_technical'],
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
