<?php

namespace Tests\Unit\Enums;

use App\Enums\MedicalStatus;
use App\Models\Candidate;
use PHPUnit\Framework\TestCase;

class MedicalStatusTest extends TestCase
{
    public function test_enum_values_match_candidate_medical_statuses(): void
    {
        $this->assertSame(array_keys(Candidate::MEDICAL_STATUSES), MedicalStatus::values());
        $this->assertSame(Candidate::MEDICAL_STATUSES, MedicalStatus::options());
    }

    public function test_only_fit_status_is_cleared_for_processing(): void
    {
        $this->assertTrue(MedicalStatus::Fit->isClearedForProcessing());
        $this->assertFalse(MedicalStatus::Pending->isClearedForProcessing());
        $this->assertFalse(MedicalStatus::Unfit->isClearedForProcessing());
    }

    public function test_all_cases_expose_badge_classes(): void
    {
        foreach (MedicalStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }
}
