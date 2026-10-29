<?php

namespace Tests\Unit\Enums;

use App\Enums\PaymentMethod;
use App\Models\CandidatePayment;
use PHPUnit\Framework\TestCase;

class PaymentMethodTest extends TestCase
{
    public function test_enum_values_match_candidate_payment_methods(): void
    {
        $this->assertSame(array_keys(CandidatePayment::PAYMENT_METHODS), PaymentMethod::values());
        $this->assertCount(5, PaymentMethod::options());
    }

    public function test_cash_does_not_require_reference_while_non_cash_methods_do(): void
    {
        $this->assertFalse(PaymentMethod::Cash->requiresReference());
        $this->assertTrue(PaymentMethod::BankTransfer->requiresReference());
        $this->assertTrue(PaymentMethod::Cheque->requiresReference());
        $this->assertTrue(PaymentMethod::DigitalWallet->requiresReference());
        $this->assertTrue(PaymentMethod::Pos->requiresReference());
    }
}
