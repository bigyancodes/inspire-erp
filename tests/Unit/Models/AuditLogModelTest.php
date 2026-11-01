<?php

namespace Tests\Unit\Models;

use App\Models\AuditLog;
use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_record_changed_keys_and_query_scopes(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_HEAD]);
        $country = Country::factory()->create(['name' => 'Oman']);

        $log = AuditLog::record(
            'country.updated',
            'Updated Oman status',
            $country,
            ['status' => 'inactive'],
            ['status' => 'active', 'dial_code' => '+968'],
            $user
        );

        $this->assertSame(['status', 'dial_code'], $log->changedKeys());
        $this->assertSame(1, AuditLog::forAction('country.updated')->count());
        $this->assertSame(1, AuditLog::byUser($user->id)->count());
        $this->assertSame(1, AuditLog::forModel($country)->count());
    }
}
