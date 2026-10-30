<?php

namespace Tests\Unit\Enums;

use App\Enums\ProcessingStage;
use App\Models\CandidateProcessing;
use PHPUnit\Framework\TestCase;

class ProcessingStageTest extends TestCase
{
    public function test_enum_values_match_candidate_processing_stages(): void
    {
        $this->assertSame(array_keys(CandidateProcessing::STAGES), ProcessingStage::values());
        $this->assertSame(CandidateProcessing::STAGES, ProcessingStage::options());
    }

    public function test_stage_progression_sequence_and_progress_percent(): void
    {
        $this->assertSame(1, ProcessingStage::Medical->stepNumber());
        $this->assertSame(0, ProcessingStage::Medical->progressPercent());
        $this->assertSame(ProcessingStage::Mol, ProcessingStage::Medical->next());

        $this->assertSame(ProcessingStage::Visa, ProcessingStage::Mol->next());
        $this->assertSame(ProcessingStage::Labour, ProcessingStage::Visa->next());
        $this->assertSame(ProcessingStage::Deployment, ProcessingStage::Labour->next());
        $this->assertSame(ProcessingStage::Completed, ProcessingStage::Deployment->next());

        $this->assertSame(6, ProcessingStage::Completed->stepNumber());
        $this->assertSame(100, ProcessingStage::Completed->progressPercent());
        $this->assertNull(ProcessingStage::Completed->next());
    }
}
