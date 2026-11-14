<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreCandidatePaymentRequest;
use App\Models\Candidate;
use App\Models\CandidatePayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreCandidatePaymentRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_zero_amount_and_unknown_payment_method(): void
    {
        $candidate = Candidate::factory()->create();
        $request = new StoreCandidatePaymentRequest;

        $invalid = Validator::make([
            'candidate_id' => $candidate->id,
            'amount' => 0,
            'payment_method' => 'crypto',
            'payment_type' => 'unknown',
            'receipt_date' => '2026-06-01',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('amount', $invalid->errors()->toArray());
        $this->assertArrayHasKey('payment_method', $invalid->errors()->toArray());
        $this->assertArrayHasKey('payment_type', $invalid->errors()->toArray());

        $valid = Validator::make([
            'candidate_id' => $candidate->id,
            'amount' => 25000,
            'payment_method' => CandidatePayment::METHOD_BANK_TRANSFER,
            'payment_type' => CandidatePayment::TYPE_SERVICE_CHARGE,
            'receipt_date' => '2026-06-01',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
