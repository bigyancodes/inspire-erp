<?php

namespace Tests\Unit\Policies;

use App\Models\User;
use App\Policies\UserPolicy;
use PHPUnit\Framework\TestCase;

class UserPolicyTest extends TestCase
{
    public function test_superuser_only_management_and_self_deactivation_block(): void
    {
        $policy = new UserPolicy;

        $superuser = new User(['role' => User::ROLE_SUPERUSER, 'status' => 'active']);
        $superuser->id = 1;

        $other = new User(['role' => User::ROLE_RECEPTION, 'status' => 'active']);
        $other->id = 2;

        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);
        $head->id = 3;

        $this->assertTrue($policy->viewAny($superuser));
        $this->assertFalse($policy->viewAny($head));
        $this->assertFalse($policy->toggleStatus($superuser, $superuser));
        $this->assertTrue($policy->toggleStatus($superuser, $other));
    }
}
