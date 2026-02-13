<?php

namespace App\Policies;

use App\Models\Measurement;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy pour les Mesures
 */
class MeasurementPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('measurements.view_any');
    }

    public function view(User $user, Measurement $measurement): bool
    {
        if (!$user->can('measurements.view')) {
            return false;
        }

        // Les mesures sont liées aux datasets, donc la visibilité dépend du dataset
        $dataset = $measurement->dataset;
        if (!$dataset) {
            return false;
        }

        // Utiliser la policy du dataset
        return $user->can('view', $dataset);
    }

    public function create(User $user): bool
    {
        return $user->can('measurements.create');
    }

    public function update(User $user, Measurement $measurement): bool
    {
        if (!$user->can('measurements.update')) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Vérifier via le dataset
        $dataset = $measurement->dataset;
        if (!$dataset) {
            return false;
        }

        return $dataset->institution_id === $user->institution_id;
    }

    public function delete(User $user, Measurement $measurement): bool
    {
        if (!$user->can('measurements.delete')) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Seuls les admins fonctionnels de l'institution peuvent supprimer
        if (!$user->hasRole('admin_functional')) {
            return false;
        }

        $dataset = $measurement->dataset;
        return $dataset && $dataset->institution_id === $user->institution_id;
    }

    public function validate(User $user, Measurement $measurement): bool
    {
        if (!$user->can('measurements.validate')) {
            return false;
        }

        // Seules les mesures proposées peuvent être validées
        return $measurement->validation_status === 'proposed';
    }

    public function export(User $user, Measurement $measurement): bool
    {
        if (!$user->can('measurements.export')) {
            return false;
        }

        return $this->view($user, $measurement);
    }
}
