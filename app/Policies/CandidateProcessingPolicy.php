<?php

namespace App\Policies;

use App\Models\CandidateProcessing;
use App\Models\User;

class CandidateProcessingPolicy
{
    public function view(User $user, CandidateProcessing $processing): bool
    {
        return $user->isActive();
    }

    public function update(User $user, CandidateProcessing $processing): bool
    {
        return $user->hasRole([
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_DOCUMENTATION,
        ]);
    }

    public function recordPassportMovement(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_DOCUMENTATION,
            User::ROLE_RECEPTION,
        ]);
    }
}
