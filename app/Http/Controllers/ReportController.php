<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display report directory and executive analytics overview.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $stats = [
            'total_candidates' => Candidate::count(),
            'deployed_candidates' => Candidate::where('status', Candidate::STATUS_DEPLOYED)->count(),
            'active_demands' => Demand::where('status', Demand::STATUS_ACTIVE)->count(),
            'total_revenue' => (float) CandidatePayment::valid()->sum('amount'),
            'total_expenses' => (float) Expense::approved()->sum('amount'),
            'pros_count' => User::where('role', User::ROLE_PRO)->count(),
        ];

        return view('reports.index', compact('stats'));
    }

    /**
     * Candidate Lifecycle & Deployment Status Report.
     */
    public function candidates(Request $request): View
    {
        $this->authorizeAccess();

        $query = $this->buildCandidateQuery($request);
        $candidates = $query->paginate(20)->withQueryString();

        $demands = Demand::where('status', Demand::STATUS_ACTIVE)->orderBy('lot_number')->get();
        $pros = User::where('role', User::ROLE_PRO)->orderBy('name')->get();

        return view('reports.candidates', compact('candidates', 'demands', 'pros'));
    }

    /**
     * Export filtered candidates report to CSV.
     */
    public function exportCandidatesCsv(Request $request): StreamedResponse
    {
        $this->authorizeAccess();

        $candidates = $this->buildCandidateQuery($request)->get();
        $filename = 'Candidate_Report_'.date('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($candidates) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($handle, [
                'Candidate Code',
                'Full Name',
                'Passport Number',
                'Gender',
                'Phone',
                'District',
                'Status',
                'Medical Status',
                'Company',
                'Lot Number',
                'Trade Position',
                'Assigned PRO',
                'Agreed Fee (NPR)',
                'Discount (NPR)',
                'Total Paid (NPR)',
                'Balance Due (NPR)',
                'Registration Date',
            ]);

            foreach ($candidates as $c) {
                fputcsv($handle, [
                    $c->candidate_code,
                    $c->full_name,
                    $c->passport_number,
                    ucfirst($c->gender),
                    $c->phone,
                    $c->district,
                    Candidate::STATUSES[$c->status] ?? $c->status,
                    Candidate::MEDICAL_STATUSES[$c->medical_status] ?? $c->medical_status,
                    $c->demand?->company?->name ?? 'Unassigned',
                    $c->demand?->lot_number ?? '',
                    $c->demandJob?->job_title ?? '',
                    $c->pro?->name ?? 'Unassigned',
                    number_format($c->agreed_amount, 2),
                    number_format($c->discount_amount, 2),
                    number_format($c->totalPaid(), 2),
                    number_format($c->balanceDue(), 2),
                    $c->created_at?->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Printable view for candidate lifecycle report.
     */
    public function printCandidates(Request $request): View
    {
        $this->authorizeAccess();

        $candidates = $this->buildCandidateQuery($request)->get();

        return view('reports.print.candidates', compact('candidates'));
    }

    /**
     * Demand & Quota Fulfillment Report.
     */
    public function demands(Request $request): View
    {
        $this->authorizeAccess();

        $query = Demand::with(['company', 'country', 'candidates'])
            ->withCount([
                'candidates as selected_count' => function ($q) {
                    $q->where('status', Candidate::STATUS_SELECTED);
                },
                'candidates as visa_count' => function ($q) {
                    $q->whereIn('status', [Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED]);
                },
                'candidates as deployed_count' => function ($q) {
                    $q->where('status', Candidate::STATUS_DEPLOYED);
                },
            ])
            ->latest('lot_number');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $query->where(function ($q) use ($term) {
                $q->where('lot_number', 'like', $term)
                    ->orWhere('title', 'like', $term)
                    ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', $term));
            });
        }

        $demands = $query->paginate(15)->withQueryString();

        return view('reports.demands', compact('demands'));
    }

    /**
     * Export Demand & Quota Fulfillment report to CSV.
     */
    public function exportDemandsCsv(Request $request): StreamedResponse
    {
        $this->authorizeAccess();

        $demands = Demand::with(['company', 'country'])
            ->withCount([
                'candidates as selected_count' => function ($q) {
                    $q->where('status', Candidate::STATUS_SELECTED);
                },
                'candidates as visa_count' => function ($q) {
                    $q->whereIn('status', [Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED]);
                },
                'candidates as deployed_count' => function ($q) {
                    $q->where('status', Candidate::STATUS_DEPLOYED);
                },
            ])
            ->latest('lot_number')
            ->get();

        $filename = 'Demand_Quota_Report_'.date('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($demands) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Lot Number',
                'Employer Company',
                'Country',
                'Status',
                'Total Quota Approved',
                'Selected Candidates',
                'Visa Stage',
                'Deployed Candidates',
                'Remaining Quota Vacancy',
                'Fulfillment %',
            ]);

            foreach ($demands as $d) {
                $rem = max(0, $d->total_quota - $d->deployed_count);
                $pct = $d->total_quota > 0 ? round(($d->deployed_count / $d->total_quota) * 100) : 0;

                fputcsv($handle, [
                    $d->lot_number,
                    $d->company?->name,
                    $d->country?->name,
                    ucfirst($d->status),
                    $d->total_quota,
                    $d->selected_count,
                    $d->visa_count,
                    $d->deployed_count,
                    $rem,
                    $pct.'%',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Printable view for demand quota fulfillment report.
     */
    public function printDemands(Request $request): View
    {
        $this->authorizeAccess();

        $demands = Demand::with(['company', 'country'])
            ->withCount([
                'candidates as selected_count' => function ($q) {
                    $q->where('status', Candidate::STATUS_SELECTED);
                },
                'candidates as visa_count' => function ($q) {
                    $q->whereIn('status', [Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED]);
                },
                'candidates as deployed_count' => function ($q) {
                    $q->where('status', Candidate::STATUS_DEPLOYED);
                },
            ])
            ->latest('lot_number')
            ->get();

        return view('reports.print.demands', compact('demands'));
    }

    /**
     * PRO Performance & Referral Scorecard Report.
     */
    public function proPerformance(Request $request): View
    {
        $this->authorizeAccess();

        $pros = $this->buildProPerformanceData();

        return view('reports.pro-performance', compact('pros'));
    }

    /**
     * Export PRO Performance report to CSV.
     */
    public function exportProPerformanceCsv(Request $request): StreamedResponse
    {
        $this->authorizeAccess();

        $pros = $this->buildProPerformanceData();
        $filename = 'PRO_Performance_Report_'.date('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($pros) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'PRO Name',
                'Email',
                'Phone',
                'Total Candidates Sourced',
                'Selected Candidates',
                'Visa Endorsed',
                'Deployed Candidates',
                'Deployment Conversion %',
                'Total Commissions Earned (NPR)',
                'Commissions Paid (NPR)',
                'Commissions Pending (NPR)',
            ]);

            foreach ($pros as $p) {
                fputcsv($handle, [
                    $p->name,
                    $p->email,
                    $p->phone,
                    $p->total_sourced,
                    $p->total_selected,
                    $p->total_visa,
                    $p->total_deployed,
                    $p->conversion_rate.'%',
                    number_format($p->commissions_earned, 2),
                    number_format($p->commissions_paid, 2),
                    number_format($p->commissions_pending, 2),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Printable view for PRO performance scorecard.
     */
    public function printProPerformance(Request $request): View
    {
        $this->authorizeAccess();

        $pros = $this->buildProPerformanceData();

        return view('reports.print.pro-performance', compact('pros'));
    }

    /**
     * Finance & Accounts Revenue/Expense Audit Report.
     */
    public function finance(Request $request): View
    {
        $this->authorizeAccess();

        $data = $this->buildFinanceData($request);

        return view('reports.finance', $data);
    }

    /**
     * Export Financial Revenue and Expense statement to CSV.
     */
    public function exportFinanceCsv(Request $request): StreamedResponse
    {
        $this->authorizeAccess();

        $data = $this->buildFinanceData($request);
        $filename = 'Financial_Report_'.date('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Section 1: Executive KPI
            fputcsv($handle, ['FINANCIAL REVENUE & EXPENSE AUDIT STATEMENT']);
            fputcsv($handle, ['Generated on', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);
            fputcsv($handle, ['Metric', 'Amount (NPR)']);
            fputcsv($handle, ['Total Revenue Collections', number_format($data['totalRevenue'], 2)]);
            fputcsv($handle, ['Total Approved Expenses', number_format($data['totalExpenses'], 2)]);
            fputcsv($handle, ['Net Operating Surplus / Margin', number_format($data['netSurplus'], 2)]);
            fputcsv($handle, ['Total Outstanding Receivables Due', number_format($data['receivablesDue'], 2)]);
            fputcsv($handle, []);

            // Section 2: Payments by Fee Type
            fputcsv($handle, ['COLLECTIONS BY FEE CLASSIFICATION']);
            fputcsv($handle, ['Classification Head', 'Realized Amount (NPR)']);
            foreach ($data['feeTypeBreakdown'] as $fee) {
                fputcsv($handle, [CandidatePayment::PAYMENT_TYPES[$fee->payment_type] ?? $fee->payment_type, number_format($fee->total, 2)]);
            }
            fputcsv($handle, []);

            // Section 3: Expense Categories
            fputcsv($handle, ['EXPENSES BY CATEGORY']);
            fputcsv($handle, ['Category', 'Type', 'Amount (NPR)']);
            foreach ($data['categoryBreakdown'] as $cat) {
                fputcsv($handle, [$cat->name, ucfirst($cat->applicable_to), number_format($cat->expenses_sum_amount ?? 0, 2)]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Printable financial audit statement.
     */
    public function printFinance(Request $request): View
    {
        $this->authorizeAccess();

        $data = $this->buildFinanceData($request);

        return view('reports.print.finance', $data);
    }

    /**
     * Helper to build filtered candidate query.
     */
    protected function buildCandidateQuery(Request $request)
    {
        $query = Candidate::with(['demand.company', 'demandJob', 'pro'])->latest();

        if ($request->filled('q')) {
            $query->search($request->q);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('medical_status')) {
            $query->where('medical_status', $request->medical_status);
        }
        if ($request->filled('demand_id')) {
            $query->where('demand_id', $request->demand_id);
        }
        if ($request->filled('pro_id')) {
            $query->where('pro_id', $request->pro_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query;
    }

    /**
     * Helper to compute PRO performance data.
     */
    protected function buildProPerformanceData()
    {
        return User::where('role', User::ROLE_PRO)
            ->withCount([
                'assignedCandidates as total_sourced',
                'assignedCandidates as total_selected' => function ($q) {
                    $q->where('status', Candidate::STATUS_SELECTED);
                },
                'assignedCandidates as total_visa' => function ($q) {
                    $q->whereIn('status', [Candidate::STATUS_VISA_APPLIED, Candidate::STATUS_VISA_RECEIVED]);
                },
                'assignedCandidates as total_deployed' => function ($q) {
                    $q->where('status', Candidate::STATUS_DEPLOYED);
                },
            ])
            ->get()
            ->map(function ($pro) {
                $pro->conversion_rate = $pro->total_sourced > 0 ? (int) round(($pro->total_deployed / $pro->total_sourced) * 100) : 0;
                $pro->commissions_earned = (float) ProCommission::where('pro_id', $pro->id)
                    ->whereIn('status', [ProCommission::STATUS_APPROVED, ProCommission::STATUS_PAID])
                    ->sum('amount');
                $pro->commissions_paid = (float) ProCommission::where('pro_id', $pro->id)
                    ->where('status', ProCommission::STATUS_PAID)
                    ->sum('amount');
                $pro->commissions_pending = (float) ProCommission::where('pro_id', $pro->id)
                    ->where('status', ProCommission::STATUS_PENDING)
                    ->sum('amount');

                return $pro;
            })
            ->sortByDesc('total_deployed')
            ->values();
    }

    /**
     * Helper to compute financial statement data.
     */
    protected function buildFinanceData(Request $request): array
    {
        $paymentsQuery = CandidatePayment::valid();
        $expensesQuery = Expense::approved();

        if ($request->filled('date_from')) {
            $paymentsQuery->whereDate('receipt_date', '>=', $request->date_from);
            $expensesQuery->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $paymentsQuery->whereDate('receipt_date', '<=', $request->date_to);
            $expensesQuery->whereDate('expense_date', '<=', $request->date_to);
        }

        $totalRevenue = (float) (clone $paymentsQuery)->sum('amount');
        $totalExpenses = (float) (clone $expensesQuery)->sum('amount');
        $netSurplus = $totalRevenue - $totalExpenses;

        // Receivables calculation
        $candidatesWithAgreed = Candidate::where('agreed_amount', '>', 0)->get();
        $totalAgreed = (float) $candidatesWithAgreed->sum('agreed_amount');
        $totalDiscount = (float) $candidatesWithAgreed->sum('discount_amount');
        $netExpected = max(0, $totalAgreed - $totalDiscount);
        $totalCollectionsAllTime = (float) CandidatePayment::valid()->sum('amount');
        $receivablesDue = max(0, $netExpected - $totalCollectionsAllTime);

        // Breakdown by payment fee type
        $feeTypeBreakdown = (clone $paymentsQuery)
            ->selectRaw('payment_type, sum(amount) as total, count(*) as count')
            ->groupBy('payment_type')
            ->orderByDesc('total')
            ->get();

        // Breakdown by payment method
        $methodBreakdown = (clone $paymentsQuery)
            ->selectRaw('payment_method, sum(amount) as total, count(*) as count')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        // Breakdown by expense category
        $categoryBreakdown = ExpenseCategory::withSum(['expenses' => function ($q) use ($request) {
            $q->where('approval_status', Expense::STATUS_APPROVED);
            if ($request->filled('date_from')) {
                $q->whereDate('expense_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $q->whereDate('expense_date', '<=', $request->date_to);
            }
        }], 'amount')
            ->orderByDesc('expenses_sum_amount')
            ->get();

        return compact(
            'totalRevenue',
            'totalExpenses',
            'netSurplus',
            'receivablesDue',
            'feeTypeBreakdown',
            'methodBreakdown',
            'categoryBreakdown'
        );
    }

    /**
     * Authorize access to reports (Superuser, Head, Account, Documentation).
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['superuser', 'head', 'account', 'documentation'])) {
            abort(403, 'Unauthorized. Report generation requires operational or executive staff role.');
        }
    }
}
