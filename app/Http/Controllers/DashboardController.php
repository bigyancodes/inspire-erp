<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Live metrics for UI display according to role
        $metrics = match ($user->role) {
            User::ROLE_SUPERUSER => [
                'total_candidates' => Candidate::count(),
                'active_demands' => Demand::where('status', Demand::STATUS_ACTIVE)->count(),
                'staff_users' => User::count(),
                'system_health' => 'Optimal (Online)',
            ],
            User::ROLE_HEAD => [
                'total_candidates' => Candidate::count(),
                'active_demands' => Demand::where('status', Demand::STATUS_ACTIVE)->count(),
                'in_process' => Candidate::whereIn('status', [
                    Candidate::STATUS_SHORTLISTED,
                    Candidate::STATUS_INTERVIEW,
                    Candidate::STATUS_SELECTED,
                ])->count(),
                'deployed_candidates' => Candidate::where('status', Candidate::STATUS_DEPLOYED)->count(),
            ],
            User::ROLE_RECEPTION => [
                'total_candidates' => Candidate::count(),
                'registered_today' => Candidate::whereDate('created_at', today())->count(),
                'active_lots' => Demand::where('status', Demand::STATUS_ACTIVE)->count(),
                'pending_medicals' => Candidate::where('medical_status', Candidate::MEDICAL_PENDING)->count(),
            ],
            User::ROLE_PRO => [
                'assigned_candidates' => Candidate::where('pro_id', $user->id)->count(),
                'active_demands' => Demand::where('status', Demand::STATUS_ACTIVE)->count(),
                'selected_candidates' => Candidate::where('pro_id', $user->id)->where('status', Candidate::STATUS_SELECTED)->count(),
                'visa_stage' => Candidate::where('pro_id', $user->id)->whereIn('status', [
                    Candidate::STATUS_VISA_APPLIED,
                    Candidate::STATUS_VISA_RECEIVED,
                ])->count(),
            ],
            User::ROLE_DOCUMENTATION => [
                'visa_processing' => Candidate::whereIn('status', [
                    Candidate::STATUS_VISA_APPLIED,
                    Candidate::STATUS_VISA_RECEIVED,
                ])->count(),
                'medically_fit' => Candidate::where('medical_status', Candidate::MEDICAL_FIT)->count(),
                'selected_pool' => Candidate::where('status', Candidate::STATUS_SELECTED)->count(),
                'ready_to_deploy' => Candidate::where('status', Candidate::STATUS_VISA_RECEIVED)->count(),
            ],
            User::ROLE_ACCOUNT => [
                'registered_candidates' => Candidate::count(),
                'selected_candidates' => Candidate::where('status', Candidate::STATUS_SELECTED)->count(),
                'visa_issued' => Candidate::where('status', Candidate::STATUS_VISA_RECEIVED)->count(),
                'deployed_candidates' => Candidate::where('status', Candidate::STATUS_DEPLOYED)->count(),
            ],
            default => [],
        };

        return view('dashboard.index', compact('user', 'metrics'));
    }
}
