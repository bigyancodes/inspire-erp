<?php

namespace App\Policies;

use App\Models\ProCommission;
use App\Models\User;

class ProCommissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
            User::ROLE_PRO,
        ]);
    }

    public function view(User $user, ProCommission $commission): bool
    {
        if ($user->isPro()) {
            return $commission->pro_id === $user->id;
        }

        return $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }

    public function create(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }

    public function approve(User $user, ProCommission $commission): bool
    {
        return $commission->isPending() && $user->hasRole([
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }

    public function pay(User $user, ProCommission $commission): bool
    {
        return $commission->isApproved() && $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }
}
