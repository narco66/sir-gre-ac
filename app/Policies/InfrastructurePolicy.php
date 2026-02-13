<?php

namespace App\Policies;

use App\Models\Infrastructure;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy pour les Infrastructures
 */
class InfrastructurePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('infrastructures.view_any');
    }

    public function view(User $user, Infrastructure $infrastructure): bool
    {
        if (!$user->can('infrastructures.view')) {
            return false;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('infrastructures.create');
    }

    public function update(User $user, Infrastructure $infrastructure): bool
    {
        if (!$user->can('infrastructures.update')) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        return $infrastructure->institution_id === $user->institution_id;
    }

    public function delete(User $user, Infrastructure $infrastructure): bool
    {
        if (!$user->can('infrastructures.delete')) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        return $user->hasRole('admin_functional') && $infrastructure->institution_id === $user->institution_id;
    }

    public function export(User $user, Infrastructure $infrastructure): bool
    {
        return $user->can('infrastructures.export') && $this->view($user, $infrastructure);
    }
}
