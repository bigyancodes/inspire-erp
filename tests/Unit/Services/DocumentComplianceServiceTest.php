<?php

namespace Tests\Unit\Services;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use App\Services\DocumentComplianceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentComplianceServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_evaluates_verified_pending_rejected_and_missing_required_documents(): void
    {
        DocumentType::query()->delete();

        $passport = DocumentType::factory()->create(['code' => 'passport', 'is_required' => true, 'status' => 'active']);
        $photo = DocumentType::factory()->create(['code' => 'photo', 'is_required' => true, 'status' => 'active']);
        $police = DocumentType::factory()->create(['code' => 'police', 'is_required' => true, 'status' => 'active']);
        $candidate = Candidate::factory()->create();

        CandidateDocument::factory()->create([
            'candidate_id' => $candidate->id,
            'document_type_id' => $passport->id,
            'is_current' => true,
            'verification_status' => CandidateDocument::STATUS_VERIFIED,
        ]);

        CandidateDocument::factory()->create([
            'candidate_id' => $candidate->id,
            'document_type_id' => $photo->id,
            'is_current' => true,
            'verification_status' => CandidateDocument::STATUS_REJECTED,
        ]);

        $service = new DocumentComplianceService;
        $summary = $service->evaluate($candidate);

        $this->assertSame(3, $summary['required_total']);
        $this->assertSame(1, $summary['verified_count']);
        $this->assertSame(1, $summary['rejected_count']);
        $this->assertSame(['police'], $summary['missing_codes']);
        $this->assertSame(33, $summary['percentage']);
        $this->assertFalse($summary['is_ready']);
    }
}
