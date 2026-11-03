<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatePaymentModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_labels_and_filtering_scopes(): void
    {
        $candidate = Candidate::factory()->create();

        $payment = CandidatePayment::factory()->create([
            'candidate_id' => $candidate->id,
            'payment_method' => CandidatePayment::METHOD_BANK_TRANSFER,
            'payment_type' => CandidatePayment::TYPE_SERVICE_CHARGE,
            'receipt_date' => '2026-05-15',
            'status' => CandidatePayment::STATUS_VALID,
        ]);

        CandidatePayment::factory()->create([
            'candidate_id' => $candidate->id,
            'payment_method' => CandidatePayment::METHOD_CASH,
            'receipt_date' => '2026-01-10',
            'status' => CandidatePayment::STATUS_CANCELLED,
        ]);

        $this->assertSame('Bank Transfer', $payment->paymentMethodLabel());
        $this->assertSame('Service Charge', $payment->paymentTypeLabel());
        $this->assertSame(2, CandidatePayment::forCandidate($candidate->id)->count());
        $this->assertSame(1, CandidatePayment::byMethod(CandidatePayment::METHOD_BANK_TRANSFER)->count());
        $this->assertSame(1, CandidatePayment::betweenDates('2026-05-01', '2026-05-31')->count());
    }
}
