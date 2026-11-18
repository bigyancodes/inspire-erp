<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;

class DocumentComplianceService
{
    /**
     * Evaluate required document compliance for a candidate.
     *
     * @return array{required_total: int, verified_count: int, pending_count: int, rejected_count: int, missing_codes: list<string>, percentage: int, is_ready: bool}
     */
    public function evaluate(Candidate $candidate): array
    {
        $requiredTypes = DocumentType::active()->required()->orderBy('name')->get();
        $currentDocs = $candidate->currentDocuments()->get()->keyBy('document_type_id');

        $verified = 0;
        $pending = 0;
        $rejected = 0;
        $missingCodes = [];

        foreach ($requiredTypes as $type) {
            $doc = $currentDocs->get($type->id);

            if ($doc === null) {
                $missingCodes[] = $type->code;

                continue;
            }

            if ($doc->verification_status === CandidateDocument::STATUS_VERIFIED) {
                $verified++;
            } elseif ($doc->verification_status === CandidateDocument::STATUS_REJECTED) {
                $rejected++;
            } else {
                $pending++;
            }
        }

        $total = $requiredTypes->count();
        $percentage = $total > 0 ? (int) round(($verified / $total) * 100) : 100;

        return [
            'required_total' => $total,
            'verified_count' => $verified,
            'pending_count' => $pending,
            'rejected_count' => $rejected,
            'missing_codes' => $missingCodes,
            'percentage' => $percentage,
            'is_ready' => $total > 0 && $verified === $total,
        ];
    }
}
