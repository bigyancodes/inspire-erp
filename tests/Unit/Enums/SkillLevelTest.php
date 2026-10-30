<?php

namespace Tests\Unit\Enums;

use App\Enums\SkillLevel;
use App\Models\JobCategory;
use PHPUnit\Framework\TestCase;

class SkillLevelTest extends TestCase
{
    public function test_enum_values_match_job_category_skill_levels(): void
    {
        $this->assertSame(array_keys(JobCategory::SKILL_LEVELS), SkillLevel::values());
        $this->assertCount(4, SkillLevel::options());
    }

    public function test_certification_requirement_helper(): void
    {
        $this->assertFalse(SkillLevel::Unskilled->requiresCertification());
        $this->assertFalse(SkillLevel::SemiSkilled->requiresCertification());
        $this->assertTrue(SkillLevel::Skilled->requiresCertification());
        $this->assertTrue(SkillLevel::Professional->requiresCertification());
    }

    public function test_badge_classes_exist_for_every_case(): void
    {
        foreach (SkillLevel::cases() as $level) {
            $this->assertNotEmpty($level->badgeClasses());
        }
    }
}
