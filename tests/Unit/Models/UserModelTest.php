<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_role_label_and_scopes(): void
    {
        $head = User::factory()->create(['role' => User::ROLE_HEAD, 'status' => 'active']);
        $pro = User::factory()->create(['role' => User::ROLE_PRO, 'status' => 'active']);
        $inactivePro = User::factory()->create(['role' => User::ROLE_PRO, 'status' => 'inactive']);

        $this->assertTrue($head->isManagement());
        $this->assertFalse($pro->isManagement());
        $this->assertSame('Head', $head->roleLabel());
        $this->assertTrue($pro->isActive());
        $this->assertFalse($inactivePro->isActive());

        $this->assertSame(1, User::withRole(User::ROLE_HEAD)->count());
        $this->assertSame(1, User::pros()->count());
        $this->assertSame(2, User::active()->count());
    }
}
