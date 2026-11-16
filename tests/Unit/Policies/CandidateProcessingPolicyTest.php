<?php

namespace Tests\Unit\Policies;

use App\Models\CandidateProcessing;
use App\Models\User;
use App\Policies\CandidateProcessingPolicy;
use PHPUnit\Framework\TestCase;

class CandidateProcessingPolicyTest extends TestCase
{
    public function test_processing_update_and_passport_movement_permissions(): void
    {
        $policy = new CandidateProcessingPolicy;
        $processing = new CandidateProcessing;

        $docs = new User(['role' => User::ROLE_DOCUMENTATION, 'status' => 'active']);
        $reception = new User(['role' => User::ROLE_RECEPTION, 'status' => 'active']);
        $pro = new User(['role' => User::ROLE_PRO, 'status' => 'active']);

        $this->assertTrue($policy->update($docs, $processing));
        $this->assertFalse($policy->update($reception, $processing));
        $this->assertTrue($policy->recordPassportMovement($reception));
        $this->assertFalse($policy->recordPassportMovement($pro));
    }
}
