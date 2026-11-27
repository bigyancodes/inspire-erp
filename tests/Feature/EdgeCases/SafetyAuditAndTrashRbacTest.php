<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SafetyAuditAndTrashRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_safety_audit_trash_and_backup_routes_require_management_role(): void
    {
        $head = User::factory()->head()->create();
        $account = User::factory()->account()->create();
        $docs = User::factory()->documentation()->create();

        $this->actingAs($head)->get(route('safety.audit-logs'))->assertOk();
        $this->actingAs($head)->get(route('safety.trash'))->assertOk();
        $this->actingAs($head)->get(route('safety.backups.index'))->assertOk();

        $this->actingAs($account)->get(route('safety.audit-logs'))->assertForbidden();
        $this->actingAs($docs)->get(route('safety.trash'))->assertForbidden();
        $this->actingAs($account)->get(route('safety.backups.index'))->assertForbidden();
    }
}
