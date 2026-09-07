<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidateDocumentTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $headUser;

    protected User $docUser;

    protected User $receptionist;

    protected User $accountant;

    protected Candidate $candidate;

    protected DocumentType $passportType;

    protected DocumentType $policeType;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $this->headUser = User::factory()->create([
            'role' => User::ROLE_HEAD,
            'status' => 'active',
        ]);

        $this->docUser = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNT,
            'status' => 'active',
        ]);

        $this->candidate = Candidate::factory()->create([
            'first_name' => 'Bikash',
            'last_name' => 'Thapa',
            'passport_number' => 'PA9988776',
        ]);

        $this->passportType = DocumentType::factory()->create([
            'name' => 'Original Passport',
            'code' => 'passport',
            'is_required' => true,
            'has_expiry' => true,
            'max_file_size_mb' => 5,
            'allowed_extensions' => 'pdf,jpg,png',
            'status' => 'active',
        ]);

        $this->policeType = DocumentType::factory()->create([
            'name' => 'Police Clearance Certificate',
            'code' => 'police_report',
            'is_required' => true,
            'has_expiry' => true,
            'max_file_size_mb' => 5,
            'allowed_extensions' => 'pdf,jpg,png',
            'status' => 'active',
        ]);
    }

    public function test_authorized_staff_can_view_candidate_documents_index(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('candidates.documents.index', $this->candidate));

        $response->assertOk();
        $response->assertViewIs('candidates.documents.index');
        $response->assertSee('Candidate Document Vault');
        $response->assertSee($this->candidate->full_name);
    }

    public function test_authorized_staff_can_upload_document_file_to_private_storage(): void
    {
        $file = UploadedFile::fake()->create('my_passport.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->receptionist)->post(route('candidates.documents.store', $this->candidate), [
            'document_type_id' => $this->passportType->id,
            'document_file' => $file,
            'expiry_date' => '2030-05-15',
            'notes' => 'Original scan verified with physical booklet.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'original_name' => 'my_passport.pdf',
            'version' => 1,
            'is_current' => true,
            'verification_status' => CandidateDocument::STATUS_PENDING,
            'uploaded_by' => $this->receptionist->id,
        ]);

        $doc = CandidateDocument::where('candidate_id', $this->candidate->id)->first();
        $this->assertNotNull($doc);
        Storage::disk('local')->assertExists($doc->file_path);
    }

    public function test_upload_validates_file_extension_against_document_type(): void
    {
        // docx is not allowed for passportType (allowed: pdf,jpg,png)
        $file = UploadedFile::fake()->create('test.docx', 200);

        $response = $this->actingAs($this->receptionist)->post(route('candidates.documents.store', $this->candidate), [
            'document_type_id' => $this->passportType->id,
            'document_file' => $file,
        ]);

        $response->assertSessionHasErrors('document_file');
    }

    public function test_upload_validates_file_size_against_document_type(): void
    {
        // passportType max size is 5MB. 6000KB is > 5MB.
        $file = UploadedFile::fake()->create('large.pdf', 6000, 'application/pdf');

        $response = $this->actingAs($this->receptionist)->post(route('candidates.documents.store', $this->candidate), [
            'document_type_id' => $this->passportType->id,
            'document_file' => $file,
        ]);

        $response->assertSessionHasErrors('document_file');
    }

    public function test_uploading_new_file_for_same_type_increments_version_and_sets_previous_as_not_current(): void
    {
        // First upload v1
        $file1 = UploadedFile::fake()->create('passport_v1.pdf', 300, 'application/pdf');
        $this->actingAs($this->receptionist)->post(route('candidates.documents.store', $this->candidate), [
            'document_type_id' => $this->passportType->id,
            'document_file' => $file1,
            'expiry_date' => '2030-01-01',
        ]);

        $docV1 = CandidateDocument::where('candidate_id', $this->candidate->id)->where('version', 1)->first();
        $this->assertTrue($docV1->is_current);

        // Upload replacement v2
        $file2 = UploadedFile::fake()->create('passport_v2.pdf', 350, 'application/pdf');
        $this->actingAs($this->docUser)->post(route('candidates.documents.store', $this->candidate), [
            'document_type_id' => $this->passportType->id,
            'document_file' => $file2,
            'expiry_date' => '2030-01-01',
        ]);

        $docV1->refresh();
        $this->assertFalse($docV1->is_current);

        $docV2 = CandidateDocument::where('candidate_id', $this->candidate->id)->where('version', 2)->first();
        $this->assertNotNull($docV2);
        $this->assertTrue($docV2->is_current);
        $this->assertEquals('passport_v2.pdf', $docV2->original_name);
    }

    public function test_documentation_officer_can_verify_document(): void
    {
        $doc = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'verification_status' => CandidateDocument::STATUS_PENDING,
        ]);

        $response = $this->actingAs($this->docUser)->post(route('candidates.documents.verify', [$this->candidate, $doc]));

        $response->assertRedirect();
        $this->assertDatabaseHas('candidate_documents', [
            'id' => $doc->id,
            'verification_status' => CandidateDocument::STATUS_VERIFIED,
            'verified_by' => $this->docUser->id,
        ]);
    }

    public function test_documentation_officer_can_reject_document_with_reason(): void
    {
        $doc = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'verification_status' => CandidateDocument::STATUS_PENDING,
        ]);

        $response = $this->actingAs($this->docUser)->post(route('candidates.documents.reject', [$this->candidate, $doc]), [
            'rejection_reason' => 'Passport scan corners are cropped and date of birth is unreadable.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('candidate_documents', [
            'id' => $doc->id,
            'verification_status' => CandidateDocument::STATUS_REJECTED,
            'verified_by' => $this->docUser->id,
            'rejection_reason' => 'Passport scan corners are cropped and date of birth is unreadable.',
        ]);
    }

    public function test_rejection_fails_without_rejection_reason(): void
    {
        $doc = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
        ]);

        $response = $this->actingAs($this->docUser)->post(route('candidates.documents.reject', [$this->candidate, $doc]), [
            'rejection_reason' => '',
        ]);

        $response->assertSessionHasErrors('rejection_reason');
    }

    public function test_unauthorized_roles_cannot_verify_or_reject_documents(): void
    {
        $doc = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
        ]);

        // Receptionist cannot verify
        $receptionVerify = $this->actingAs($this->receptionist)->post(route('candidates.documents.verify', [$this->candidate, $doc]));
        $receptionVerify->assertForbidden();

        // Accountant cannot reject
        $accountReject = $this->actingAs($this->accountant)->post(route('candidates.documents.reject', [$this->candidate, $doc]), [
            'rejection_reason' => 'Reason',
        ]);
        $accountReject->assertForbidden();
    }

    public function test_authenticated_staff_can_download_and_preview_document(): void
    {
        $filePath = 'candidate_documents/'.$this->candidate->id.'/test_file.pdf';
        Storage::disk('local')->put($filePath, '%PDF-1.4 Mock Document Content');

        $doc = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'file_path' => $filePath,
            'original_name' => 'passport_download.pdf',
            'mime_type' => 'application/pdf',
        ]);

        // Download
        $downloadRes = $this->actingAs($this->receptionist)->get(route('candidates.documents.download', [$this->candidate, $doc]));
        $downloadRes->assertOk();
        $this->assertTrue(str_contains($downloadRes->headers->get('content-disposition'), 'attachment'));

        // Preview
        $previewRes = $this->actingAs($this->docUser)->get(route('candidates.documents.preview', [$this->candidate, $doc]));
        $previewRes->assertOk();
        $this->assertTrue(str_contains($previewRes->headers->get('content-disposition'), 'inline'));
    }

    public function test_unauthenticated_guest_cannot_download_or_preview_document(): void
    {
        $doc = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
        ]);

        $this->get(route('candidates.documents.download', [$this->candidate, $doc]))
            ->assertRedirect(route('login'));

        $this->get(route('candidates.documents.preview', [$this->candidate, $doc]))
            ->assertRedirect(route('login'));
    }

    public function test_compliance_summary_calculates_correct_progress_and_percentages(): void
    {
        // 2 required document types: passportType and policeType
        // Candidate has 0 uploaded
        $summary1 = $this->candidate->getComplianceSummary();
        $this->assertEquals(0, $summary1['percentage']);
        $this->assertFalse($summary1['is_compliant']);

        // Verify passport
        CandidateDocument::factory()->verified()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'is_current' => true,
        ]);

        $summary2 = $this->candidate->getComplianceSummary();
        $this->assertEquals(50, $summary2['percentage']);
        $this->assertFalse($summary2['is_compliant']);

        // Verify police report
        CandidateDocument::factory()->verified()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->policeType->id,
            'is_current' => true,
        ]);

        $summary3 = $this->candidate->getComplianceSummary();
        $this->assertEquals(100, $summary3['percentage']);
        $this->assertTrue($summary3['is_compliant']);
    }

    public function test_documentation_officer_can_view_central_verification_queue(): void
    {
        CandidateDocument::factory()->pending()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'is_current' => true,
        ]);

        $response = $this->actingAs($this->docUser)->get(route('documents.queue'));

        $response->assertOk();
        $response->assertViewIs('documentation.queue');
        $response->assertSee('Document Verification Queue');
        $response->assertSee($this->candidate->full_name);
    }

    public function test_deleting_current_document_restores_prior_version(): void
    {
        $v1 = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'version' => 1,
            'is_current' => false,
        ]);

        $v2 = CandidateDocument::factory()->create([
            'candidate_id' => $this->candidate->id,
            'document_type_id' => $this->passportType->id,
            'version' => 2,
            'is_current' => true,
        ]);

        $response = $this->actingAs($this->docUser)->delete(route('candidates.documents.destroy', [$this->candidate, $v2]));

        $response->assertRedirect();
        $this->assertSoftDeleted('candidate_documents', ['id' => $v2->id]);

        $v1->refresh();
        $this->assertTrue($v1->is_current);
    }
}
