<?php

namespace Tests\Unit\Services;

use App\Models\CandidateProcessing;
use App\Services\ProcessingTimelineService;
use PHPUnit\Framework\TestCase;

class ProcessingTimelineServiceTest extends TestCase
{
    public function test_builds_milestone_states_and_next_action(): void
    {
        $service = new ProcessingTimelineService;

        $inProgress = new CandidateProcessing([
            'medical_status' => CandidateProcessing::MED_FIT,
            'mol_status' => CandidateProcessing::MOL_APPROVED,
            'visa_status' => CandidateProcessing::VISA_APPLIED,
            'labour_status' => CandidateProcessing::LABOUR_PENDING,
            'deployment_status' => CandidateProcessing::DEP_PENDING,
        ]);

        $timeline = $service->buildTimeline($inProgress);
        $this->assertSame(40, $timeline['progress_percent']);
        $this->assertSame('Complete Visa Endorsement', $timeline['next_action']);
        $this->assertSame('in_progress', $timeline['milestones'][2]['state']);

        $blocked = new CandidateProcessing([
            'medical_status' => CandidateProcessing::MED_UNFIT,
            'mol_status' => CandidateProcessing::MOL_PENDING,
            'visa_status' => CandidateProcessing::VISA_PENDING,
            'labour_status' => CandidateProcessing::LABOUR_PENDING,
            'deployment_status' => CandidateProcessing::DEP_PENDING,
        ]);

        $blockedTimeline = $service->buildTimeline($blocked);
        $this->assertSame('Resolve issue in Medical Screening', $blockedTimeline['next_action']);
    }
}
