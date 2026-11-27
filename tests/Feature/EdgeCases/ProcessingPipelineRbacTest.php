<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessingPipelineRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_processing_stage_mutations_are_restricted_to_documentation_and_management(): void
    {
        $candidate = Candidate::factory()->create();

        $reception = User::factory()->reception()->create();
        $account = User::factory()->account()->create();
        $pro = User::factory()->pro()->create();
        $docs = User::factory()->documentation()->create();

        $this->actingAs($reception)->post(route('processing.medical', $candidate), [])->assertForbidden();
        $this->actingAs($account)->post(route('processing.mol', $candidate), [])->assertForbidden();
        $this->actingAs($pro)->post(route('processing.visa', $candidate), [])->assertForbidden();

        $this->actingAs($docs)->get(route('processing.show', $candidate))->assertOk();
    }
}
