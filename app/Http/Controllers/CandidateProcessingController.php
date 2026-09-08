<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateProcessing;
use App\Models\Demand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateProcessingController extends Controller
{
    /**
     * Display processing pipeline dashboard.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $query = Candidate::with(['processing', 'demand.company', 'demandJob', 'pro'])
            ->whereNotNull('demand_id')
            ->latest();

        // Stage filter
        $stage = $request->input('stage', 'all');
        if ($stage !== 'all') {
            $query->whereHas('processing', function ($pq) use ($stage) {
                $pq->where('current_stage', $stage);
            });
        }

        // Search query
        if ($request->filled('q')) {
            $query->search($request->q);
        }

        // Demand filter
        if ($request->filled('demand_id')) {
            $query->where('demand_id', $request->demand_id);
        }

        $candidates = $query->paginate(15)->withQueryString();

        // High-level pipeline stage counts
        $stats = [
            'medical_pending' => CandidateProcessing::where('medical_status', CandidateProcessing::MED_PENDING)->count(),
            'mol_in_progress' => CandidateProcessing::where('mol_status', CandidateProcessing::MOL_PENDING)->whereNotNull('mol_reference')->count(),
            'visa_processing' => CandidateProcessing::whereIn('visa_status', [CandidateProcessing::VISA_PENDING, CandidateProcessing::VISA_APPLIED])->where('medical_status', CandidateProcessing::MED_FIT)->count(),
            'labour_pending' => CandidateProcessing::where('visa_status', CandidateProcessing::VISA_RECEIVED)->where('labour_status', CandidateProcessing::LABOUR_PENDING)->count(),
            'ready_or_deployed' => CandidateProcessing::whereIn('deployment_status', [CandidateProcessing::DEP_TICKET_ISSUED, CandidateProcessing::DEP_DEPARTED])->count(),
        ];

        $demands = Demand::where('status', Demand::STATUS_ACTIVE)->orderBy('lot_number')->get();

        return view('processing.index', compact('candidates', 'stats', 'demands', 'stage'));
    }

    /**
     * Display dedicated 5-stage deployment dossier for a candidate.
     */
    public function show(Candidate $candidate): View
    {
        $this->authorizeAccess();

        $candidate->load(['demand.company', 'demandJob', 'pro', 'passportMovements.handler']);
        $processing = $candidate->getOrCreateProcessing();

        return view('processing.show', compact('candidate', 'processing'));
    }

    /**
     * Update Medical Screening Stage.
     */
    public function updateMedical(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpdate();

        $validated = $request->validate([
            'medical_center' => ['required', 'string', 'max:150'],
            'medical_date' => ['required', 'date'],
            'medical_expiry_date' => ['nullable', 'date', 'after:medical_date'],
            'medical_report_number' => ['nullable', 'string', 'max:50'],
            'medical_status' => ['required', 'in:pending,fit,unfit'],
            'medical_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $processing = $candidate->getOrCreateProcessing();
        $validated['updated_by'] = auth()->id();

        // Advance stage if fit
        if ($validated['medical_status'] === CandidateProcessing::MED_FIT && $processing->current_stage === CandidateProcessing::STAGE_MEDICAL) {
            $validated['current_stage'] = CandidateProcessing::STAGE_MOL;
        }

        $processing->update($validated);

        // Sync candidate model status
        $candidate->update([
            'medical_status' => $validated['medical_status'],
        ]);

        return back()->with('success', 'Medical screening assessment updated successfully.');
    }

    /**
     * Update Ministry of Labour (MOL) / Calling Permit Stage.
     */
    public function updateMol(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpdate();

        $validated = $request->validate([
            'mol_reference' => ['nullable', 'string', 'max:100'],
            'mol_submission_date' => ['nullable', 'date'],
            'mol_approval_date' => ['nullable', 'date'],
            'mol_expiry_date' => ['nullable', 'date'],
            'mol_status' => ['required', 'in:pending,approved,rejected'],
            'mol_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $processing = $candidate->getOrCreateProcessing();
        $validated['updated_by'] = auth()->id();

        if ($validated['mol_status'] === CandidateProcessing::MOL_APPROVED && in_array($processing->current_stage, [CandidateProcessing::STAGE_MEDICAL, CandidateProcessing::STAGE_MOL])) {
            $validated['current_stage'] = CandidateProcessing::STAGE_VISA;
        }

        $processing->update($validated);

        return back()->with('success', 'Ministry of Labour permit status updated.');
    }

    /**
     * Update Visa Processing & Endorsement Stage.
     */
    public function updateVisa(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpdate();

        $validated = $request->validate([
            'visa_number' => ['nullable', 'string', 'max:100'],
            'visa_type' => ['nullable', 'string', 'max:50'],
            'visa_application_date' => ['nullable', 'date'],
            'visa_issue_date' => ['nullable', 'date'],
            'visa_expiry_date' => ['nullable', 'date'],
            'visa_status' => ['required', 'in:pending,applied,received,rejected'],
            'visa_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $processing = $candidate->getOrCreateProcessing();
        $validated['updated_by'] = auth()->id();

        if ($validated['visa_status'] === CandidateProcessing::VISA_RECEIVED) {
            $validated['current_stage'] = CandidateProcessing::STAGE_LABOUR;
            $candidate->update(['status' => Candidate::STATUS_VISA_RECEIVED]);
        } elseif ($validated['visa_status'] === CandidateProcessing::VISA_APPLIED) {
            $candidate->update(['status' => Candidate::STATUS_VISA_APPLIED]);
        }

        $processing->update($validated);

        return back()->with('success', 'Visa endorsement record updated successfully.');
    }

    /**
     * Update FEIMS / Labour Clearance Stage.
     */
    public function updateLabour(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpdate();

        $validated = $request->validate([
            'feims_sticker_number' => ['nullable', 'string', 'max:100'],
            'insurance_policy_number' => ['nullable', 'string', 'max:100'],
            'insurance_expiry_date' => ['nullable', 'date'],
            'welfare_deposit_receipt' => ['nullable', 'string', 'max:100'],
            'labour_approval_date' => ['nullable', 'date'],
            'labour_status' => ['required', 'in:pending,approved,rejected'],
            'labour_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $processing = $candidate->getOrCreateProcessing();
        $validated['updated_by'] = auth()->id();

        if ($validated['labour_status'] === CandidateProcessing::LABOUR_APPROVED) {
            $validated['current_stage'] = CandidateProcessing::STAGE_DEPLOYMENT;
        }

        $processing->update($validated);

        return back()->with('success', 'FEIMS government labour approval recorded.');
    }

    /**
     * Update Flight Ticketing & Deployment Stage.
     */
    public function updateDeployment(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpdate();

        $validated = $request->validate([
            'airline_name' => ['nullable', 'string', 'max:100'],
            'flight_number' => ['nullable', 'string', 'max:50'],
            'ticket_pnr' => ['nullable', 'string', 'max:50'],
            'flight_date' => ['nullable', 'date'],
            'departure_time' => ['nullable'],
            'departure_airport' => ['nullable', 'string', 'max:100'],
            'transit_airport' => ['nullable', 'string', 'max:100'],
            'destination_airport' => ['nullable', 'string', 'max:100'],
            'deployment_status' => ['required', 'in:pending,ticket_issued,departed,cancelled'],
            'deployment_date' => ['nullable', 'date'],
            'deployment_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $processing = $candidate->getOrCreateProcessing();
        $validated['updated_by'] = auth()->id();

        if ($validated['deployment_status'] === CandidateProcessing::DEP_DEPARTED) {
            $validated['current_stage'] = CandidateProcessing::STAGE_COMPLETED;
            $validated['deployment_date'] = $validated['deployment_date'] ?? now()->toDateString();
            $candidate->update(['status' => Candidate::STATUS_DEPLOYED]);
        }

        $processing->update($validated);

        return back()->with('success', 'Flight departure and deployment details updated.');
    }

    /**
     * Log physical passport custody movement.
     */
    public function logPassportMovement(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeUpdate();

        $validated = $request->validate([
            'from_location' => ['required', 'string', 'max:100'],
            'to_location' => ['required', 'string', 'max:100'],
            'receiver_name' => ['nullable', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $candidate->passportMovements()->create([
            'movement_date' => now(),
            'from_location' => $validated['from_location'],
            'to_location' => $validated['to_location'],
            'handled_by' => auth()->id(),
            'receiver_name' => $validated['receiver_name'],
            'purpose' => $validated['purpose'],
            'remarks' => $validated['remarks'],
        ]);

        return back()->with('success', 'Physical passport custody movement logged.');
    }

    /**
     * Authorize pipeline dashboard access.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['documentation', 'head', 'superuser', 'pro', 'reception'])) {
            abort(403, 'Unauthorized. Processing pipeline access requires operational staff role.');
        }
    }

    /**
     * Authorize pipeline modifications (Documentation, Head, Superuser).
     */
    protected function authorizeUpdate(): void
    {
        if (! auth()->user()->hasRole(['documentation', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Updating processing milestones is strictly reserved for Documentation Specialists, Head, and Superuser.');
        }
    }
}
