<?php

namespace Tests\Unit\Policies;

use App\Models\CandidatePayment;
use App\Models\User;
use App\Policies\CandidatePaymentPolicy;
use PHPUnit\Framework\TestCase;

class CandidatePaymentPolicyTest extends TestCase
{
    public function test_payment_creation_and_cancellation_rules(): void
    {
        $policy = new CandidatePaymentPolicy;
        $validPayment = new CandidatePayment(['status' => CandidatePayment::STATUS_VALID]);
        $cancelledPayment = new CandidatePayment(['status' => CandidatePayment::STATUS_CANCELLED]);

        $reception = new User(['role' => User::ROLE_RECEPTION, 'status' => 'active']);
        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
        $pro = new User(['role' => User::ROLE_PRO, 'status' => 'active']);

        $this->assertTrue($policy->create($reception));
        $this->assertFalse($policy->create($pro));
        $this->assertFalse($policy->cancel($reception, $validPayment));
        $this->assertTrue($policy->cancel($account, $validPayment));
        $this->assertFalse($policy->cancel($account, $cancelledPayment));
    }
}
