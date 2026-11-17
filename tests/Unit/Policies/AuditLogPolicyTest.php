<?php

namespace Tests\Unit\Policies;

use App\Models\AuditLog;
use App\Models\User;
use App\Policies\AuditLogPolicy;
use PHPUnit\Framework\TestCase;

class AuditLogPolicyTest extends TestCase
{
    public function test_only_head_and_superuser_can_inspect_audit_logs(): void
    {
        $policy = new AuditLogPolicy;
        $log = new AuditLog;

        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);
        $superuser = new User(['role' => User::ROLE_SUPERUSER, 'status' => 'active']);
        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);

        $this->assertTrue($policy->viewAny($head));
        $this->assertTrue($policy->view($superuser, $log));
        $this->assertFalse($policy->viewAny($account));
    }
}
