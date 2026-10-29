<?php

namespace Tests\Unit\Enums;

use App\Enums\ExpenseStatus;
use App\Models\Expense;
use PHPUnit\Framework\TestCase;

class ExpenseStatusTest extends TestCase
{
    public function test_enum_values_match_expense_approval_statuses(): void
    {
        $this->assertSame(array_keys(Expense::APPROVAL_STATUSES), ExpenseStatus::values());
        $this->assertCount(3, ExpenseStatus::options());
    }

    public function test_final_state_helper(): void
    {
        $this->assertFalse(ExpenseStatus::Pending->isFinal());
        $this->assertTrue(ExpenseStatus::Approved->isFinal());
        $this->assertTrue(ExpenseStatus::Rejected->isFinal());
    }

    public function test_badge_classes_exist_for_every_case(): void
    {
        foreach (ExpenseStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }
}
