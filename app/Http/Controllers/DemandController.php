<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\JobCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DemandController extends Controller
{
    /**
     * Display a listing of recruitment demands and lots.
     */
    public function index(Request $request): View
    {
        $query = Demand::with(['company', 'country', 'demandJobs.jobCategory', 'creator'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('lot_number')) {
            $query->where('lot_number', 'like', '%'.$request->lot_number.'%');
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('lot_number', 'like', "%{$search}%")
                    ->orWhere('demand_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('demandJobs', fn ($jq) => $jq->where('job_title', 'like', "%{$search}%"));
            });
        }

        $demands = $query->paginate(15)->withQueryString();
        $companies = Company::where('status', 'active')->orderBy('name')->get();
        $countries = Country::where('status', 'active')->orderBy('name')->get();

        return view('demands.index', compact('demands', 'companies', 'countries'));
    }

    /**
     * Show the form for creating a new demand with dynamic trade rows.
     */
    public function create(): View
    {
        $this->authorizeManagement();

        $companies = Company::with('country')->where('status', 'active')->orderBy('name')->get();
        $countries = Country::where('status', 'active')->orderBy('name')->get();
        $categories = JobCategory::where('status', 'active')->orderBy('name')->get();

        return view('demands.create', compact('companies', 'countries', 'categories'));
    }

    /**
     * Store a newly created demand and its job positions.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'country_id' => ['required', 'exists:countries,id'],
            'demand_code' => ['nullable', 'string', 'max:50', 'unique:demands,demand_code'],
            'lot_number' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'approval_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,completed,expired,cancelled'],
            'terms_and_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'jobs' => ['required', 'array', 'min:1'],
            'jobs.*.job_category_id' => ['required', 'exists:job_categories,id'],
            'jobs.*.job_title' => ['required', 'string', 'max:255'],
            'jobs.*.quota' => ['required', 'integer', 'min:1'],
            'jobs.*.gender' => ['nullable', 'string', 'in:any,male,female'],
            'jobs.*.male_quota' => ['nullable', 'integer', 'min:0'],
            'jobs.*.female_quota' => ['nullable', 'integer', 'min:0'],
            'jobs.*.basic_salary' => ['required', 'numeric', 'min:0'],
            'jobs.*.food_allowance' => ['nullable', 'string', 'in:provided,allowance,self'],
            'jobs.*.food_provided' => ['nullable', 'boolean'],
            'jobs.*.food_allowance_amount' => ['nullable', 'numeric', 'min:0'],
            'jobs.*.accommodation' => ['nullable', 'string', 'in:provided,allowance,self'],
            'jobs.*.accommodation_provided' => ['nullable', 'boolean'],
            'jobs.*.transportation' => ['nullable', 'string', 'in:provided,not_provided'],
            'jobs.*.transport_provided' => ['nullable', 'boolean'],
            'jobs.*.overtime' => ['nullable', 'string', 'in:as_per_law,fixed,none'],
            'jobs.*.contract_years' => ['nullable', 'integer', 'min:1', 'max:10'],
            'jobs.*.working_hours_per_day' => ['nullable', 'integer', 'min:1', 'max:24'],
            'jobs.*.working_days_per_week' => ['nullable', 'integer', 'min:1', 'max:7'],
            'jobs.*.notes' => ['nullable', 'string'],
        ]);

        $demand = DB::transaction(function () use ($validated, $request) {
            $totalQuota = 0;
            foreach ($validated['jobs'] as $j) {
                $totalQuota += (int) $j['quota'];
            }

            $demand = Demand::create([
                'company_id' => $validated['company_id'],
                'country_id' => $validated['country_id'],
                'demand_code' => $validated['demand_code'] ?? null,
                'lot_number' => $validated['lot_number'],
                'title' => $validated['title'],
                'approval_date' => $validated['approval_date'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'currency' => strtoupper($validated['currency']),
                'total_quota' => $totalQuota,
                'status' => $validated['status'],
                'terms_and_conditions' => $validated['terms_and_conditions'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            foreach ($validated['jobs'] as $jobData) {
                $gender = $jobData['gender'] ?? 'any';
                $maleQuota = $jobData['male_quota'] ?? ($gender === 'female' ? 0 : (int) $jobData['quota']);
                $femaleQuota = $jobData['female_quota'] ?? ($gender === 'male' ? 0 : ($gender === 'female' ? (int) $jobData['quota'] : 0));

                $demand->demandJobs()->create([
                    'job_category_id' => $jobData['job_category_id'],
                    'job_title' => $jobData['job_title'],
                    'quota' => $jobData['quota'],
                    'male_quota' => $maleQuota,
                    'female_quota' => $femaleQuota,
                    'basic_salary' => $jobData['basic_salary'],
                    'currency' => strtoupper($validated['currency']),
                    'food_allowance' => $jobData['food_allowance'] ?? (! empty($jobData['food_provided']) ? 'provided' : 'self'),
                    'food_allowance_amount' => $jobData['food_allowance_amount'] ?? null,
                    'accommodation' => $jobData['accommodation'] ?? (! empty($jobData['accommodation_provided']) ? 'provided' : 'self'),
                    'transportation' => $jobData['transportation'] ?? (! empty($jobData['transport_provided']) ? 'provided' : 'not_provided'),
                    'overtime' => $jobData['overtime'] ?? 'as_per_law',
                    'contract_years' => $jobData['contract_years'] ?? 2,
                    'working_hours_per_day' => $jobData['working_hours_per_day'] ?? 8,
                    'working_days_per_week' => $jobData['working_days_per_week'] ?? 6,
                    'status' => 'active',
                    'notes' => $jobData['notes'] ?? null,
                ]);
            }

            return $demand;
        });

        return redirect()->route('demands.show', $demand)
            ->with('success', "Demand Lot #{$demand->lot_number} ({$demand->demand_code}) created with {$demand->total_quota} positions.");
    }

    /**
     * Display the specified demand dossier.
     */
    public function show(Demand $demand): View
    {
        $demand->load([
            'company.country',
            'country',
            'creator',
            'demandJobs.jobCategory',
            'demandJobs' => fn ($q) => $q->withCount('candidates'),
            'candidates' => fn ($q) => $q->with(['demandJob', 'processing', 'pro'])->latest(),
        ])->loadCount('candidates');

        return view('demands.show', compact('demand'));
    }

    /**
     * Show the form for editing the specified demand.
     */
    public function edit(Demand $demand): View
    {
        $this->authorizeManagement();

        $demand->load(['demandJobs.jobCategory', 'company']);
        $companies = Company::with('country')->where('status', 'active')->orderBy('name')->get();
        $countries = Country::where('status', 'active')->orderBy('name')->get();
        $categories = JobCategory::where('status', 'active')->orderBy('name')->get();

        return view('demands.edit', compact('demand', 'companies', 'countries', 'categories'));
    }

    /**
     * Update the specified demand and its job positions.
     */
    public function update(Request $request, Demand $demand): RedirectResponse
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'country_id' => ['required', 'exists:countries,id'],
            'demand_code' => ['required', 'string', 'max:50', Rule::unique('demands', 'demand_code')->ignore($demand->id)],
            'lot_number' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'approval_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,completed,expired,cancelled'],
            'terms_and_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'jobs' => ['required', 'array', 'min:1'],
            'jobs.*.id' => ['nullable', 'integer'],
            'jobs.*.job_category_id' => ['required', 'exists:job_categories,id'],
            'jobs.*.job_title' => ['required', 'string', 'max:255'],
            'jobs.*.quota' => ['required', 'integer', 'min:1'],
            'jobs.*.gender' => ['nullable', 'string', 'in:any,male,female'],
            'jobs.*.male_quota' => ['nullable', 'integer', 'min:0'],
            'jobs.*.female_quota' => ['nullable', 'integer', 'min:0'],
            'jobs.*.basic_salary' => ['required', 'numeric', 'min:0'],
            'jobs.*.food_allowance' => ['nullable', 'string', 'in:provided,allowance,self'],
            'jobs.*.food_provided' => ['nullable', 'boolean'],
            'jobs.*.food_allowance_amount' => ['nullable', 'numeric', 'min:0'],
            'jobs.*.accommodation' => ['nullable', 'string', 'in:provided,allowance,self'],
            'jobs.*.accommodation_provided' => ['nullable', 'boolean'],
            'jobs.*.transportation' => ['nullable', 'string', 'in:provided,not_provided'],
            'jobs.*.transport_provided' => ['nullable', 'boolean'],
            'jobs.*.overtime' => ['nullable', 'string', 'in:as_per_law,fixed,none'],
            'jobs.*.contract_years' => ['nullable', 'integer', 'min:1', 'max:10'],
            'jobs.*.working_hours_per_day' => ['nullable', 'integer', 'min:1', 'max:24'],
            'jobs.*.working_days_per_week' => ['nullable', 'integer', 'min:1', 'max:7'],
            'jobs.*.status' => ['nullable', 'in:active,fulfilled,cancelled'],
            'jobs.*.notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $demand) {
            $totalQuota = 0;
            $submittedJobIds = [];

            foreach ($validated['jobs'] as $j) {
                $totalQuota += (int) $j['quota'];
            }

            $demand->update([
                'company_id' => $validated['company_id'],
                'country_id' => $validated['country_id'],
                'demand_code' => $validated['demand_code'],
                'lot_number' => $validated['lot_number'],
                'title' => $validated['title'],
                'approval_date' => $validated['approval_date'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'currency' => strtoupper($validated['currency']),
                'total_quota' => $totalQuota,
                'status' => $validated['status'],
                'terms_and_conditions' => $validated['terms_and_conditions'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['jobs'] as $jobData) {
                $gender = $jobData['gender'] ?? 'any';
                $maleQuota = $jobData['male_quota'] ?? ($gender === 'female' ? 0 : (int) $jobData['quota']);
                $femaleQuota = $jobData['female_quota'] ?? ($gender === 'male' ? 0 : ($gender === 'female' ? (int) $jobData['quota'] : 0));

                $payload = [
                    'job_category_id' => $jobData['job_category_id'],
                    'job_title' => $jobData['job_title'],
                    'quota' => $jobData['quota'],
                    'male_quota' => $maleQuota,
                    'female_quota' => $femaleQuota,
                    'basic_salary' => $jobData['basic_salary'],
                    'currency' => strtoupper($validated['currency']),
                    'food_allowance' => $jobData['food_allowance'] ?? (! empty($jobData['food_provided']) ? 'provided' : 'self'),
                    'food_allowance_amount' => $jobData['food_allowance_amount'] ?? null,
                    'accommodation' => $jobData['accommodation'] ?? (! empty($jobData['accommodation_provided']) ? 'provided' : 'self'),
                    'transportation' => $jobData['transportation'] ?? (! empty($jobData['transport_provided']) ? 'provided' : 'not_provided'),
                    'overtime' => $jobData['overtime'] ?? 'as_per_law',
                    'contract_years' => $jobData['contract_years'] ?? 2,
                    'working_hours_per_day' => $jobData['working_hours_per_day'] ?? 8,
                    'working_days_per_week' => $jobData['working_days_per_week'] ?? 6,
                    'status' => $jobData['status'] ?? 'active',
                    'notes' => $jobData['notes'] ?? null,
                ];

                if (! empty($jobData['id'])) {
                    $job = $demand->demandJobs()->find($jobData['id']);
                    if ($job) {
                        $job->update($payload);
                        $submittedJobIds[] = $job->id;

                        continue;
                    }
                }

                $newJob = $demand->demandJobs()->create($payload);
                $submittedJobIds[] = $newJob->id;
            }

            // Remove jobs not in submitted list
            $demand->demandJobs()->whereNotIn('id', $submittedJobIds)->delete();
        });

        return redirect()->route('demands.show', $demand)
            ->with('success', "Demand Lot #{$demand->lot_number} updated successfully.");
    }

    /**
     * Quick toggle status for demand.
     */
    public function toggleStatus(Request $request, Demand $demand): RedirectResponse
    {
        $this->authorizeManagement();

        $request->validate([
            'status' => ['required', 'in:active,completed,expired,cancelled'],
        ]);

        $demand->update(['status' => $request->status]);

        return back()->with('success', "Demand Lot #{$demand->lot_number} status updated to {$request->status}.");
    }

    /**
     * Authorize that current user is Superuser, Head, or PRO.
     */
    protected function authorizeManagement(): void
    {
        if (! auth()->user()->hasRole(['superuser', 'head', 'pro'])) {
            abort(403, 'Unauthorized. Demand management requires Superuser, Head, or PRO role.');
        }
    }
}
