<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    /**
     * Display a listing of overseas employers.
     */
    public function index(Request $request): View
    {
        $query = Company::with(['country', 'creator'])
            ->withCount('demands')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        $companies = $query->paginate(15)->withQueryString();
        $countries = Country::where('status', 'active')->orderBy('name')->get();

        return view('companies.index', compact('companies', 'countries'));
    }

    /**
     * Show the form for creating a new company.
     */
    public function create(): View
    {
        $this->authorizeManagement();

        $countries = Country::where('status', 'active')->orderBy('name')->get();

        return view('companies.create', compact('countries'));
    }

    /**
     * Store a newly created company in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', 'unique:companies,code'],
            'country_id' => ['required', 'exists:countries,id'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['created_by'] = $request->user()->id;

        $company = Company::create($validated);

        return redirect()->route('companies.show', $company)
            ->with('success', "Overseas employer '{$company->name}' created successfully.");
    }

    /**
     * Display the specified company with its demands and statistics.
     */
    public function show(Company $company): View
    {
        $company->load([
            'country',
            'creator',
            'demands' => function ($q) {
                $q->with(['demandJobs.jobCategory', 'demandJobs' => fn ($dj) => $dj->withCount('candidates')])
                    ->withCount('candidates')
                    ->latest();
            },
            'candidates' => function ($q) {
                $q->with(['demandJob', 'demand', 'processing', 'pro'])->latest();
            },
        ]);

        $activeLotsCount = $company->demands->where('status', 'active')->count();
        $totalQuota = (int) $company->demands->sum('total_quota');
        $totalCandidates = $company->candidates->count();

        $candidatesStats = [
            'total' => $totalCandidates,
            'registered' => $company->candidates->where('status', Candidate::STATUS_REGISTERED)->count(),
            'in_process' => $company->candidates->whereIn('status', [
                Candidate::STATUS_SHORTLISTED,
                Candidate::STATUS_INTERVIEW,
                Candidate::STATUS_SELECTED,
            ])->count(),
            'visa_stage' => $company->candidates->whereIn('status', [
                Candidate::STATUS_VISA_APPLIED,
                Candidate::STATUS_VISA_RECEIVED,
            ])->count(),
            'deployed' => $company->candidates->where('status', Candidate::STATUS_DEPLOYED)->count(),
        ];

        return view('companies.show', compact('company', 'activeLotsCount', 'totalQuota', 'totalCandidates', 'candidatesStats'));
    }

    /**
     * Show the form for editing the specified company.
     */
    public function edit(Company $company): View
    {
        $this->authorizeManagement();

        $countries = Country::where('status', 'active')->orderBy('name')->get();

        return view('companies.edit', compact('company', 'countries'));
    }

    /**
     * Update the specified company in storage.
     */
    public function update(Request $request, Company $company): RedirectResponse
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', Rule::unique('companies', 'code')->ignore($company->id)],
            'country_id' => ['required', 'exists:countries,id'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ]);

        $company->update($validated);

        return redirect()->route('companies.show', $company)
            ->with('success', "Company '{$company->name}' updated successfully.");
    }

    /**
     * Toggle active/inactive status of the company.
     */
    public function toggleStatus(Company $company): RedirectResponse
    {
        $this->authorizeManagement();

        $newStatus = $company->status === Company::STATUS_ACTIVE
            ? Company::STATUS_INACTIVE
            : Company::STATUS_ACTIVE;

        $company->update(['status' => $newStatus]);

        return back()->with('success', "Status for '{$company->name}' changed to {$newStatus}.");
    }

    /**
     * Authorize that current user is Superuser, Head, or PRO.
     */
    protected function authorizeManagement(): void
    {
        if (! auth()->user()->hasRole(['superuser', 'head', 'pro'])) {
            abort(403, 'Unauthorized. Company management requires Superuser, Head, or PRO role.');
        }
    }
}
