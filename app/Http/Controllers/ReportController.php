<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\ExpenseCategory;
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
     * Finance & Accounts Operating Expenses Audit Report.
     */
    public function finance(Request $request): View
    {
        $this->authorizeAccess();

        $data = $this->buildFinanceData($request);

        return view('reports.finance', $data);
    }

    /**
     * Export Financial Expense Statement to CSV.
     */
    public function exportFinanceCsv(Request $request): StreamedResponse
    {
        $this->authorizeAccess();

        $data = $this->buildFinanceData($request);
        $filename = 'Financial_Expenses_Report_'.date('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Section 1: Executive KPI
            fputcsv($handle, ['AGENCY OPERATIONAL EXPENSES AUDIT STATEMENT']);
            fputcsv($handle, ['Generated on', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);
            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Total Approved Expenses (NPR)', number_format($data['totalExpenses'], 2)]);
            fputcsv($handle, ['Total Approved Vouchers Count', $data['totalExpenseCount']]);
            fputcsv($handle, ['Pending Approval Vouchers Count', $data['pendingExpensesCount']]);
            fputcsv($handle, ['Pending Approval Amount (NPR)', number_format($data['pendingExpensesAmount'], 2)]);
            fputcsv($handle, []);

            // Section 2: Expense Categories
            fputcsv($handle, ['EXPENSES BY CATEGORY']);
            fputcsv($handle, ['Category', 'Type', 'Amount (NPR)']);
            foreach ($data['categoryBreakdown'] as $cat) {
                fputcsv($handle, [$cat->name, ucfirst($cat->applicable_to), number_format($cat->expenses_sum_amount ?? 0, 2)]);
            }
            fputcsv($handle, []);

            // Section 3: Expense Records
            fputcsv($handle, ['RECENT EXPENSE VOUCHERS']);
            fputcsv($handle, ['Voucher #', 'Title', 'Category', 'Payee', 'Date', 'Amount (NPR)', 'Recorded By', 'Approved By']);
            foreach ($data['expensesList'] as $exp) {
                fputcsv($handle, [
                    $exp->expense_number,
                    $exp->title,
                    $exp->category?->name,
                    $exp->payee_name ?? '—',
                    $exp->expense_date?->format('Y-m-d'),
                    number_format($exp->amount, 2),
                    $exp->recordedBy?->name ?? '—',
                    $exp->approvedBy?->name ?? '—',
                ]);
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
        $expensesQuery = Expense::approved();

        if ($request->filled('date_from')) {
            $expensesQuery->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $expensesQuery->whereDate('expense_date', '<=', $request->date_to);
        }

        $totalExpenses = (float) (clone $expensesQuery)->sum('amount');
        $totalExpenseCount = (clone $expensesQuery)->count();
        $pendingExpensesCount = Expense::pending()->count();
        $pendingExpensesAmount = (float) Expense::pending()->sum('amount');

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

        $expensesList = (clone $expensesQuery)
            ->with(['category', 'recordedBy', 'approvedBy'])
            ->latest('expense_date')
            ->limit(50)
            ->get();

        return compact(
            'totalExpenses',
            'totalExpenseCount',
            'pendingExpensesCount',
            'pendingExpensesAmount',
            'categoryBreakdown',
            'expensesList'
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
