<?php

namespace Tests\Unit\Models;

use App\Models\JobCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobCategoryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_skill_level_label_and_active_helper(): void
    {
        $category = JobCategory::factory()->create([
            'name' => 'Senior Electrician',
            'code' => 'ELEC-01',
            'skill_level' => JobCategory::SKILL_SKILLED,
            'status' => 'active',
        ]);

        $this->assertTrue($category->isActive());
        $this->assertSame('Skilled', $category->skillLevelLabel());
    }

    public function test_skill_level_and_search_scopes(): void
    {
        JobCategory::factory()->create(['name' => 'Welder', 'code' => 'WLD-1', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active']);
        JobCategory::factory()->create(['name' => 'Cleaner', 'code' => 'CLN-1', 'skill_level' => JobCategory::SKILL_UNSKILLED, 'status' => 'inactive']);

        $this->assertSame(1, JobCategory::active()->count());
        $this->assertSame(1, JobCategory::bySkillLevel(JobCategory::SKILL_SKILLED)->count());
        $this->assertSame(1, JobCategory::search('WLD-1')->count());
    }
}
