<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatePassportCheckEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_passport_check_endpoint_detects_duplicates_and_available_numbers(): void
    {
        $user = User::factory()->reception()->create();
        $candidate = Candidate::factory()->create(['passport_number' => 'PA8877665']);

        $this->actingAs($user)
            ->getJson(route('candidates.check-passport', ['passport' => 'pa8877665']))
            ->assertOk()
            ->assertJson(['exists' => true]);

        $this->actingAs($user)
            ->getJson(route('candidates.check-passport', ['passport' => 'PA8877665', 'ignore_id' => $candidate->id]))
            ->assertOk()
            ->assertJson(['exists' => false]);

        $this->actingAs($user)
            ->getJson(route('candidates.check-passport', ['passport' => 'PA0000001']))
            ->assertOk()
            ->assertJson(['exists' => false]);
    }
}
