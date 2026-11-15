<?php

namespace App\Policies;

use App\Models\Demand;
use App\Models\User;

class DemandPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    public function view(User $user, Demand $demand): bool
    {
        return $user->isActive();
    }

    public function create(User $user): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD, User::ROLE_PRO]);
    }

    public function update(User $user, Demand $demand): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD, User::ROLE_PRO]);
    }

    public function delete(User $user, Demand $demand): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD]);
    }
}
