<x-layouts.app title="Finance & Accounts Overview — Inspire ERP">
    <div class="space-y-6 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Finance & Accounts Overview</h1>
                <p class="text-xs text-slate-400 mt-0.5">Real-time financial telemetry, candidate billing ledger, revenue collection, expense audit, and PRO commissions.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('accounts.payments.create') }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-emerald-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Issue Receipt Voucher
                </a>

                <a href="{{ route('accounts.expenses.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-lg shadow-indigo-600/20">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Log Expense
                </a>

                <a href="{{ route('accounts.commissions.create') }}"
                    class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/80 px-3 py-2 rounded-xl text-xs font-semibold transition flex items-center shadow-sm">
                    <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Log PRO Commission
                </a>
            </div>
        </div>

        <!-- Metric KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Revenue -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Revenue Collected</p>
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white mt-2">NPR {{ number_format($totalRevenue, 2) }}</p>
                <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2 pt-2 border-t border-slate-800">
                    <span>Valid Receipts</span>
                    <a href="{{ route('accounts.payments.index') }}" class="text-emerald-400 hover:underline">View All &rarr;</a>
                </div>
            </div>

            <!-- Total Expenses -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Approved Expenses</p>
                    <div class="w-8 h-8 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white mt-2">NPR {{ number_format($totalExpenses, 2) }}</p>
                <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2 pt-2 border-t border-slate-800">
                    <span>Agency & Direct Cost</span>
                    <a href="{{ route('accounts.expenses.index') }}" class="text-rose-400 hover:underline">View All &rarr;</a>
                </div>
            </div>

            <!-- Net Operating Surplus -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Net Operating Surplus</p>
                    <div class="w-8 h-8 rounded-xl {{ $netSurplus >= 0 ? 'bg-indigo-500/10 border border-indigo-500/20 text-indigo-400' : 'bg-red-500/10 border border-red-500/20 text-red-400' }} flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold {{ $netSurplus >= 0 ? 'text-indigo-400' : 'text-red-400' }} mt-2">NPR {{ number_format($netSurplus, 2) }}</p>
                <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2 pt-2 border-t border-slate-800">
                    <span>Revenue minus Expenses</span>
                    <span class="text-slate-300 font-mono font-medium">{{ $netSurplus >= 0 ? '+ PROFIT' : '- DEFICIT' }}</span>
                </div>
            </div>

            <!-- Outstanding Receivables -->
            <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-4 transition shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Receivables Due</p>
                    <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-amber-400 mt-2">NPR {{ number_format($totalReceivableBalance, 2) }}</p>
                <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2 pt-2 border-t border-slate-800">
                    <span>Outstanding Candidate Balances</span>
                    <span class="text-slate-400 font-mono">Net: {{ number_format($netExpected, 0) }}</span>
                </div>
            </div>
        </div>

        <!-- Pending Approval Alert Strip -->
        @if($pendingExpensesCount > 0 || $pendingCommissionsCount > 0)
        <div class="bg-amber-500/10 border border-amber-500/30 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-lg shadow-amber-500/5">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-amber-300">Management Approval Required</h4>
                    <p class="text-xs text-amber-200/80">
                        @if($pendingExpensesCount > 0)
                            <span class="font-bold">{{ $pendingExpensesCount }} expense vouchers</span> (NPR {{ number_format($pendingExpensesAmount, 2) }})
                        @endif
                        @if($pendingExpensesCount > 0 && $pendingCommissionsCount > 0) &amp; @endif
                        @if($pendingCommissionsCount > 0)
                            <span class="font-bold">{{ $pendingCommissionsCount }} PRO commissions</span> (NPR {{ number_format($pendingCommissionsAmount, 2) }})
                        @endif
                        awaiting formal verification.
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2 shrink-0">
                @if($pendingExpensesCount > 0)
                    <a href="{{ route('accounts.expenses.index', ['status' => 'pending']) }}" class="bg-amber-600 hover:bg-amber-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">Review Expenses</a>
                @endif
                @if($pendingCommissionsCount > 0)
                    <a href="{{ route('accounts.commissions.index', ['status' => 'pending']) }}" class="bg-slate-800 hover:bg-slate-700 text-amber-300 border border-amber-500/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition">Review Commissions</a>
                @endif
            </div>
        </div>
        @endif

        <!-- Main Dashboard Split Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column: Pending Expense Approvals & Recent Payments -->
            <div class="space-y-6">
                <!-- Pending Expenses Review -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <h3 class="text-sm font-bold text-white tracking-wide">Pending Expenses Awaiting Review</h3>
                        </div>
                        <a href="{{ route('accounts.expenses.index', ['status' => 'pending']) }}" class="text-xs text-indigo-400 hover:underline">View All ({{ $pendingExpensesCount }})</a>
                    </div>

                    @if($pendingExpenses->isEmpty())
                        <div class="text-center py-6 text-slate-500 text-xs">
                            <svg class="w-8 h-8 mx-auto mb-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            All expense vouchers are currently reviewed and audited.
                        </div>
                    @else
                        <div class="divide-y divide-slate-800/80">
                            @foreach($pendingExpenses as $expense)
                                <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="font-mono text-xs font-bold text-indigo-400">{{ $expense->expense_number }}</span>
                                            <span class="text-[10px] bg-slate-800 text-slate-300 px-1.5 py-0.5 rounded font-mono">{{ $expense->category?->name ?? 'General' }}</span>
                                        </div>
                                        <p class="text-xs text-white font-medium mt-0.5">{{ $expense->title }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                            Recorded by {{ $expense->recordedBy?->name }} • {{ $expense->expense_date?->format('M d, Y') }}
                                            @if($expense->candidate)
                                                • For: <span class="text-slate-300">{{ $expense->candidate->full_name }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-xs font-bold text-white">NPR {{ number_format($expense->amount, 2) }}</p>
                                        <div class="flex items-center justify-end space-x-1 mt-1.5">
                                            <a href="{{ route('accounts.expenses.show', $expense) }}" class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded transition">Review</a>
                                            @if(auth()->user()->hasRole(['head', 'superuser']))
                                                <form action="{{ route('accounts.expenses.approve', $expense) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-[11px] bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/30 px-2 py-1 rounded transition font-medium">Approve</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Recent Payments Received -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <h3 class="text-sm font-bold text-white tracking-wide">Recent Receipts Issued</h3>
                        </div>
                        <a href="{{ route('accounts.payments.index') }}" class="text-xs text-indigo-400 hover:underline">All Receipts &rarr;</a>
                    </div>

                    @if($recentPayments->isEmpty())
                        <div class="text-center py-6 text-slate-500 text-xs">
                            No receipts have been recorded yet.
                        </div>
                    @else
                        <div class="divide-y divide-slate-800/80">
                            @foreach($recentPayments as $payment)
                                <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('accounts.payments.receipt', $payment) }}" class="font-mono text-xs font-bold text-emerald-400 hover:underline">
                                                {{ $payment->payment_number }}
                                            </a>
                                            <span class="text-[10px] {{ $payment->isValid() ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }} px-1.5 py-0.2 rounded uppercase font-mono">
                                                {{ $payment->status }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-white font-medium mt-0.5">
                                            {{ $payment->candidate?->full_name }}
                                            <span class="text-[11px] text-slate-400">({{ $payment->candidate?->candidate_code }})</span>
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                            {{ \App\Models\CandidatePayment::PAYMENT_TYPES[$payment->payment_type] ?? $payment->payment_type }} •
                                            {{ \App\Models\CandidatePayment::PAYMENT_METHODS[$payment->payment_method] ?? $payment->payment_method }} •
                                            {{ $payment->receipt_date?->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-xs font-bold {{ $payment->isValid() ? 'text-emerald-400' : 'text-slate-500 line-through' }}">
                                            NPR {{ number_format($payment->amount, 2) }}
                                        </p>
                                        <a href="{{ route('accounts.payments.receipt', $payment) }}" class="text-[11px] text-slate-400 hover:text-white transition mt-1 block">
                                            Voucher &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Expense Category Breakdown & Recent Expenses -->
            <div class="space-y-6">
                <!-- Category Breakdown -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-white tracking-wide">Expense Category Breakdown</h3>
                        <span class="text-xs text-slate-400">Approved Totals</span>
                    </div>

                    @if($categoriesBreakdown->isEmpty() || $totalExpenses == 0)
                        <div class="text-center py-6 text-slate-500 text-xs">
                            No approved category expenses recorded yet.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($categoriesBreakdown as $cat)
                                @php
                                    $amount = (float) $cat->expenses_sum_amount;
                                    $percent = $totalExpenses > 0 ? min(100, round(($amount / $totalExpenses) * 100)) : 0;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="text-slate-300 font-medium">{{ $cat->name }}</span>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-white font-mono font-semibold">NPR {{ number_format($amount, 2) }}</span>
                                            <span class="text-[10px] text-slate-500 font-mono">({{ $percent }}%)</span>
                                        </div>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-indigo-500 h-1.5 rounded-full transition-all duration-300" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Recent Expenses -->
                <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                            <h3 class="text-sm font-bold text-white tracking-wide">Recent Expense Vouchers</h3>
                        </div>
                        <a href="{{ route('accounts.expenses.index') }}" class="text-xs text-indigo-400 hover:underline">All Expenses &rarr;</a>
                    </div>

                    @if($recentExpenses->isEmpty())
                        <div class="text-center py-6 text-slate-500 text-xs">
                            No expenses recorded yet.
                        </div>
                    @else
                        <div class="divide-y divide-slate-800/80">
                            @foreach($recentExpenses as $exp)
                                <div class="py-3 flex items-center justify-between gap-3 first:pt-0 last:pb-0">
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('accounts.expenses.show', $exp) }}" class="font-mono text-xs font-bold text-indigo-400 hover:underline">
                                                {{ $exp->expense_number }}
                                            </a>
                                            <span class="text-[10px] @if($exp->isApproved()) bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 @elseif($exp->isPending()) bg-amber-500/10 text-amber-400 border border-amber-500/20 @else bg-red-500/10 text-red-400 border border-red-500/20 @endif px-1.5 py-0.2 rounded uppercase font-mono">
                                                {{ $exp->approval_status }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-white font-medium mt-0.5">{{ $exp->title }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                            {{ $exp->category?->name }} • {{ $exp->expense_date?->format('M d, Y') }}
                                            @if($exp->payee_name) • Paid to: {{ $exp->payee_name }} @endif
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-xs font-bold text-white">NPR {{ number_format($exp->amount, 2) }}</p>
                                        <a href="{{ route('accounts.expenses.show', $exp) }}" class="text-[11px] text-slate-400 hover:text-white transition mt-1 block">Details &rarr;</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
