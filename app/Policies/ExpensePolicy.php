<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;

class ExpensePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([
            User::ROLE_ACCOUNT,
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function approve(User $user, Expense $expense): bool
    {
        return $expense->isPending() && $user->hasRole([
            User::ROLE_HEAD,
            User::ROLE_SUPERUSER,
        ]);
    }

    public function reject(User $user, Expense $expense): bool
    {
        return $this->approve($user, $expense);
    }
}
