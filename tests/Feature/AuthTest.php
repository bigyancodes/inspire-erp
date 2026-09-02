<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Manpower ERP');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@agency.com',
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'staff@agency.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@agency.com',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/login', [
            'email' => 'staff@agency.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_deactivated_users_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@agency.com',
            'role' => User::ROLE_PRO,
            'status' => 'inactive',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@agency.com',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_non_superuser_cannot_access_staff_management(): void
    {
        $receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $response = $this->actingAs($receptionist)->get('/superuser/users');

        $response->assertStatus(403);
    }

    public function test_superuser_can_access_staff_management(): void
    {
        $superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $response = $this->actingAs($superuser)->get('/superuser/users');

        $response->assertStatus(200);
        $response->assertSee('Staff & Access Control', false);
    }

    public function test_superuser_can_create_new_staff_member(): void
    {
        $superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $response = $this->actingAs($superuser)->post('/superuser/users', [
            'name' => 'Dipak Thapa',
            'email' => 'dipak@agency.com',
            'phone' => '+977-9812345678',
            'role' => User::ROLE_PRO,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('superuser.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'dipak@agency.com',
            'role' => User::ROLE_PRO,
            'status' => 'active',
        ]);
    }

    public function test_superuser_can_toggle_staff_status(): void
    {
        $superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $staff = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);

        $response = $this->actingAs($superuser)->post("/superuser/users/{$staff->id}/toggle-status");

        $response->assertRedirect();
        $this->assertEquals('inactive', $staff->fresh()->status);
    }
}
