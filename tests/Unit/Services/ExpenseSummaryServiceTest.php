<?php

namespace Tests\Unit\Services;

use App\Models\Candidate;
use App\Models\Expense;
use App\Services\ExpenseSummaryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseSummaryServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_aggregates_expenses_by_status_and_allocation(): void
    {
        $candidate = Candidate::factory()->create();

        Expense::factory()->create([
            'candidate_id' => null,
            'amount' => 12000,
            'approval_status' => Expense::STATUS_APPROVED,
            'expense_date' => '2026-07-10',
        ]);

        Expense::factory()->create([
            'candidate_id' => $candidate->id,
            'amount' => 3000,
            'approval_status' => Expense::STATUS_APPROVED,
            'expense_date' => '2026-07-12',
        ]);

        Expense::factory()->create([
            'candidate_id' => null,
            'amount' => 4500,
            'approval_status' => Expense::STATUS_PENDING,
            'expense_date' => '2026-07-15',
        ]);

        $service = new ExpenseSummaryService;
        $summary = $service->summarize('2026-07-01', '2026-07-31');

        $this->assertSame(15000.0, $summary['approved_total']);
        $this->assertSame(4500.0, $summary['pending_total']);
        $this->assertSame(12000.0, $summary['agency_overhead_total']);
        $this->assertSame(3000.0, $summary['candidate_linked_total']);
        $this->assertSame(1, $summary['pending_count']);
    }
}
