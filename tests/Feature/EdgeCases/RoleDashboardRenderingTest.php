<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_staff_role_can_render_its_workstation_dashboard(): void
    {
        $roles = [
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_ACCOUNT,
            User::ROLE_DOCUMENTATION,
            User::ROLE_PRO,
            User::ROLE_RECEPTION,
        ];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'active']);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee($user->name);
        }
    }
}
