<?php

namespace App\Services;

use App\Models\CandidateProcessing;

class ProcessingTimelineService
{
    /**
     * Build ordered milestone statuses and next action recommendation for a processing record.
     *
     * @return array{progress_percent: int, next_action: string, milestones: list<array{key: string, label: string, state: string}>}
     */
    public function buildTimeline(CandidateProcessing $processing): array
    {
        $milestones = [
            [
                'key' => 'medical',
                'label' => 'Medical Screening',
                'state' => $this->mapTriState($processing->medical_status, CandidateProcessing::MED_FIT, CandidateProcessing::MED_UNFIT),
            ],
            [
                'key' => 'mol',
                'label' => 'MOL / Calling Permit',
                'state' => $this->mapTriState($processing->mol_status, CandidateProcessing::MOL_APPROVED, CandidateProcessing::MOL_REJECTED),
            ],
            [
                'key' => 'visa',
                'label' => 'Visa Endorsement',
                'state' => $this->mapVisaState($processing->visa_status),
            ],
            [
                'key' => 'labour',
                'label' => 'FEIMS Labour Clearance',
                'state' => $this->mapTriState($processing->labour_status, CandidateProcessing::LABOUR_APPROVED, CandidateProcessing::LABOUR_REJECTED),
            ],
            [
                'key' => 'deployment',
                'label' => 'Flight & Deployment',
                'state' => $this->mapDeploymentState($processing->deployment_status),
            ],
        ];

        return [
            'progress_percent' => $processing->overall_progress_percent,
            'next_action' => $this->determineNextAction($milestones),
            'milestones' => $milestones,
        ];
    }

    private function mapTriState(?string $status, string $passedValue, string $failedValue): string
    {
        return match ($status) {
            $passedValue => 'completed',
            $failedValue => 'blocked',
            default => 'pending',
        };
    }

    private function mapVisaState(?string $status): string
    {
        return match ($status) {
            CandidateProcessing::VISA_RECEIVED => 'completed',
            CandidateProcessing::VISA_APPLIED => 'in_progress',
            CandidateProcessing::VISA_REJECTED => 'blocked',
            default => 'pending',
        };
    }

    private function mapDeploymentState(?string $status): string
    {
        return match ($status) {
            CandidateProcessing::DEP_DEPARTED => 'completed',
            CandidateProcessing::DEP_TICKET_ISSUED => 'in_progress',
            CandidateProcessing::DEP_CANCELLED => 'blocked',
            default => 'pending',
        };
    }

    /**
     * @param  list<array{key: string, label: string, state: string}>  $milestones
     */
    private function determineNextAction(array $milestones): string
    {
        foreach ($milestones as $milestone) {
            if ($milestone['state'] === 'blocked') {
                return 'Resolve issue in '.$milestone['label'];
            }

            if ($milestone['state'] !== 'completed') {
                return 'Complete '.$milestone['label'];
            }
        }

        return 'Deployment Completed';
    }
}
