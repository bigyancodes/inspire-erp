<?php

namespace Tests\Unit\Policies;

use App\Models\Demand;
use App\Models\User;
use App\Policies\DemandPolicy;
use PHPUnit\Framework\TestCase;

class DemandPolicyTest extends TestCase
{
    public function test_role_permissions_for_demand_actions(): void
    {
        $policy = new DemandPolicy;
        $demand = new Demand;

        $pro = new User(['role' => User::ROLE_PRO, 'status' => 'active']);
        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
        $superuser = new User(['role' => User::ROLE_SUPERUSER, 'status' => 'active']);

        $this->assertTrue($policy->view($account, $demand));
        $this->assertTrue($policy->create($pro));
        $this->assertFalse($policy->create($account));
        $this->assertFalse($policy->delete($pro, $demand));
        $this->assertTrue($policy->delete($superuser, $demand));
    }
}
