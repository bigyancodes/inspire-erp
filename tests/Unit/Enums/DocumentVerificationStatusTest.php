<?php

namespace Tests\Unit\Enums;

use App\Enums\DocumentVerificationStatus;
use App\Models\CandidateDocument;
use PHPUnit\Framework\TestCase;

class DocumentVerificationStatusTest extends TestCase
{
    public function test_enum_values_match_candidate_document_statuses(): void
    {
        $this->assertSame(array_keys(CandidateDocument::STATUSES), DocumentVerificationStatus::values());
        $this->assertCount(3, DocumentVerificationStatus::options());
    }

    public function test_needs_attention_helper(): void
    {
        $this->assertTrue(DocumentVerificationStatus::Pending->needsAttention());
        $this->assertTrue(DocumentVerificationStatus::Rejected->needsAttention());
        $this->assertFalse(DocumentVerificationStatus::Verified->needsAttention());
    }

    public function test_labels_and_badge_classes(): void
    {
        foreach (DocumentVerificationStatus::cases() as $status) {
            $this->assertNotEmpty($status->label());
            $this->assertNotEmpty($status->badgeClasses());
        }
    }
}
