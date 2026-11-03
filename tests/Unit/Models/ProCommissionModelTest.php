<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProCommissionModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_label_and_pro_candidate_scopes(): void
    {
        $pro = User::factory()->create(['role' => User::ROLE_PRO]);
        $candidate = Candidate::factory()->create(['pro_id' => $pro->id]);

        $commission = ProCommission::factory()->create([
            'pro_id' => $pro->id,
            'candidate_id' => $candidate->id,
            'status' => ProCommission::STATUS_APPROVED,
        ]);

        $this->assertSame('Approved (Awaiting Payout)', $commission->statusLabel());
        $this->assertSame(1, ProCommission::forPro($pro->id)->count());
        $this->assertSame(1, ProCommission::forCandidate($candidate->id)->count());
    }
}
