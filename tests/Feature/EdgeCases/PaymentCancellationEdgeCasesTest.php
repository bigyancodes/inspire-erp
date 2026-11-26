<?php

namespace Tests\Feature\EdgeCases;

use App\Models\CandidatePayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentCancellationEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    public function test_enforces_role_and_minimum_reason_length_on_receipt_cancellation(): void
    {
        $payment = CandidatePayment::factory()->create(['status' => CandidatePayment::STATUS_VALID]);

        $reception = User::factory()->reception()->create();
        $account = User::factory()->account()->create();

        $this->actingAs($reception)
            ->post(route('accounts.payments.cancel', $payment), ['cancellation_reason' => 'Duplicate entry'])
            ->assertForbidden();

        $this->actingAs($account)
            ->post(route('accounts.payments.cancel', $payment), ['cancellation_reason' => 'bad'])
            ->assertSessionHasErrors('cancellation_reason');

        $this->actingAs($account)
            ->post(route('accounts.payments.cancel', $payment), ['cancellation_reason' => 'Entered wrong amount on receipt'])
            ->assertRedirect();

        $this->assertTrue($payment->fresh()->isCancelled());
    }
}
