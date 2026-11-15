<?php

namespace Tests\Unit\Policies;

use App\Models\Company;
use App\Models\User;
use App\Policies\CompanyPolicy;
use PHPUnit\Framework\TestCase;

class CompanyPolicyTest extends TestCase
{
    public function test_role_permissions_for_company_actions(): void
    {
        $policy = new CompanyPolicy;
        $company = new Company;

        $pro = new User(['role' => User::ROLE_PRO, 'status' => 'active']);
        $reception = new User(['role' => User::ROLE_RECEPTION, 'status' => 'active']);
        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);

        $this->assertTrue($policy->viewAny($reception));
        $this->assertTrue($policy->create($pro));
        $this->assertFalse($policy->create($reception));
        $this->assertFalse($policy->delete($pro, $company));
        $this->assertTrue($policy->delete($head, $company));
    }
}
