<?php

namespace Tests\Unit\Enums;

use App\Enums\DemandStatus;
use App\Models\Demand;
use PHPUnit\Framework\TestCase;

class DemandStatusTest extends TestCase
{
    public function test_enum_values_match_demand_model_statuses(): void
    {
        $this->assertSame(array_keys(Demand::STATUSES), DemandStatus::values());
        $this->assertSame(Demand::STATUSES, DemandStatus::options());
    }

    public function test_only_active_demands_accept_candidates(): void
    {
        $this->assertTrue(DemandStatus::Active->isAcceptingCandidates());
        $this->assertFalse(DemandStatus::Completed->isAcceptingCandidates());
        $this->assertFalse(DemandStatus::Expired->isAcceptingCandidates());
        $this->assertFalse(DemandStatus::Cancelled->isAcceptingCandidates());
    }

    public function test_badge_classes_exist_for_every_case(): void
    {
        foreach (DemandStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }
}
