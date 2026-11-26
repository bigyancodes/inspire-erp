<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateLedgerAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_ledger_view_and_fee_update_rbac(): void
    {
        $candidate = Candidate::factory()->create(['agreed_amount' => 100000, 'discount_amount' => 0]);

        $docs = User::factory()->documentation()->create();
        $reception = User::factory()->reception()->create();
        $account = User::factory()->account()->create();

        $this->actingAs($docs)->get(route('candidates.ledger.show', $candidate))->assertForbidden();
        $this->actingAs($reception)->get(route('candidates.ledger.show', $candidate))->assertOk();
        $this->actingAs($reception)->put(route('candidates.ledger.update-fee', $candidate), [
            'agreed_amount' => 95000,
            'discount_amount' => 5000,
        ])->assertForbidden();

        $this->actingAs($account)->put(route('candidates.ledger.update-fee', $candidate), [
            'agreed_amount' => 95000,
            'discount_amount' => 5000,
        ])->assertRedirect();

        $this->assertEquals(95000.0, (float) $candidate->fresh()->agreed_amount);
    }
}
