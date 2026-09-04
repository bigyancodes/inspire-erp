<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Demand;
use App\Models\JobCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LotSearchController extends Controller
{
    /**
     * Search lots and active vacancies (supports HTML View and JSON API).
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Demand::with(['company', 'country', 'demandJobs.jobCategory'])
            ->latest();

        if ($request->filled('q')) {
            $query->searchLot($request->q);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to active lots in search if not specified
            $query->where('status', Demand::STATUS_ACTIVE);
        }

        if ($request->filled('job_category_id')) {
            $catId = $request->job_category_id;
            $query->whereHas('demandJobs', function ($q) use ($catId) {
                $q->where('job_category_id', $catId)
                    ->where('status', 'active');
            });
        }

        // Check if JSON requested for autocomplete or AJAX modals
        if ($request->wantsJson() || $request->query('format') === 'json') {
            $demands = $query->limit(25)->get()->map(function (Demand $demand) {
                return [
                    'id' => $demand->id,
                    'lot_number' => $demand->lot_number,
                    'demand_code' => $demand->demand_code,
                    'title' => $demand->title,
                    'company_name' => $demand->company?->name,
                    'country_name' => $demand->country?->name,
                    'currency' => $demand->currency,
                    'total_quota' => $demand->total_quota,
                    'status' => $demand->status,
                    'expiry_date' => $demand->expiry_date?->format('Y-m-d'),
                    'is_expired' => $demand->isExpired(),
                    'jobs' => $demand->demandJobs->map(function ($job) {
                        return [
                            'id' => $job->id,
                            'job_category_id' => $job->job_category_id,
                            'category_name' => $job->jobCategory?->name,
                            'job_title' => $job->job_title,
                            'quota' => $job->quota,
                            'basic_salary' => $job->basic_salary,
                            'currency' => $job->currency,
                            'food_allowance' => $job->food_allowance,
                            'accommodation' => $job->accommodation,
                            'status' => $job->status,
                        ];
                    }),
                ];
            });

            return response()->json([
                'status' => 'success',
                'count' => $demands->count(),
                'data' => $demands,
            ]);
        }

        $demands = $query->paginate(15)->withQueryString();
        $countries = Country::where('status', 'active')->orderBy('name')->get();
        $categories = JobCategory::where('status', 'active')->orderBy('name')->get();

        return view('demands.lot-search', compact('demands', 'countries', 'categories'));
    }
}
