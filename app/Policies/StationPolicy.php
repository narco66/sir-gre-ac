<?php

namespace App\Policies;

use App\Models\Station;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy pour les Stations
 */
class StationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('stations.view_any');
    }

    public function view(User $user, Station $station): bool
    {
        if (!$user->can('stations.view')) {
            return false;
        }

        // Admin technique peut tout voir
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Même institution
        if ($station->institution_id === $user->institution_id) {
            return true;
        }

        // Les stations sont généralement visibles si l'utilisateur a le droit de voir
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('stations.create');
    }

    public function updateAny(User $user): bool
    {
        return $user->can('stations.update');
    }

    public function update(User $user, Station $station): bool
    {
        if (!$user->can('stations.update')) {
            return false;
        }

        // Admin technique peut tout modifier
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Admin fonctionnel peut modifier dans son institution
        if ($user->hasRole('admin_functional') && $station->institution_id === $user->institution_id) {
            return true;
        }

        // Même institution et rôle expert
        return $station->institution_id === $user->institution_id;
    }

    public function delete(User $user, Station $station): bool
    {
        if (!$user->can('stations.delete')) {
            return false;
        }

        // Seuls les admins peuvent supprimer
        if (!$user->hasAnyRole(['admin_technical', 'admin_functional'])) {
            return false;
        }

        // Admin technique peut supprimer n'importe quelle station
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Admin fonctionnel uniquement dans son institution
        return $station->institution_id === $user->institution_id;
    }

    public function export(User $user, Station $station): bool
    {
        if (!$user->can('stations.export')) {
            return false;
        }

        return $this->view($user, $station);
    }

    public function exportAny(User $user): bool
    {
        return $user->can('stations.export');
    }
}
