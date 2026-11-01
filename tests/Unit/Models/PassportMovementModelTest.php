<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\PassportMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PassportMovementModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_handover_detection_and_candidate_location_scopes(): void
    {
        $candidate = Candidate::factory()->create();

        $vaultMove = PassportMovement::factory()->create([
            'candidate_id' => $candidate->id,
            'to_location' => PassportMovement::LOC_RECEPTION_SAFE,
            'movement_date' => now()->subDays(2),
        ]);

        $handover = PassportMovement::factory()->create([
            'candidate_id' => $candidate->id,
            'to_location' => PassportMovement::LOC_CANDIDATE_HANDOVER,
            'movement_date' => now(),
        ]);

        $this->assertFalse($vaultMove->isHandedToCandidate());
        $this->assertTrue($handover->isHandedToCandidate());
        $this->assertSame(2, PassportMovement::forCandidate($candidate->id)->count());
        $this->assertSame(1, PassportMovement::atLocation(PassportMovement::LOC_CANDIDATE_HANDOVER)->count());
        $this->assertSame($handover->id, PassportMovement::latestFirst()->first()->id);
    }
}
