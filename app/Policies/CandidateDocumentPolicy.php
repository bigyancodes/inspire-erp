<?php

namespace App\Policies;

use App\Models\CandidateDocument;
use App\Models\User;

class CandidateDocumentPolicy
{
    public function view(User $user, CandidateDocument $document): bool
    {
        return $user->isActive();
    }

    public function upload(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_DOCUMENTATION,
            User::ROLE_RECEPTION,
            User::ROLE_PRO,
        ]);
    }

    public function verify(User $user, CandidateDocument $document): bool
    {
        return $user->hasRole([
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_DOCUMENTATION,
        ]);
    }

    public function delete(User $user, CandidateDocument $document): bool
    {
        return $user->hasRole([User::ROLE_SUPERUSER, User::ROLE_HEAD]);
    }
}
