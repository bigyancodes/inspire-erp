<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CandidateController extends Controller
{
    /**
     * Display candidate directory with filters and stats.
     */
    public function index(Request $request): View
    {
        $query = Candidate::with(['demand.company', 'demandJob', 'pro', 'creator'])
            ->latest();

        $query->filter($request->only([
            'q',
            'status',
            'medical_status',
            'experience_type',
            'demand_id',
            'pro_id',
        ]));

        $candidates = $query->paginate(15)->withQueryString();

        // High-level lifecycle counts for summary cards
        $stats = [
            'total' => Candidate::count(),
            'registered' => Candidate::where('status', Candidate::STATUS_REGISTERED)->count(),
            'in_process' => Candidate::whereIn('status', [
                Candidate::STATUS_SHORTLISTED,
                Candidate::STATUS_INTERVIEW,
                Candidate::STATUS_SELECTED,
            ])->count(),
            'visa_stage' => Candidate::whereIn('status', [
                Candidate::STATUS_VISA_APPLIED,
                Candidate::STATUS_VISA_RECEIVED,
            ])->count(),
            'deployed' => Candidate::where('status', Candidate::STATUS_DEPLOYED)->count(),
        ];

        $demands = Demand::where('status', Demand::STATUS_ACTIVE)->orderBy('lot_number')->get();
        $pros = User::where('role', User::ROLE_PRO)->where('status', 'active')->orderBy('name')->get();

        return view('candidates.index', compact('candidates', 'stats', 'demands', 'pros'));
    }

    /**
     * Show registration form for a new candidate.
     */
    public function create(): View
    {
        $this->authorizeRegistration();

        $demands = Demand::with(['company', 'demandJobs' => fn ($q) => $q->where('status', 'active')])
            ->where('status', Demand::STATUS_ACTIVE)
            ->orderBy('lot_number')
            ->get();

        $pros = User::where('role', User::ROLE_PRO)->where('status', 'active')->orderBy('name')->get();

        return view('candidates.create', compact('demands', 'pros'));
    }

    /**
     * Store newly registered candidate.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeRegistration();

        // Normalize passport number prior to validation
        if ($request->filled('passport_number')) {
            $request->merge([
                'passport_number' => strtoupper(trim((string) $request->passport_number)),
            ]);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'passport_number' => ['required', 'string', 'max:30', 'unique:candidates,passport_number'],
            'passport_issue_date' => ['nullable', 'date'],
            'passport_expiry_date' => ['nullable', 'date', 'after_or_equal:passport_issue_date'],
            'passport_issue_place' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'alt_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'district' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'experience_type' => ['required', 'in:fresher,returnee'],
            'experience_details' => ['nullable', 'string', 'max:1000'],
            'medical_status' => ['required', 'in:pending,fit,unfit'],
            'status' => ['required', 'in:'.implode(',', array_keys(Candidate::STATUSES))],
            'demand_id' => ['nullable', 'exists:demands,id'],
            'demand_job_id' => ['nullable', 'exists:demand_jobs,id'],
            'pro_id' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'passport_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $passportFile = $request->file('passport_document');
        unset($validated['passport_document']);

        $validated['created_by'] = auth()->id();

        $candidate = Candidate::create($validated);

        // Auto-attach passport document if uploaded during registration
        if ($passportFile) {
            $passportDocType = DocumentType::where('code', 'passport')->first();
            if ($passportDocType) {
                $ext = strtolower($passportFile->getClientOriginalExtension());
                $origName = $passportFile->getClientOriginalName();
                $mime = $passportFile->getMimeType() ?: 'application/octet-stream';
                $size = $passportFile->getSize();
                $storageFileName = "doc_{$candidate->id}_passport_v1_".time().".{$ext}";
                $storageDir = "candidate_documents/{$candidate->id}";
                $storedPath = Storage::disk('local')->putFileAs($storageDir, $passportFile, $storageFileName);

                CandidateDocument::create([
                    'candidate_id' => $candidate->id,
                    'document_type_id' => $passportDocType->id,
                    'file_name' => $storageFileName,
                    'original_name' => $origName,
                    'file_path' => $storedPath,
                    'file_size' => $size,
                    'mime_type' => $mime,
                    'version' => 1,
                    'is_current' => true,
                    'expiry_date' => $candidate->passport_expiry_date,
                    'verification_status' => CandidateDocument::STATUS_PENDING,
                    'uploaded_by' => auth()->id(),
                    'notes' => 'Auto-attached via Smart Document Scanner during candidate registration.',
                ]);
            }
        }

        AuditLog::record(
            'candidate.created',
            "Candidate registered: {$candidate->full_name} ({$candidate->candidate_code})",
            $candidate,
            null,
            $candidate->toArray()
        );

        return redirect()->route('candidates.show', $candidate)
            ->with('success', "Candidate {$candidate->full_name} ({$candidate->candidate_code}) registered successfully.");
    }

    /**
     * Display detailed candidate profile dossier.
     */
    public function show(Candidate $candidate): View
    {
        $candidate->load(['demand.company', 'demandJob.category', 'pro', 'creator']);

        $demands = Demand::with(['company', 'demandJobs' => fn ($q) => $q->where('status', 'active')])
            ->where('status', Demand::STATUS_ACTIVE)
            ->orderBy('lot_number')
            ->get();

        $pros = User::where('role', User::ROLE_PRO)->where('status', 'active')->orderBy('name')->get();

        return view('candidates.show', compact('candidate', 'demands', 'pros'));
    }

    /**
     * Show edit form for existing candidate.
     */
    public function edit(Candidate $candidate): View
    {
        $this->authorizeRegistration();

        $demands = Demand::with(['company', 'demandJobs' => fn ($q) => $q->where('status', 'active')])
            ->where('status', Demand::STATUS_ACTIVE)
            ->orderBy('lot_number')
            ->get();

        $pros = User::where('role', User::ROLE_PRO)->where('status', 'active')->orderBy('name')->get();

        return view('candidates.edit', compact('candidate', 'demands', 'pros'));
    }

    /**
     * Update candidate profile.
     */
    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeRegistration();

        if ($request->filled('passport_number')) {
            $request->merge([
                'passport_number' => strtoupper(trim((string) $request->passport_number)),
            ]);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'passport_number' => ['required', 'string', 'max:30', Rule::unique('candidates', 'passport_number')->ignore($candidate->id)],
            'passport_issue_date' => ['nullable', 'date'],
            'passport_expiry_date' => ['nullable', 'date', 'after_or_equal:passport_issue_date'],
            'passport_issue_place' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'alt_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'district' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'experience_type' => ['required', 'in:fresher,returnee'],
            'experience_details' => ['nullable', 'string', 'max:1000'],
            'medical_status' => ['required', 'in:pending,fit,unfit'],
            'status' => ['required', 'in:'.implode(',', array_keys(Candidate::STATUSES))],
            'demand_id' => ['nullable', 'exists:demands,id'],
            'demand_job_id' => ['nullable', 'exists:demand_jobs,id'],
            'pro_id' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldValues = $candidate->only(array_keys($validated));
        $candidate->update($validated);
        $newValues = $candidate->getChanges();

        AuditLog::record(
            'candidate.updated',
            "Candidate profile updated: {$candidate->full_name} ({$candidate->candidate_code})",
            $candidate,
            $oldValues,
            $newValues
        );

        return redirect()->route('candidates.show', $candidate)
            ->with('success', "Candidate {$candidate->full_name} updated successfully.");
    }

    /**
     * Remove candidate (soft delete). Restricted to Head or Superuser.
     */
    public function destroy(Candidate $candidate): RedirectResponse
    {
        if (! auth()->user()->hasRole(['superuser', 'head'])) {
            abort(403, 'Unauthorized. Deleting candidate records requires Superuser or Head authority.');
        }

        $name = $candidate->full_name;
        AuditLog::record(
            'candidate.deleted',
            "Candidate {$name} ({$candidate->candidate_code}) moved to trash (soft delete)",
            $candidate
        );
        $candidate->delete();

        return redirect()->route('candidates.index')
            ->with('success', "Candidate {$name} deleted successfully.");
    }

    /**
     * Check passport number duplicate in real-time (AJAX).
     */
    public function checkPassport(Request $request): JsonResponse
    {
        $passport = strtoupper(trim((string) $request->query('passport', '')));

        if (empty($passport)) {
            return response()->json(['exists' => false]);
        }

        $query = Candidate::where('passport_number', $passport);

        if ($request->filled('ignore_id')) {
            $query->where('id', '!=', $request->query('ignore_id'));
        }

        $candidate = $query->first(['id', 'candidate_code', 'first_name', 'last_name', 'passport_number', 'status', 'created_at']);

        if (! $candidate) {
            return response()->json(['exists' => false]);
        }

        return response()->json([
            'exists' => true,
            'candidate' => [
                'id' => $candidate->id,
                'code' => $candidate->candidate_code,
                'name' => $candidate->full_name,
                'passport' => $candidate->passport_number,
                'status' => ucfirst(str_replace('_', ' ', $candidate->status)),
                'registered_date' => $candidate->created_at->format('Y-m-d'),
            ],
        ]);
    }

    /**
     * Assign or transfer candidate to demand & job quota.
     */
    public function assignDemand(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeRegistration();

        $validated = $request->validate([
            'demand_id' => ['nullable', 'exists:demands,id'],
            'demand_job_id' => ['nullable', 'exists:demand_jobs,id'],
            'pro_id' => ['nullable', 'exists:users,id'],
        ]);

        // If demand_job_id is selected, verify it belongs to the selected demand
        if (! empty($validated['demand_job_id']) && ! empty($validated['demand_id'])) {
            $jobValid = DemandJob::where('id', $validated['demand_job_id'])
                ->where('demand_id', $validated['demand_id'])
                ->exists();

            if (! $jobValid) {
                return back()->withErrors(['demand_job_id' => 'Selected position does not belong to the selected demand lot.']);
            }
        }

        $candidate->update($validated);

        return back()->with('success', 'Candidate recruitment assignment updated successfully.');
    }

    /**
     * Quick status update for candidate lifecycle.
     */
    public function updateStatus(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeRegistration();

        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Candidate::STATUSES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (! empty($validated['notes'])) {
            $existingNotes = $candidate->notes ? $candidate->notes."\n" : '';
            $validated['notes'] = $existingNotes.'['.now()->format('Y-m-d H:i').'] Status changed to '.ucfirst(str_replace('_', ' ', $validated['status'])).': '.$validated['notes'];
        } else {
            unset($validated['notes']);
        }

        $candidate->update($validated);

        return back()->with('success', 'Candidate status updated to '.ucfirst(str_replace('_', ' ', $candidate->status)).'.');
    }

    /**
     * Authorize that user can register or edit candidates.
     */
    protected function authorizeRegistration(): void
    {
        if (! auth()->user()->hasRole(['superuser', 'head', 'pro', 'reception', 'documentation'])) {
            abort(403, 'Unauthorized. Candidate registration requires Reception, PRO, Documentation, Head, or Superuser role.');
        }
    }
}
