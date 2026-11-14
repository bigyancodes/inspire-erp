<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreProCommissionRequest;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreProCommissionRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validates_pro_candidate_and_minimum_commission_amount(): void
    {
        $pro = User::factory()->create(['role' => User::ROLE_PRO]);
        $candidate = Candidate::factory()->create();
        $request = new StoreProCommissionRequest;

        $invalid = Validator::make([
            'pro_id' => 99999,
            'candidate_id' => 99999,
            'amount' => 0,
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('pro_id', $invalid->errors()->toArray());
        $this->assertArrayHasKey('candidate_id', $invalid->errors()->toArray());
        $this->assertArrayHasKey('amount', $invalid->errors()->toArray());

        $valid = Validator::make([
            'pro_id' => $pro->id,
            'candidate_id' => $candidate->id,
            'amount' => 5000,
            'remarks' => 'Deployment bonus',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
