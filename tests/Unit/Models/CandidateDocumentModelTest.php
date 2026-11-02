<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateDocumentModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_status_helpers_and_scopes(): void
    {
        $candidate = Candidate::factory()->create();

        $verified = CandidateDocument::factory()->create([
            'candidate_id' => $candidate->id,
            'is_current' => true,
            'verification_status' => CandidateDocument::STATUS_VERIFIED,
            'expiry_date' => now()->addDays(15),
        ]);

        $rejected = CandidateDocument::factory()->create([
            'candidate_id' => $candidate->id,
            'is_current' => true,
            'verification_status' => CandidateDocument::STATUS_REJECTED,
            'expiry_date' => now()->addDays(90),
        ]);

        $this->assertTrue($verified->isVerified());
        $this->assertFalse($verified->isPending());
        $this->assertTrue($rejected->isRejected());
        $this->assertSame(2, CandidateDocument::forCandidate($candidate->id)->count());
        $this->assertSame(1, CandidateDocument::expiringWithin(30)->count());
    }
}
