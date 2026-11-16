<?php

namespace Tests\Unit\Policies;

use App\Models\CandidateDocument;
use App\Models\User;
use App\Policies\CandidateDocumentPolicy;
use PHPUnit\Framework\TestCase;

class CandidateDocumentPolicyTest extends TestCase
{
    public function test_upload_verification_and_delete_permissions(): void
    {
        $policy = new CandidateDocumentPolicy;
        $document = new CandidateDocument;

        $docs = new User(['role' => User::ROLE_DOCUMENTATION, 'status' => 'active']);
        $reception = new User(['role' => User::ROLE_RECEPTION, 'status' => 'active']);
        $account = new User(['role' => User::ROLE_ACCOUNT, 'status' => 'active']);
        $head = new User(['role' => User::ROLE_HEAD, 'status' => 'active']);

        $this->assertTrue($policy->upload($reception));
        $this->assertFalse($policy->upload($account));
        $this->assertTrue($policy->verify($docs, $document));
        $this->assertFalse($policy->verify($reception, $document));
        $this->assertFalse($policy->delete($docs, $document));
        $this->assertTrue($policy->delete($head, $document));
    }
}
