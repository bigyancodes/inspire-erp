<?php

namespace Tests\Unit\Policies;

use App\Models\Expense;
use App\Models\User;
use App\Policies\ExpensePolicy;
use PHPUnit\Framework\TestCase;

class ExpensePolicyTest extends TestCase
{
    public function test_expense_recording_and_head_approval_rules(): void
    {
        $policy = new ExpensePolicy;
        $pending = new Expense(['approval_status' => Expense::STATUS_PENDING]);
        $approved = new Expense(['approval_status' => Expense::STATUS_APPROVED]);

        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);
        $reception = new User(['role' => User::ROLE_RECEPTION, 'status' => 'active']);

        $this->assertTrue($policy->create($account));
        $this->assertFalse($policy->create($reception));
        $this->assertFalse($policy->approve($account, $pending));
        $this->assertTrue($policy->approve($head, $pending));
        $this->assertFalse($policy->approve($head, $approved));
    }
}
