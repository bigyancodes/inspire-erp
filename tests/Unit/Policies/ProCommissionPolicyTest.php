<?php

namespace Tests\Unit\Policies;

use App\Models\ProCommission;
use App\Models\User;
use App\Policies\ProCommissionPolicy;
use PHPUnit\Framework\TestCase;

class ProCommissionPolicyTest extends TestCase
{
    public function test_pro_isolation_approval_and_payout_rules(): void
    {
        $policy = new ProCommissionPolicy;

        $proA = new User(['role' => User::ROLE_PRO, 'status' => 'active']);
        $proA->id = 5;

        $proB = new User(['role' => User::ROLE_PRO, 'status' => 'active']);
        $proB->id = 6;

        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);

        $pending = new ProCommission(['pro_id' => 5, 'status' => ProCommission::STATUS_PENDING]);
        $approved = new ProCommission(['pro_id' => 5, 'status' => ProCommission::STATUS_APPROVED]);

        $this->assertTrue($policy->view($proA, $pending));
        $this->assertFalse($policy->view($proB, $pending));
        $this->assertTrue($policy->approve($head, $pending));
        $this->assertFalse($policy->approve($account, $pending));
        $this->assertTrue($policy->pay($account, $approved));
        $this->assertFalse($policy->pay($account, $pending));
    }
}
