<?php

namespace Tests\Unit\Enums;

use App\Enums\ExperienceType;
use App\Models\Candidate;
use PHPUnit\Framework\TestCase;

class ExperienceTypeTest extends TestCase
{
    public function test_enum_values_match_candidate_experience_types(): void
    {
        $this->assertSame(array_keys(Candidate::EXPERIENCE_TYPES), ExperienceType::values());
        $this->assertSame(Candidate::EXPERIENCE_TYPES, ExperienceType::options());
    }

    public function test_overseas_experience_helper(): void
    {
        $this->assertFalse(ExperienceType::Fresher->hasPriorOverseasExperience());
        $this->assertTrue(ExperienceType::Returnee->hasPriorOverseasExperience());
    }

    public function test_all_cases_expose_badge_classes(): void
    {
        foreach (ExperienceType::cases() as $type) {
            $this->assertNotEmpty($type->badgeClasses());
        }
    }
}
