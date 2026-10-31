<?php

namespace Tests\Unit\Models;

use App\Models\ExpenseCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseCategoryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_applicability_helpers(): void
    {
        $candidateOnly = ExpenseCategory::factory()->create(['applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE]);
        $agencyOnly = ExpenseCategory::factory()->create(['applicable_to' => ExpenseCategory::APPLICABLE_AGENCY]);
        $both = ExpenseCategory::factory()->create(['applicable_to' => ExpenseCategory::APPLICABLE_BOTH]);

        $this->assertTrue($candidateOnly->appliesToCandidate());
        $this->assertFalse($candidateOnly->appliesToAgency());
        $this->assertTrue($agencyOnly->appliesToAgency());
        $this->assertFalse($agencyOnly->appliesToCandidate());
        $this->assertTrue($both->appliesToCandidate());
        $this->assertTrue($both->appliesToAgency());
        $this->assertSame('Candidate Expense', $candidateOnly->applicableLabel());
    }

    public function test_applicable_to_scope_includes_both(): void
    {
        ExpenseCategory::factory()->create(['applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE]);
        ExpenseCategory::factory()->create(['applicable_to' => ExpenseCategory::APPLICABLE_AGENCY]);
        ExpenseCategory::factory()->create(['applicable_to' => ExpenseCategory::APPLICABLE_BOTH]);

        $this->assertSame(2, ExpenseCategory::applicableTo(ExpenseCategory::APPLICABLE_CANDIDATE)->count());
        $this->assertSame(2, ExpenseCategory::applicableTo(ExpenseCategory::APPLICABLE_AGENCY)->count());
        $this->assertSame(1, ExpenseCategory::applicableTo(ExpenseCategory::APPLICABLE_BOTH)->count());
    }
}
