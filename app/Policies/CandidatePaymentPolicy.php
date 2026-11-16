<?php

namespace App\Policies;

use App\Models\CandidatePayment;
use App\Models\User;

class CandidatePaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_RECEPTION,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function cancel(User $user, CandidatePayment $payment): bool
    {
        if ($payment->isCancelled()) {
            return false;
        }

        return $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }
}
