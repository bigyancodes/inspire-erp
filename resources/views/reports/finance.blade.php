<x-layouts.app title="Agency Operating Expenses Audit Report — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('reports.index') }}" class="text-xs text-slate-400 hover:text-white transition">&larr; Reports Hub</a>
                    <span class="text-xs text-slate-500">•</span>
                    <span class="text-xs text-rose-400 font-mono">Disbursements &amp; Audit</span>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight mt-1">Agency Operational Expenses &amp; Outlays Audit Report</h1>
            </div>

            <div class="flex items-center space-x-2.5">
                <a href="{{ route('reports.finance.export-csv', request()->query()) }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3.5 py-2 rounded-xl text-xs transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export to Excel / CSV
                </a>

                <a href="{{ route('reports.finance.print', request()->query()) }}" target="_blank"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Printable Statement
                </a>
            </div>
        </div>

        <!-- Summary KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold text-rose-400 uppercase tracking-wider">Approved Expenditures</p>
                <p class="text-2xl font-bold text-white mt-2 font-mono">NPR {{ number_format($totalExpenses, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">{{ $totalExpenseCount }} audited voucher transactions</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold text-amber-400 uppercase tracking-wider">Pending Audit Review</p>
                <p class="text-2xl font-bold text-amber-400 mt-2 font-mono">NPR {{ number_format($pendingExpensesAmount, 2) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">{{ $pendingExpensesCount }} vouchers awaiting executive approval</p>
            </div>

            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-semibold text-purple-400 uppercase tracking-wider">Active Expense Heads</p>
                <p class="text-2xl font-bold text-purple-400 mt-2 font-mono">{{ $categoryBreakdown->count() }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Operational disbursement categories</p>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 shadow-sm">
            <form method="GET" action="{{ route('reports.finance') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Start Date -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
                </div>

                <!-- Quick Presets -->
                <div class="flex items-end space-x-1.5">
                    <a href="{{ route('reports.finance', ['date_from' => now()->startOfMonth()->toDateString(), 'date_to' => now()->toDateString()]) }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-2 rounded-xl text-[11px] font-medium transition">
                        This Month
                    </a>
                    <a href="{{ route('reports.finance', ['date_from' => now()->startOfYear()->toDateString(), 'date_to' => now()->toDateString()]) }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-2 rounded-xl text-[11px] font-medium transition">
                        This Year
                    </a>
                    <a href="{{ route('reports.finance') }}"
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2.5 py-2 rounded-xl text-[11px] font-medium transition">
                        All Time
                    </a>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 rounded-xl text-xs transition">
                        Filter Audit Ledger
                    </button>
                </div>
            </form>
        </div>

        <!-- Breakdown & Expense Ledger Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Expenses by Category -->
            <div class="lg:col-span-1 bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-white uppercase tracking-wider border-b border-slate-800/80 pb-3">Expenditures by Category</h3>
                <div class="space-y-3">
                    @forelse($categoryBreakdown as $cat)
                        @php
                            $amt = (float) ($cat->expenses_sum_amount ?? 0);
                            $pct = $totalExpenses > 0 ? round(($amt / $totalExpenses) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300 font-medium">
                                    {{ $cat->name }}
                                </span>
                                <span class="font-mono text-rose-400 font-semibold">NPR {{ number_format($amt, 2) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-4 text-center">No expenses recorded in this timeframe.</p>
                    @endforelse
                </div>
            </div>

            <!-- Right 2 Columns: Detailed Approved Expense Vouchers -->
            <div class="lg:col-span-2 bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-800/80 pb-3">
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider">Audited Expense Vouchers</h3>
                    <span class="text-xs text-slate-400">Latest 50 records</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-400 uppercase text-[10px] tracking-wider border-b border-slate-800">
                            <tr>
                                <th class="py-2">Voucher #</th>
                                <th class="py-2">Title / Head</th>
                                <th class="py-2">Payee</th>
                                <th class="py-2">Date</th>
                                <th class="py-2 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-slate-300">
                            @forelse($expensesList as $exp)
                                <tr class="hover:bg-slate-800/30">
                                    <td class="py-2.5 font-mono text-indigo-400 font-semibold">
                                        <a href="{{ route('accounts.expenses.show', $exp) }}" class="hover:underline">
                                            {{ $exp->expense_number }}
                                        </a>
                                    </td>
                                    <td class="py-2.5">
                                        <p class="font-medium text-white">{{ $exp->title }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $exp->category?->name }}</p>
                                    </td>
                                    <td class="py-2.5 text-slate-300">{{ $exp->payee_name ?? '—' }}</td>
                                    <td class="py-2.5 text-slate-400">{{ $exp->expense_date?->format('d M Y') }}</td>
                                    <td class="py-2.5 text-right font-mono font-bold text-white">NPR {{ number_format($exp->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-500">No expense vouchers match the selected filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
