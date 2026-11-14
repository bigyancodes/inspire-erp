<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\Superuser\StoreUserRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreUserRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_valid_role_and_confirmed_password(): void
    {
        $request = new StoreUserRequest;

        $invalid = Validator::make([
            'name' => 'Staff Member',
            'email' => 'not-an-email',
            'role' => 'invalid_role',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('email', $invalid->errors()->toArray());
        $this->assertArrayHasKey('role', $invalid->errors()->toArray());
        $this->assertArrayHasKey('password', $invalid->errors()->toArray());

        $valid = Validator::make([
            'name' => 'Staff Member',
            'email' => 'staff@inspire.test',
            'role' => User::ROLE_RECEPTION,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
