<?php

namespace Tests\Unit\Enums;

use App\Enums\PaymentType;
use App\Models\CandidatePayment;
use PHPUnit\Framework\TestCase;

class PaymentTypeTest extends TestCase
{
    public function test_enum_values_match_candidate_payment_types(): void
    {
        $this->assertSame(array_keys(CandidatePayment::PAYMENT_TYPES), PaymentType::values());
        $this->assertCount(7, PaymentType::options());
    }

    public function test_core_placement_fee_classification(): void
    {
        $this->assertTrue(PaymentType::ServiceCharge->isCorePlacementFee());
        $this->assertTrue(PaymentType::Advance->isCorePlacementFee());
        $this->assertFalse(PaymentType::Medical->isCorePlacementFee());
        $this->assertFalse(PaymentType::Ticket->isCorePlacementFee());
    }
}
