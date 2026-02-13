<?php

namespace App\Policies;

use App\Models\ImportBatch;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy pour les lots d'import
 */
class ImportBatchPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('imports.view_any');
    }

    public function view(User $user, ImportBatch $importBatch): bool
    {
        if (!$user->can('imports.view')) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Peut voir si c'est l'importateur
        if ($importBatch->triggered_by_user_id === $user->id) {
            return true;
        }

        // Peut voir si même institution que le dataset
        return $importBatch->dataset?->institution_id === $user->institution_id;
    }

    public function create(User $user): bool
    {
        return $user->can('imports.create');
    }

    public function cancel(User $user, ImportBatch $importBatch): bool
    {
        if (!$user->can('imports.cancel')) {
            return false;
        }

        // Seuls les imports en cours peuvent être annulés
        if ($importBatch->isComplete()) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // L'importateur peut annuler
        return $importBatch->triggered_by_user_id === $user->id;
    }

    public function retry(User $user, ImportBatch $importBatch): bool
    {
        if (!$user->can('imports.retry')) {
            return false;
        }

        // Seuls les imports échoués peuvent être relancés
        if (!$importBatch->status->isTerminal()) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        return $importBatch->dataset?->institution_id === $user->institution_id;
    }
}
