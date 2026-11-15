<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    public function view(User $user, Candidate $candidate): bool
    {
        if ($user->isPro()) {
            return $candidate->pro_id === $user->id || $candidate->created_by === $user->id;
        }

        return $user->isActive();
    }

    public function create(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_RECEPTION,
            User::ROLE_PRO,
            User::ROLE_DOCUMENTATION,
        ]);
    }

    public function update(User $user, Candidate $candidate): bool
    {
        if ($user->isPro()) {
            return $candidate->pro_id === $user->id;
        }

        return $user->hasRole([
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_RECEPTION,
            User::ROLE_DOCUMENTATION,
        ]);
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD]);
    }
}
