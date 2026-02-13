<?php

namespace App\Policies;

use App\Enums\DataClassification;
use App\Enums\WorkflowState;
use App\Models\Dataset;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy pour les Datasets
 * Gère les autorisations selon l'institution, la classification et le workflow
 */
class DatasetPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('datasets.view_any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.view')) {
            return false;
        }

        // Admin technique peut tout voir
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Même institution
        if ($dataset->institution_id === $user->institution_id) {
            return true;
        }

        // Datasets publiés et publics sont visibles par tous
        if ($dataset->status === WorkflowState::PUBLISHED) {
            if ($dataset->classification === DataClassification::PUBLIC) {
                return true;
            }
            // Partagé = visible par les utilisateurs authentifiés
            if ($dataset->classification === DataClassification::SHARED) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('datasets.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.update')) {
            return false;
        }

        // Admin technique peut tout modifier
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Seuls les datasets en brouillon ou rejetés peuvent être modifiés par l'institution propriétaire
        if ($dataset->institution_id !== $user->institution_id) {
            return false;
        }

        // Ne peut modifier que les datasets en brouillon, rejeté ou validé (avant publication)
        return in_array($dataset->status, [
            WorkflowState::DRAFT,
            WorkflowState::REJECTED,
            WorkflowState::VALIDATED,
        ]);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.delete')) {
            return false;
        }

        // Admin technique peut supprimer
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Seul le propriétaire peut supprimer, et uniquement en brouillon
        if ($dataset->institution_id !== $user->institution_id) {
            return false;
        }

        return $dataset->status === WorkflowState::DRAFT;
    }

    /**
     * Determine whether the user can export the dataset.
     */
    public function export(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.export')) {
            return false;
        }

        // Doit pouvoir voir le dataset
        if (!$this->view($user, $dataset)) {
            return false;
        }

        // Vérifier si la classification permet l'export
        if (!$dataset->classification->canExport()) {
            // Seul admin technique peut exporter les données sensibles
            return $user->hasRole('admin_technical');
        }

        return true;
    }

    /**
     * Soumettre pour validation
     */
    public function submit(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.submit')) {
            return false;
        }

        // Doit être propriétaire
        if ($dataset->institution_id !== $user->institution_id && !$user->hasRole('admin_technical')) {
            return false;
        }

        // Seul un dataset en brouillon peut être soumis
        return $dataset->status === WorkflowState::DRAFT;
    }

    /**
     * Mettre en revue
     */
    public function review(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.review')) {
            return false;
        }

        return $dataset->status === WorkflowState::PROPOSED;
    }

    /**
     * Valider
     */
    public function validate(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.validate')) {
            return false;
        }

        return $dataset->status === WorkflowState::IN_REVIEW;
    }

    /**
     * Publier
     */
    public function publish(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.publish')) {
            return false;
        }

        return $dataset->status === WorkflowState::VALIDATED;
    }

    /**
     * Retirer de la publication
     */
    public function retire(User $user, Dataset $dataset): bool
    {
        if (!$user->can('datasets.retire')) {
            return false;
        }

        return $dataset->status === WorkflowState::PUBLISHED;
    }
}
