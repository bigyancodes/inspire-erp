<?php

namespace Database\Factories;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'user_name' => $this->faker->name(),
            'user_role' => 'superuser',
            'action' => 'candidate.created',
            'auditable_type' => null,
            'auditable_id' => null,
            'entity_name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'old_values' => null,
            'new_values' => ['status' => 'active'],
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
        ];
    }
}
