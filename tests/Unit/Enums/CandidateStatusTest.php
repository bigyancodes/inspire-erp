<?php

namespace Tests\Unit\Enums;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use PHPUnit\Framework\TestCase;

class CandidateStatusTest extends TestCase
{
    public function test_enum_values_match_candidate_model_statuses(): void
    {
        $this->assertSame(array_keys(Candidate::STATUSES), CandidateStatus::values());
        $this->assertSame(Candidate::STATUSES, CandidateStatus::options());
    }

    public function test_pipeline_and_terminal_state_helpers(): void
    {
        $this->assertTrue(CandidateStatus::Registered->isActivePipeline());
        $this->assertTrue(CandidateStatus::VisaApplied->isActivePipeline());
        $this->assertFalse(CandidateStatus::Deployed->isActivePipeline());

        $this->assertTrue(CandidateStatus::Deployed->isTerminal());
        $this->assertTrue(CandidateStatus::Rejected->isTerminal());
        $this->assertTrue(CandidateStatus::Cancelled->isTerminal());
        $this->assertFalse(CandidateStatus::Selected->isTerminal());
    }

    public function test_all_cases_have_badge_classes(): void
    {
        foreach (CandidateStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }
}
