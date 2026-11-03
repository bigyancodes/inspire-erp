<?php

namespace Tests\Unit\Models;

use App\Models\CandidateProcessing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateProcessingModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_stage_label_progress_and_scopes(): void
    {
        $pending = CandidateProcessing::factory()->create([
            'current_stage' => CandidateProcessing::STAGE_MEDICAL,
            'medical_status' => CandidateProcessing::MED_PENDING,
            'mol_status' => CandidateProcessing::MOL_PENDING,
            'visa_status' => CandidateProcessing::VISA_PENDING,
            'labour_status' => CandidateProcessing::LABOUR_PENDING,
            'deployment_status' => CandidateProcessing::DEP_PENDING,
        ]);

        $departed = CandidateProcessing::factory()->create([
            'current_stage' => CandidateProcessing::STAGE_COMPLETED,
            'medical_status' => CandidateProcessing::MED_FIT,
            'mol_status' => CandidateProcessing::MOL_APPROVED,
            'visa_status' => CandidateProcessing::VISA_RECEIVED,
            'labour_status' => CandidateProcessing::LABOUR_APPROVED,
            'deployment_status' => CandidateProcessing::DEP_DEPARTED,
        ]);

        $this->assertSame('Medical Screening', $pending->stageLabel());
        $this->assertSame(0, $pending->overall_progress_percent);
        $this->assertSame(100, $departed->overall_progress_percent);
        $this->assertSame(1, CandidateProcessing::atStage(CandidateProcessing::STAGE_MEDICAL)->count());
        $this->assertSame(1, CandidateProcessing::departed()->count());
        $this->assertSame(1, CandidateProcessing::pendingMedical()->count());
    }
}
