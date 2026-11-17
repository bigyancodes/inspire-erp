<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperuser();
    }

    public function create(User $user): bool
    {
        return $user->isSuperuser();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isSuperuser();
    }

    public function toggleStatus(User $user, User $target): bool
    {
        return $user->isSuperuser() && $user->id !== $target->id;
    }
}
