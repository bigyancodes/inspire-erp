<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperuserSelfDeactivationBlockTest extends TestCase
{
    use RefreshDatabase;

    public function test_superuser_cannot_deactivate_self_and_non_superusers_are_blocked(): void
    {
        $superuser = User::factory()->superuser()->create();
        $head = User::factory()->head()->create();

        $this->actingAs($head)->get(route('superuser.users.index'))->assertForbidden();

        $this->actingAs($superuser)
            ->post(route('superuser.users.toggle-status', $superuser))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertTrue($superuser->fresh()->isActive());
    }
}
