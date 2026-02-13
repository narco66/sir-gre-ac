<?php

namespace App\Policies;

use App\Enums\DataClassification;
use App\Models\GisLayer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy pour les couches SIG
 */
class GisLayerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('gis_layers.view_any');
    }

    public function view(User $user, GisLayer $gisLayer): bool
    {
        if (!$user->can('gis_layers.view')) {
            return false;
        }

        // Admin technique peut tout voir
        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Couches publiques et actives
        if ($gisLayer->classification === DataClassification::PUBLIC && $gisLayer->isActive()) {
            return true;
        }

        // Couches partagées
        if ($gisLayer->classification === DataClassification::SHARED) {
            return true;
        }

        // Vérifier via le dataset associé
        $dataset = $gisLayer->dataset;
        if ($dataset && $dataset->institution_id === $user->institution_id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->can('gis_layers.create');
    }

    public function update(User $user, GisLayer $gisLayer): bool
    {
        if (!$user->can('gis_layers.update')) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        // Vérifier via le dataset associé
        $dataset = $gisLayer->dataset;
        if ($dataset && $dataset->institution_id === $user->institution_id) {
            return $user->hasRole('admin_functional');
        }

        return false;
    }

    public function delete(User $user, GisLayer $gisLayer): bool
    {
        if (!$user->can('gis_layers.delete')) {
            return false;
        }

        return $user->hasRole('admin_technical');
    }

    public function sync(User $user, GisLayer $gisLayer): bool
    {
        if (!$user->can('gis_layers.sync')) {
            return false;
        }

        return $user->hasAnyRole(['admin_technical', 'admin_functional']);
    }
}
