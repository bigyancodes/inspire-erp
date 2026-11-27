<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseApprovalRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_accounts_cannot_approve_or_reject_expenses_while_head_can(): void
    {
        $expense = Expense::factory()->create(['approval_status' => Expense::STATUS_PENDING]);

        $account = User::factory()->account()->create();
        $head = User::factory()->head()->create();

        $this->actingAs($account)->post(route('accounts.expenses.approve', $expense))->assertForbidden();
        $this->actingAs($account)->post(route('accounts.expenses.reject', $expense), [
            'rejection_reason' => 'Missing vendor invoice',
        ])->assertForbidden();

        $this->actingAs($head)->post(route('accounts.expenses.reject', $expense), [
            'rejection_reason' => 'Missing vendor tax invoice copy',
        ])->assertRedirect();

        $this->assertTrue($expense->fresh()->isRejected());
    }
}
