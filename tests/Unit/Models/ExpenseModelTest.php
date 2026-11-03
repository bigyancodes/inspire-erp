<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_method_label_and_candidate_overhead_date_scopes(): void
    {
        $candidate = Candidate::factory()->create();

        $candidateExpense = Expense::factory()->create([
            'candidate_id' => $candidate->id,
            'payment_method' => Expense::METHOD_CHEQUE,
            'expense_date' => '2026-06-10',
            'approval_status' => Expense::STATUS_APPROVED,
        ]);

        Expense::factory()->create([
            'candidate_id' => null,
            'payment_method' => Expense::METHOD_CASH,
            'expense_date' => '2026-02-10',
            'approval_status' => Expense::STATUS_PENDING,
        ]);

        $this->assertSame('Cheque', $candidateExpense->paymentMethodLabel());
        $this->assertSame(1, Expense::forCandidate($candidate->id)->count());
        $this->assertSame(1, Expense::agencyOverhead()->count());
        $this->assertSame(1, Expense::betweenDates('2026-06-01', '2026-06-30')->count());
    }
}
