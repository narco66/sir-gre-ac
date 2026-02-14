<?php

namespace App\Policies;

use App\Models\SyncRun;
use App\Models\User;

class SyncRunPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('sync.manage');
    }

    public function view(User $user, SyncRun $syncRun): bool
    {
        return $user->can('sync.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('sync.manage');
    }
}
