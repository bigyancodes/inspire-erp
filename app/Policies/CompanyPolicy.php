<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    public function view(User $user, Company $company): bool
    {
        return $user->isActive();
    }

    public function create(User $user): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD, User::ROLE_PRO]);
    }

    public function update(User $user, Company $company): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD, User::ROLE_PRO]);
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD]);
    }
}
