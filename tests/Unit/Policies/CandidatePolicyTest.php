<?php

namespace Tests\Unit\Policies;

use App\Models\Candidate;
use App\Models\User;
use App\Policies\CandidatePolicy;
use PHPUnit\Framework\TestCase;

class CandidatePolicyTest extends TestCase
{
    public function test_pro_isolation_and_staff_permissions(): void
    {
        $policy = new CandidatePolicy;

        $proA = new User(['role' => User::ROLE_PRO, 'status' => 'active']);
        $proA->id = 10;

        $proB = new User(['role' => User::ROLE_PRO, 'status' => 'active']);
        $proB->id = 20;

        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);

        $candidate = new Candidate(['pro_id' => 10, 'created_by' => 10]);

        $this->assertTrue($policy->view($proA, $candidate));
        $this->assertFalse($policy->view($proB, $candidate));
        $this->assertTrue($policy->update($proA, $candidate));
        $this->assertFalse($policy->update($proB, $candidate));
        $this->assertFalse($policy->create($account));
        $this->assertTrue($policy->delete($head, $candidate));
    }
}
