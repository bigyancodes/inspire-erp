<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function superuser(): static
    {
        return $this->state(fn (array $attributes) => ['role' => User::ROLE_SUPERUSER, 'status' => 'active']);
    }

    public function head(): static
    {
        return $this->state(fn (array $attributes) => ['role' => User::ROLE_HEAD, 'status' => 'active']);
    }

    public function account(): static
    {
        return $this->state(fn (array $attributes) => ['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
    }

    public function documentation(): static
    {
        return $this->state(fn (array $attributes) => ['role' => User::ROLE_DOCUMENTATION, 'status' => 'active']);
    }

    public function pro(): static
    {
        return $this->state(fn (array $attributes) => ['role' => User::ROLE_PRO, 'status' => 'active']);
    }

    public function reception(): static
    {
        return $this->state(fn (array $attributes) => ['role' => User::ROLE_RECEPTION, 'status' => 'active']);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'inactive']);
    }
}
