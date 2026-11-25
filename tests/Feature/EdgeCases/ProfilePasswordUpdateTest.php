<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_profile_and_update_password(): void
    {
        $user = User::factory()->reception()->create([
            'password' => Hash::make('old-password-123'),
        ]);

        $this->actingAs($user)->get(route('profile.show'))->assertOk();

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'old-password-123',
                'password' => 'new-secure-password-456',
                'password_confirmation' => 'new-secure-password-456',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-secure-password-456', $user->fresh()->password));
    }

    public function test_rejects_incorrect_current_password(): void
    {
        $user = User::factory()->reception()->create([
            'password' => Hash::make('old-password-123'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'wrong-password',
                'password' => 'new-secure-password-456',
                'password_confirmation' => 'new-secure-password-456',
            ])
            ->assertSessionHasErrors('current_password');
    }
}
