<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeactivatedAccountLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_authenticate(): void
    {
        $inactive = User::factory()->reception()->inactive()->create([
            'email' => 'inactive@inspire.test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $inactive->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
