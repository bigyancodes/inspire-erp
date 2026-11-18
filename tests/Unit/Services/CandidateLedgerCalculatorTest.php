<?php

namespace Tests\Unit\Services;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Services\CandidateLedgerCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateLedgerCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculates_partial_and_settled_balances_ignoring_cancelled_receipts(): void
    {
        $candidate = Candidate::factory()->create([
            'agreed_amount' => 100000,
            'discount_amount' => 10000,
        ]);

        CandidatePayment::factory()->create([
            'candidate_id' => $candidate->id,
            'amount' => 40000,
            'status' => CandidatePayment::STATUS_VALID,
        ]);

        CandidatePayment::factory()->create([
            'candidate_id' => $candidate->id,
            'amount' => 25000,
            'status' => CandidatePayment::STATUS_CANCELLED,
        ]);

        $calculator = new CandidateLedgerCalculator;
        $partial = $calculator->summarize($candidate);

        $this->assertSame(90000.0, $partial['net_payable']);
        $this->assertSame(40000.0, $partial['total_paid']);
        $this->assertSame(50000.0, $partial['balance_due']);
        $this->assertSame('partial', $partial['status']);

        CandidatePayment::factory()->create([
            'candidate_id' => $candidate->id,
            'amount' => 55000,
            'status' => CandidatePayment::STATUS_VALID,
        ]);

        $settled = $calculator->summarize($candidate);
        $this->assertSame(0.0, $settled['balance_due']);
        $this->assertSame(5000.0, $settled['overpayment']);
        $this->assertSame('settled', $settled['status']);
    }
}
