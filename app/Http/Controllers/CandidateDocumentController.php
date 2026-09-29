<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CandidateDocumentController extends Controller
{
    /**
     * Display candidate's document manager & compliance checklist.
     */
    public function index(Candidate $candidate): View
    {
        $candidate->load(['demand', 'demandJob', 'pro']);

        $compliance = $candidate->getComplianceSummary();

        $activeTypes = DocumentType::where('status', 'active')
            ->orderBy('is_required', 'desc')
            ->orderBy('name')
            ->get();

        $allCurrentDocuments = $candidate->currentDocuments()
            ->with(['documentType', 'uploader', 'verifier'])
            ->orderBy('id')
            ->get();
        $currentDocuments = $allCurrentDocuments
            ->keyBy('document_type_id');

        // Historical / superseded document versions
        $previousVersions = $candidate->documents()
            ->where('is_current', false)
            ->with(['documentType', 'uploader', 'verifier'])
            ->latest('version')
            ->get()
            ->groupBy('document_type_id');

        return view('candidates.documents.index', compact(
            'candidate',
            'compliance',
            'activeTypes',
            'currentDocuments',
            'allCurrentDocuments',
            'previousVersions'
        ));
    }

    /**
     * Upload a new candidate document (or upload a new version).
     */
    public function store(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpload();

        $docType = DocumentType::findOrFail($request->input('document_type_id'));

        // Parse allowed extensions
        $allowedExts = array_map('trim', explode(',', strtolower($docType->allowed_extensions ?? 'pdf,jpg,jpeg,png')));
        $maxKb = ($docType->max_file_size_mb ?: 10) * 1024;

        $request->validate([
            'document_type_id' => ['required', 'exists:document_types,id'],
            'document_file' => [
                'required',
                'file',
                'max:'.$maxKb,
                function ($attribute, $value, $fail) use ($allowedExts) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (! in_array($ext, $allowedExts)) {
                        $fail('The document file must be one of the allowed formats: '.strtoupper(implode(', ', $allowedExts)).'.');
                    }
                },
            ],
            'expiry_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $file = $request->file('document_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';
        $fileSize = $file->getSize();

        // Check if there is an existing current document for this document type
        $existingDoc = CandidateDocument::where('candidate_id', $candidate->id)
            ->where('document_type_id', $docType->id)
            ->where('is_current', true)
            ->first();

        $version = $existingDoc ? ((int) $existingDoc->version + 1) : 1;

        // Archive previous current version
        if ($existingDoc) {
            $existingDoc->update(['is_current' => false]);
        }

        // Store to private storage disk
        $safeTypeSlug = Str::slug($docType->code ?: $docType->name);
        $storageFileName = "doc_{$candidate->id}_{$safeTypeSlug}_v{$version}_".time().".{$extension}";
        $storageDir = "candidate_documents/{$candidate->id}";

        $storedPath = Storage::disk('local')->putFileAs($storageDir, $file, $storageFileName);

        CandidateDocument::create([
            'candidate_id' => $candidate->id,
            'document_type_id' => $docType->id,
            'file_name' => $storageFileName,
            'original_name' => $originalName,
            'file_path' => $storedPath,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'version' => $version,
            'is_current' => true,
            'expiry_date' => $request->expiry_date,
            'verification_status' => CandidateDocument::STATUS_PENDING,
            'notes' => $request->notes,
            'uploaded_by' => auth()->id(),
        ]);

        $msg = $version > 1
            ? "{$docType->name} (Version {$version}) uploaded successfully and queued for verification."
            : "{$docType->name} uploaded successfully and queued for verification.";

        return back()->with('success', $msg);
    }

    /**
     * Download document securely.
     */
    public function download(Candidate $candidate, CandidateDocument $document): StreamedResponse
    {
        $this->authorizeDocumentAccess($candidate, $document);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found in storage archive.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    /**
     * Preview document inline in browser (PDF or Image).
     */
    public function preview(Candidate $candidate, CandidateDocument $document): StreamedResponse
    {
        $this->authorizeDocumentAccess($candidate, $document);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found in storage archive.');
        }

        return Storage::disk('local')->response($document->file_path, $document->original_name, [
            'Content-Disposition' => 'inline; filename="'.$document->original_name.'"',
        ]);
    }

    /**
     * Verify/Approve candidate document.
     */
    public function verify(Request $request, Candidate $candidate, CandidateDocument $document): RedirectResponse
    {
        $this->authorizeVerification();
        $this->validateOwnership($candidate, $document);

        $document->update([
            'verification_status' => CandidateDocument::STATUS_VERIFIED,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', "Document {$document->documentType?->name} verified and approved.");
    }

    /**
     * Reject candidate document with mandatory reason.
     */
    public function reject(Request $request, Candidate $candidate, CandidateDocument $document): RedirectResponse
    {
        $this->authorizeVerification();
        $this->validateOwnership($candidate, $document);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $document->update([
            'verification_status' => CandidateDocument::STATUS_REJECTED,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "Document {$document->documentType?->name} marked as rejected.");
    }

    /**
     * Soft delete document and restore prior version if applicable.
     */
    public function destroy(Candidate $candidate, CandidateDocument $document): RedirectResponse
    {
        $this->authorizeVerification();
        $this->validateOwnership($candidate, $document);

        $docTypeId = $document->document_type_id;
        $isCurrent = $document->is_current;

        $document->delete();

        // If the deleted document was the current version, restore the most recent previous version
        if ($isCurrent) {
            $priorDoc = CandidateDocument::where('candidate_id', $candidate->id)
                ->where('document_type_id', $docTypeId)
                ->latest('version')
                ->first();

            if ($priorDoc) {
                $priorDoc->update(['is_current' => true]);
            }
        }

        return back()->with('success', 'Document record removed successfully.');
    }

    /**
     * Authorize upload permission.
     */
    protected function authorizeUpload(): void
    {
        if (! auth()->user()->hasRole(['superuser', 'head', 'documentation', 'pro', 'reception'])) {
            abort(403, 'Unauthorized. Uploading candidate documents requires operational staff role.');
        }
    }

    /**
     * Authorize verification permission.
     */
    protected function authorizeVerification(): void
    {
        if (! auth()->user()->hasRole(['superuser', 'head', 'documentation'])) {
            abort(403, 'Unauthorized. Document verification is strictly reserved for Documentation Specialists, Head, and Superuser.');
        }
    }

    /**
     * Ensure candidate owns document.
     */
    protected function validateOwnership(Candidate $candidate, CandidateDocument $document): void
    {
        if ($document->candidate_id !== $candidate->id) {
            abort(404, 'Document does not belong to the specified candidate.');
        }
    }

    /**
     * Authorize file download or preview.
     */
    protected function authorizeDocumentAccess(Candidate $candidate, CandidateDocument $document): void
    {
        $this->validateOwnership($candidate, $document);

        // All authenticated staff with standard roles can view documents
        if (! auth()->user()->hasRole(['superuser', 'head', 'documentation', 'pro', 'reception', 'account'])) {
            abort(403, 'Unauthorized. Document access requires active staff authentication.');
        }
    }

    /**
     * Store a batch of auto-classified documents from Smart Dossier Scanner.
     */
    public function batchStore(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpload();

        $validated = $request->validate([
            'dossier_documents' => ['required', 'array', 'min:1'],
            'dossier_documents.*.temp_id' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+\.(?:pdf|jpe?g|png|webp)$/i'],
            'dossier_documents.*.session_token' => ['required', 'string', 'regex:/^[A-Za-z0-9-]+$/'],
            'dossier_documents.*.document_type_id' => ['required', 'exists:document_types,id'],
            'candidate_fields' => ['sometimes', 'array:first_name,middle_name,last_name,passport_number,date_of_birth,gender,passport_issue_date,passport_expiry_date,passport_issue_place,phone,email,district,province,address,medical_status,experience_details'],
            'candidate_fields.first_name' => ['nullable', 'string', 'max:100'],
            'candidate_fields.middle_name' => ['nullable', 'string', 'max:100'],
            'candidate_fields.last_name' => ['nullable', 'string', 'max:100'],
            'candidate_fields.passport_number' => ['nullable', 'string', 'max:30'],
            'candidate_fields.date_of_birth' => ['nullable', 'date'],
            'candidate_fields.gender' => ['nullable', 'in:male,female,other'],
            'candidate_fields.passport_issue_date' => ['nullable', 'date'],
            'candidate_fields.passport_expiry_date' => ['nullable', 'date'],
            'candidate_fields.passport_issue_place' => ['nullable', 'string', 'max:100'],
            'candidate_fields.phone' => ['nullable', 'string', 'max:30'],
            'candidate_fields.email' => ['nullable', 'email', 'max:150'],
            'candidate_fields.district' => ['nullable', 'string', 'max:100'],
            'candidate_fields.province' => ['nullable', 'string', 'max:100'],
            'candidate_fields.address' => ['nullable', 'string', 'max:500'],
            'candidate_fields.medical_status' => ['nullable', 'in:pending,fit,unfit'],
            'candidate_fields.experience_details' => ['nullable', 'string', 'max:1000'],
        ]);

        $candidateFields = $validated['candidate_fields'] ?? [];
        if (! empty($candidateFields['passport_number']) && $candidate->passport_number
            && strcasecmp($candidateFields['passport_number'], $candidate->passport_number) !== 0) {
            return back()->withErrors(['candidate_fields.passport_number' => 'The scanned passport belongs to a different candidate.'])->withInput();
        }

        $filedCount = 0;
        $sessionToken = null;
        $nextVersionByType = [];

        foreach ($request->input('dossier_documents') as $docIndex => $docData) {
            $tempId = $docData['temp_id'];
            $sessionToken = $docData['session_token'];
            $docTypeId = $docData['document_type_id'];
            $origName = $docData['original_name'] ?? 'document.pdf';
            $expiryDate = ! empty($docData['expiry_date']) ? $docData['expiry_date'] : null;

            $tempRelativePath = "temp_dossiers/{$sessionToken}/{$tempId}";
            if (! Storage::disk('local')->exists($tempRelativePath)) {
                continue;
            }

            $docType = DocumentType::findOrFail($docTypeId);

            $version = $nextVersionByType[$docType->id]
                ?? ((int) CandidateDocument::where('candidate_id', $candidate->id)
                    ->where('document_type_id', $docType->id)->max('version') + 1);

            $ext = strtolower(pathinfo($tempId, PATHINFO_EXTENSION) ?: 'pdf');
            $safeTypeSlug = Str::slug($docType->code ?: $docType->name);
            $storageFileName = "doc_{$candidate->id}_{$safeTypeSlug}_v{$version}_".time()."_{$docIndex}.{$ext}";
            $targetDir = "candidate_documents/{$candidate->id}";
            $targetPath = "{$targetDir}/{$storageFileName}";

            Storage::disk('local')->makeDirectory($targetDir);
            if (! Storage::disk('local')->copy($tempRelativePath, $targetPath)) {
                continue;
            }

            if (! isset($nextVersionByType[$docType->id])) {
                CandidateDocument::where('candidate_id', $candidate->id)
                    ->where('document_type_id', $docType->id)
                    ->where('is_current', true)
                    ->update(['is_current' => false]);
            }
            $nextVersionByType[$docType->id] = $version + 1;

            $fileSize = Storage::disk('local')->size($targetPath);
            $mimeType = Storage::disk('local')->mimeType($targetPath) ?: 'application/octet-stream';

            CandidateDocument::create([
                'candidate_id' => $candidate->id,
                'document_type_id' => $docType->id,
                'file_name' => $storageFileName,
                'original_name' => $origName,
                'file_path' => $targetPath,
                'file_size' => $fileSize,
                'mime_type' => $mimeType,
                'version' => $version,
                'is_current' => true,
                'expiry_date' => $expiryDate,
                'verification_status' => CandidateDocument::STATUS_PENDING,
                'uploaded_by' => auth()->id(),
                'notes' => 'Batch uploaded & auto-classified via AI Smart Dossier.',
            ]);

            $filedCount++;
        }

        if ($filedCount > 0) {
            foreach ($candidateFields as $field => $value) {
                if ($value !== null && $value !== '' && ($candidate->{$field} === null || $candidate->{$field} === ''
                    || ($field === 'medical_status' && $candidate->{$field} === Candidate::MEDICAL_PENDING))) {
                    $candidate->{$field} = $value;
                }
            }
            $candidate->save();
        }

        if (! empty($sessionToken)) {
            Storage::disk('local')->deleteDirectory("temp_dossiers/{$sessionToken}");
        }

        return back()->with('success', "{$filedCount} documents were automatically classified and filed into {$candidate->full_name}'s vault.");
    }
}
