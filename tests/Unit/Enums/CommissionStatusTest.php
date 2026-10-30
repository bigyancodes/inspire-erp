<?php

namespace Tests\Unit\Enums;

use App\Enums\CommissionStatus;
use App\Models\ProCommission;
use PHPUnit\Framework\TestCase;

class CommissionStatusTest extends TestCase
{
    public function test_enum_values_match_pro_commission_statuses(): void
    {
        $this->assertSame(array_keys(ProCommission::STATUSES), CommissionStatus::values());
        $this->assertCount(4, CommissionStatus::options());
    }

    public function test_only_approved_commissions_are_payable(): void
    {
        $this->assertTrue(CommissionStatus::Approved->isPayable());
        $this->assertFalse(CommissionStatus::Pending->isPayable());
        $this->assertFalse(CommissionStatus::Rejected->isPayable());
        $this->assertFalse(CommissionStatus::Paid->isPayable());
    }

    public function test_badge_classes_exist_for_every_case(): void
    {
        foreach (CommissionStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }
}
