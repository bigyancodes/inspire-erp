<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Sample metrics for UI display according to role
        $metrics = match ($user->role) {
            User::ROLE_SUPERUSER => [
                'total_users' => User::count(),
                'active_users' => User::where('status', 'active')->count(),
                'system_health' => 'Optimal',
                'backup_status' => 'Configured',
            ],
            User::ROLE_HEAD => [
                'total_candidates' => 0,
                'active_demands' => 0,
                'deployed_this_month' => 0,
                'total_revenue' => 'NPR 0',
            ],
            User::ROLE_RECEPTION => [
                'today_registrations' => 0,
                'pending_documents' => 0,
                'total_candidates' => 0,
            ],
            User::ROLE_PRO => [
                'assigned_candidates' => 0,
                'active_demands' => 0,
                'interviews_scheduled' => 0,
            ],
            User::ROLE_DOCUMENTATION => [
                'pending_verifications' => 0,
                'medical_in_progress' => 0,
                'visa_processing' => 0,
                'labour_in_progress' => 0,
            ],
            User::ROLE_ACCOUNT => [
                'receipts_today' => 'NPR 0',
                'pending_approvals' => 0,
                'expenses_today' => 'NPR 0',
                'unpaid_invoices' => 0,
            ],
            default => [],
        };

        return view('dashboard.index', compact('user', 'metrics'));
    }
}
