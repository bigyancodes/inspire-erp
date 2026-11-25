<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_guests_to_login_and_staff_to_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('login'));

        $user = User::factory()->reception()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_guests_are_redirected_from_protected_modules(): void
    {
        $this->get(route('candidates.index'))->assertRedirect(route('login'));
        $this->get(route('companies.index'))->assertRedirect(route('login'));
        $this->get(route('demands.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }
}
