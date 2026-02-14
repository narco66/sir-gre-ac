<?php

namespace App\Traits;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Trait pour les modèles appartenant à une institution.
 * Gère le multi-tenant léger via filtres.
 */
trait BelongsToInstitution
{
    /**
     * Boot the trait - auto-assign institution on create.
     */
    public static function bootBelongsToInstitution(): void
    {
        static::creating(function ($model) {
            if (empty($model->institution_id) && Auth::check()) {
                $model->institution_id = Auth::user()->institution_id;
            }
        });
    }

    /**
     * Relation vers l'institution propriétaire.
     */
    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    /**
     * Scope pour filtrer par institution.
     */
    public function scopeForInstitution(Builder $query, ?int $institutionId = null): Builder
    {
        $institutionId = $institutionId ?? Auth::user()?->institution_id;

        if ($institutionId) {
            return $query->where($this->getTable() . '.institution_id', $institutionId);
        }

        return $query;
    }

    /**
     * Scope pour filtrer par institutions multiples.
     */
    public function scopeForInstitutions(Builder $query, array $institutionIds): Builder
    {
        return $query->whereIn($this->getTable() . '.institution_id', $institutionIds);
    }

    /**
     * Vérifie si le modèle appartient à l'institution de l'utilisateur courant.
     */
    public function belongsToCurrentUserInstitution(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return $this->institution_id === Auth::user()->institution_id;
    }

    /**
     * Vérifie si l'utilisateur peut accéder à ce modèle selon son institution.
     */
    public function isAccessibleByUser(?object $user = null): bool
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return false;
        }

        if ($user->hasRole('admin_technical')) {
            return true;
        }

        if ($this->institution_id === $user->institution_id) {
            return true;
        }

        return Institution::hasActivePartnership($user->institution_id, $this->institution_id);
    }
}
