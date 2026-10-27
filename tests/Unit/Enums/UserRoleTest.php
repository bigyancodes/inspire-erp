<?php

namespace Tests\Unit\Enums;

use App\Enums\UserRole;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_enum_values_match_user_model_roles(): void
    {
        $this->assertSame(array_keys(User::ROLES), UserRole::values());
        $this->assertCount(6, UserRole::options());
    }

    public function test_management_and_finance_role_helpers(): void
    {
        $this->assertTrue(UserRole::Superuser->isManagement());
        $this->assertTrue(UserRole::Head->isManagement());
        $this->assertFalse(UserRole::Reception->isManagement());
        $this->assertFalse(UserRole::Pro->isManagement());

        $this->assertTrue(UserRole::Account->canAccessFinance());
        $this->assertTrue(UserRole::Head->canAccessFinance());
        $this->assertTrue(UserRole::Superuser->canAccessFinance());
        $this->assertFalse(UserRole::Documentation->canAccessFinance());
    }

    public function test_labels_and_badge_classes_are_non_empty(): void
    {
        foreach (UserRole::cases() as $role) {
            $this->assertNotEmpty($role->label());
            $this->assertNotEmpty($role->badgeClasses());
        }
    }
}
