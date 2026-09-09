<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\CandidatePayment;
use App\Models\CandidateProcessing;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\PassportMovement;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the workstation dashboard tailored to authenticated user role.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $data = match ($user->role) {
            User::ROLE_RECEPTION => $this->getReceptionData(),
            User::ROLE_PRO => $this->getProData($user),
            User::ROLE_DOCUMENTATION => $this->getDocumentationData(),
            User::ROLE_ACCOUNT => $this->getAccountData(),
            User::ROLE_HEAD, User::ROLE_SUPERUSER => $this->getHeadSuperuserData($user),
            default => [],
        };

        return view('dashboard.index', compact('user', 'data'));
    }

    /**
     * Data payload for Reception Workstation.
     */
    protected function getReceptionData(): array
    {
        return [
            'registered_today' => Candidate::whereDate('created_at', today())->count(),
            'total_candidates' => Candidate::count(),
            'pending_medicals' => Candidate::where('medical_status', Candidate::MEDICAL_PENDING)->count(),
            'payments_today' => (float) CandidatePayment::valid()->whereDate('receipt_date', today())->sum('amount'),
            'recent_candidates' => Candidate::with(['demand.company', 'demandJob', 'pro'])
                ->latest()
                ->limit(6)
                ->get(),
            'active_demands' => Demand::with('company')
                ->where('status', Demand::STATUS_ACTIVE)
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Data payload for PRO Field Agent Workstation.
     */
    protected function getProData(User $user): array
    {
        $myCandidates = Candidate::where('pro_id', $user->id);

        return [
            'my_candidates_count' => (clone $myCandidates)->count(),
            'my_selected_count' => (clone $myCandidates)->where('status', Candidate::STATUS_SELECTED)->count(),
            'my_visa_count' => (clone $myCandidates)->whereIn('status', [Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED])->count(),
            'my_deployed_count' => (clone $myCandidates)->where('status', Candidate::STATUS_DEPLOYED)->count(),
            'commissions_earned' => (float) ProCommission::where('pro_id', $user->id)
                ->whereIn('status', [ProCommission::STATUS_APPROVED, ProCommission::STATUS_PAID])
                ->sum('amount'),
            'commissions_paid' => (float) ProCommission::where('pro_id', $user->id)
                ->where('status', ProCommission::STATUS_PAID)
                ->sum('amount'),
            'commissions_pending' => (float) ProCommission::where('pro_id', $user->id)
                ->where('status', ProCommission::STATUS_PENDING)
                ->sum('amount'),
            'recent_candidates' => Candidate::where('pro_id', $user->id)
                ->with(['demand.company', 'demandJob'])
                ->latest()
                ->limit(6)
                ->get(),
            'open_demands' => Demand::with(['company', 'demandJobs'])
                ->where('status', Demand::STATUS_ACTIVE)
                ->latest()
                ->limit(4)
                ->get(),
        ];
    }

    /**
     * Data payload for Documentation Specialist Workstation.
     */
    protected function getDocumentationData(): array
    {
        return [
            'pending_verification' => CandidateDocument::where('is_current', true)
                ->where('verification_status', 'pending')
                ->count(),
            'medical_pending' => CandidateProcessing::where('medical_status', CandidateProcessing::MED_PENDING)->count(),
            'mol_in_progress' => CandidateProcessing::where('mol_status', CandidateProcessing::MOL_PENDING)
                ->whereNotNull('mol_reference')
                ->count(),
            'visa_processing' => CandidateProcessing::whereIn('visa_status', [CandidateProcessing::VISA_PENDING, CandidateProcessing::VISA_APPLIED])
                ->where('medical_status', CandidateProcessing::MED_FIT)
                ->count(),
            'labour_pending' => CandidateProcessing::where('visa_status', CandidateProcessing::VISA_RECEIVED)
                ->where('labour_status', CandidateProcessing::LABOUR_PENDING)
                ->count(),
            'ready_deployed' => CandidateProcessing::whereIn('deployment_status', [CandidateProcessing::DEP_TICKET_ISSUED, CandidateProcessing::DEP_DEPARTED])->count(),
            'expiring_passports' => Candidate::whereNotNull('passport_expiry_date')
                ->whereDate('passport_expiry_date', '<=', now()->addMonths(6))
                ->whereDate('passport_expiry_date', '>=', now())
                ->count(),
            'recent_movements' => PassportMovement::with(['candidate', 'handledBy'])
                ->latest('movement_date')
                ->limit(5)
                ->get(),
            'priority_queue' => CandidateDocument::with(['candidate', 'documentType', 'uploader'])
                ->where('is_current', true)
                ->where('verification_status', 'pending')
                ->latest('uploaded_at')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Data payload for Finance & Accounts Officer Workstation.
     */
    protected function getAccountData(): array
    {
        $totalRevenue = (float) CandidatePayment::valid()->sum('amount');
        $monthRevenue = (float) CandidatePayment::valid()
            ->whereMonth('receipt_date', now()->month)
            ->whereYear('receipt_date', now()->year)
            ->sum('amount');
        $totalExpenses = (float) Expense::approved()->sum('amount');
        $netSurplus = $totalRevenue - $totalExpenses;

        $candidatesWithAgreed = Candidate::where('agreed_amount', '>', 0)->get();
        $totalAgreed = (float) $candidatesWithAgreed->sum('agreed_amount');
        $totalDiscount = (float) $candidatesWithAgreed->sum('discount_amount');
        $netExpected = max(0, $totalAgreed - $totalDiscount);
        $totalReceivableDue = max(0, $netExpected - $totalRevenue);

        return [
            'total_revenue' => $totalRevenue,
            'month_revenue' => $monthRevenue,
            'total_expenses' => $totalExpenses,
            'net_surplus' => $netSurplus,
            'receivables_due' => $totalReceivableDue,
            'pending_expenses_count' => Expense::pending()->count(),
            'pending_expenses_amount' => (float) Expense::pending()->sum('amount'),
            'pending_commissions_count' => ProCommission::pending()->count(),
            'pending_commissions_amount' => (float) ProCommission::pending()->sum('amount'),
            'recent_payments' => CandidatePayment::with(['candidate', 'receivedBy'])
                ->latest('receipt_date')
                ->limit(5)
                ->get(),
            'pending_expense_vouchers' => Expense::with(['category', 'recordedBy'])
                ->pending()
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Data payload for Head / Executive Management & Superuser.
     */
    protected function getHeadSuperuserData(User $user): array
    {
        $totalCandidates = Candidate::count();
        $selectedCandidates = Candidate::where('status', Candidate::STATUS_SELECTED)->count();
        $visaCandidates = Candidate::whereIn('status', [Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED])->count();
        $deployedCandidates = Candidate::where('status', Candidate::STATUS_DEPLOYED)->count();

        // Demands fulfillment
        $activeDemands = Demand::where('status', Demand::STATUS_ACTIVE)->count();
        $totalQuotaRequired = (int) Demand::where('status', Demand::STATUS_ACTIVE)->sum('total_quota');
        $totalQuotaFulfilled = (int) Candidate::whereNotNull('demand_id')
            ->whereIn('status', [Candidate::STATUS_SELECTED, Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED, Candidate::STATUS_DEPLOYED])
            ->count();
        $remainingQuota = max(0, $totalQuotaRequired - $totalQuotaFulfilled);
        $quotaFulfillmentPercent = $totalQuotaRequired > 0 ? (int) round(($totalQuotaFulfilled / $totalQuotaRequired) * 100) : 0;

        // Finance executive stats
        $totalRevenue = (float) CandidatePayment::valid()->sum('amount');
        $totalExpenses = (float) Expense::approved()->sum('amount');
        $netSurplus = $totalRevenue - $totalExpenses;

        $pendingApprovalsCount = Expense::pending()->count() + ProCommission::pending()->count();

        // PRO Leaderboard (Top 5 PROs)
        $proLeaderboard = User::where('role', User::ROLE_PRO)
            ->withCount([
                'assignedCandidates as total_sourced',
                'assignedCandidates as total_selected' => function ($q) {
                    $q->where('status', Candidate::STATUS_SELECTED);
                },
                'assignedCandidates as total_deployed' => function ($q) {
                    $q->where('status', Candidate::STATUS_DEPLOYED);
                },
            ])
            ->orderByDesc('total_deployed')
            ->orderByDesc('total_selected')
            ->limit(5)
            ->get();

        // Demands snapshot
        $demandsSnapshot = Demand::with(['company', 'country'])
            ->where('status', Demand::STATUS_ACTIVE)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return [
            'total_candidates' => $totalCandidates,
            'selected_candidates' => $selectedCandidates,
            'visa_candidates' => $visaCandidates,
            'deployed_candidates' => $deployedCandidates,
            'active_demands' => $activeDemands,
            'total_quota_required' => $totalQuotaRequired,
            'total_quota_fulfilled' => $totalQuotaFulfilled,
            'remaining_quota' => $remainingQuota,
            'quota_fulfillment_percent' => $quotaFulfillmentPercent,
            'total_revenue' => $totalRevenue,
            'total_expenses' => $totalExpenses,
            'net_surplus' => $netSurplus,
            'pending_approvals_count' => $pendingApprovalsCount,
            'pro_leaderboard' => $proLeaderboard,
            'demands_snapshot' => $demandsSnapshot,
            'staff_count' => User::count(),
        ];
    }
}
